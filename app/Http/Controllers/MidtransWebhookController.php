<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    /**
     * Handle incoming Midtrans realtime HTTP notification (Webhook)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('Midtrans Webhook received:', $payload);

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid notification payload'
            ], 400);
        }

        // Signature Key Verification: sha512(order_id + status_code + gross_amount + ServerKey)
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Midtrans Webhook Invalid Signature Key for Order ID: ' . $orderId);
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid signature key'
            ], 403);
        }

        $transaction = Transaction::where('kode_transaksi', $orderId)->first();

        if (!$transaction) {
            Log::warning('Midtrans Webhook Transaction not found for Order ID: ' . $orderId);
            return response()->json([
                'status' => 'error',
                'message' => 'Transaction not found'
            ], 404);
        }

        // Map Midtrans status to internal transaction status
        $newStatus = match ($transactionStatus) {
            'capture' => ($fraudStatus === 'accept') ? Transaction::STATUS_SETTLEMENT : 'challenge',
            'settlement' => Transaction::STATUS_SETTLEMENT,
            'pending' => Transaction::STATUS_PENDING,
            'deny' => Transaction::STATUS_DENY,
            'expire' => Transaction::STATUS_EXPIRE,
            'cancel' => Transaction::STATUS_CANCEL,
            default => $transactionStatus,
        };

        $transaction->update([
            'status' => $newStatus,
        ]);

        Log::info("Transaction {$orderId} status updated to: {$newStatus}");

        return response()->json([
            'status' => 'success',
            'message' => 'Notification processed successfully',
            'data' => [
                'kode_transaksi' => $orderId,
                'status' => $newStatus,
            ]
        ], 200);
    }
}
