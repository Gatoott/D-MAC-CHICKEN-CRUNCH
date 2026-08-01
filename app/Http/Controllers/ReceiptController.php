<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReceiptController extends Controller
{
    /**
     * Menampilkan halaman struk untuk transaksi tertentu
     */
    public function show(string $kodeTransaksi)
    {
        $transaction = Transaction::with(['items.product', 'user'])
            ->where('kode_transaksi', $kodeTransaksi)
            ->firstOrFail();

        return view('pages.receipt', compact('transaction'));
    }
}
