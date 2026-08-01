<?php

use App\Models\Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\Product;
use App\Http\Controllers\KasirController;

use App\Http\Controllers\MidtransWebhookController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout-kasir');

Route::post('/api/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);

use App\Http\Controllers\ReceiptController;

Route::middleware('auth')->group(function () {
    Route::livewire('/kasir', 'pages::kasir')->name('kasir.index');
    Route::get('/struk/{kodeTransaksi}', [ReceiptController::class, 'show'])->name('receipt.show');
});