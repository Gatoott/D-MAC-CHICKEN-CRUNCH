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
            $this->command->warn('User atau Product masih kosong. Jalankan seeder User/Product dulu.');
            return;
        }

        $jumlahTransaksi = 50;
        $metodePembayaran = ['cash', 'qris', 'debit'];

        for ($i = 1; $i <= $jumlahTransaksi; $i++) {
            $tanggal = fake()->dateTimeBetween('-30 days', 'now');

            $transaction = Transaction::create([
                'kode_transaksi' => 'TRX-' . $tanggal->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'user_id' => $kasirs->random()->id,
                'total' => 0,
                'metode_pembayaran' => fake()->randomElement($metodePembayaran),
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);

            $itemCount = rand(1, 5);
            $randomProducts = $products->random(min($itemCount, $products->count()));

            $total = 0;

            foreach ($randomProducts as $product) {
                $qty = rand(1, 3);
                $harga = $product->price; // wajib ada, sesuai schema (unsignedBigInteger, not nullable)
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

                $total += $subtotal;
            }

            $transaction->update(['total' => $total]);
        }

        $this->command->info("{$jumlahTransaksi} transaksi dummy berhasil dibuat.");
    }
}