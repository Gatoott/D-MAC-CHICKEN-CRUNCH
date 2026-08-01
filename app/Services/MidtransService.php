<?php

namespace App\Services;

use App\Models\Transaction;
use Exception;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = config('midtrans.is_sanitized', true);
        Config::$is3ds = config('midtrans.is_3ds', true);
        Config::$curlOptions = config('midtrans.curl_options', []);
    }

    /**
     * Generate Snap Token and Redirect URL for a Transaction
     *
     * @param Transaction $transaction
     * @return array
     * @throws Exception
     */
    public function createSnapToken(Transaction $transaction): array
    {
        $transaction->loadMissing(['items.product', 'user']);

        $itemDetails = [];
        $itemsTotal = 0;

        foreach ($transaction->items as $item) {
            $unitPrice = (int) round($item->harga);
            $subtotal = $unitPrice * $item->qty;
            $itemsTotal += $subtotal;

            $itemDetails[] = [
                'id' => (string) $item->product_id,
                'price' => $unitPrice,
                'quantity' => (int) $item->qty,
                'name' => mb_substr($item->product->name ?? 'Produk', 0, 50),
            ];
        }

        $grossAmount = (int) round($transaction->total);

        // If there's a difference due to tax or total calculation, add tax/fee line item
        if ($grossAmount > $itemsTotal) {
            $taxAmount = $grossAmount - $itemsTotal;
            $itemDetails[] = [
                'id' => 'TAX-10',
                'price' => $taxAmount,
                'quantity' => 1,
                'name' => 'Pajak (10%)',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $transaction->kode_transaksi,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $transaction->user->name ?? 'Kasir',
                'email' => $transaction->user->email ?? 'kasir@dmac.com',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $snapRedirectUrl = "https://app." . (config('midtrans.is_production') ? '' : 'sandbox.') . "midtrans.com/snap/v2/vtweb/" . $snapToken;

            $transaction->update([
                'snap_token' => $snapToken,
                'snap_redirect_url' => $snapRedirectUrl,
            ]);

            return [
                'snap_token' => $snapToken,
                'snap_redirect_url' => $snapRedirectUrl,
            ];
        } catch (Exception $e) {
            throw new Exception("Gagal menghasilkan Snap Token Midtrans: " . $e->getMessage(), 0, $e);
        }
    }
}
