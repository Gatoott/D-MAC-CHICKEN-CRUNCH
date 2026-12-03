<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung mengarah ke dashboard kasir (tanpa wajib login)
Route::livewire('/', 'pages::kasir')->name('home');
Route::livewire('/kasir', 'pages::kasir')->name('kasir.index');
Route::get('/struk/{kodeTransaksi}', [ReceiptController::class, 'show'])->name('receipt.show');

// Endpoint login/logout tetap tersedia di /login untuk akses internal/admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout-kasir');

Route::post('/api/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);
