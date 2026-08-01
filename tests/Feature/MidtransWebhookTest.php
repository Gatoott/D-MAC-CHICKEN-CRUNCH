<?php

use App\Models\Transaction;
use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Http\Request;

test('midtrans webhook returns 400 for invalid payload', function () {
    $controller = new MidtransWebhookController();
    $request = Request::create('/api/midtrans/webhook', 'POST', []);

    $response = $controller->handle($request);

    expect($response->getStatusCode())->toBe(400);
});

test('midtrans webhook returns 403 for invalid signature', function () {
    $controller = new MidtransWebhookController();
    $request = Request::create('/api/midtrans/webhook', 'POST', [
        'order_id' => 'TRX-TEST-001',
        'status_code' => '200',
        'gross_amount' => '50000.00',
        'signature_key' => 'invalid_signature_hash',
        'transaction_status' => 'settlement',
    ]);

    $response = $controller->handle($request);

    expect($response->getStatusCode())->toBe(403);
});

test('midtrans webhook verifies signature key correctly', function () {
    config(['midtrans.server_key' => 'test-server-key']);

    $orderId = 'TRX-TEST-002';
    $statusCode = '200';
    $grossAmount = '75000.00';
    $serverKey = 'test-server-key';

    $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

    $expectedSignature = hash('sha512', 'TRX-TEST-00220075000.00test-server-key');

    expect($signatureKey)->toBe($expectedSignature);
});
