<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $kasirs = User::all();
        $products = Product::all();

        if ($kasirs->isEmpty() || $products->isEmpty()) {
            return;
        }

        // Hindari duplikasi jika data dummy transaksi sudah ada
        if (Transaction::where('kode_transaksi', 'like', 'TRX-DMY-%')->exists()) {
            return;
        }

        $metodePembayaran = ['cash', 'qris', 'midtrans'];
        $daysOffsets = [6, 6, 5, 5, 4, 4, 4, 3, 3, 2, 2, 2, 1, 1, 1, 0, 0, 0, 0, 0];

        foreach ($daysOffsets as $index => $daysAgo) {
            $sequence = $index + 1;
            $tanggal = now('Asia/Jakarta')
                ->subDays($daysAgo)
                ->setTime(random_int(9, 20), random_int(0, 59), random_int(0, 59));

            $metode = $metodePembayaran[array_rand($metodePembayaran)];
            $status = ($metode === 'midtrans' && $sequence % 5 === 0)
                ? Transaction::STATUS_PENDING
                : Transaction::STATUS_SETTLEMENT;

            $transaction = Transaction::create([
                'kode_transaksi' => 'TRX-DMY-' . $tanggal->format('Ymd') . '-' . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT),
                'user_id' => $kasirs->random()->id,
                'total' => 0,
                'metode_pembayaran' => $metode,
                'status' => $status,
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);

            $itemCount = random_int(1, 4);
            $randomProducts = $products->random(min($itemCount, $products->count()));
            $subtotalTransaksi = 0;

            foreach ($randomProducts as $product) {
                $qty = random_int(1, 3);
                $harga = $product->price;
                $subtotal = $qty * $harga;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                    'created_at' => $tanggal,
                    'updated_at' => $tanggal,
                ]);

                $subtotalTransaksi += $subtotal;
            }

            // Sertakan pajak 10% sesuai logika kasir
            $totalDenganPajak = $subtotalTransaksi + ($subtotalTransaksi * 0.10);
            $transaction->update([
                'total' => $totalDenganPajak,
                'updated_at' => $tanggal,
            ]);
        }
    }
}
