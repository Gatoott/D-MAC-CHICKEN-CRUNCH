<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada kasir (user) dan produk dulu
        $kasirs = User::all();
        $products = Product::all();

        if ($kasirs->isEmpty() || $products->isEmpty()) {
            $this->command->warn('User atau Product masih kosong. Jalankan seeder User/Product dulu.');
            return;
        }

        // Bikin 10 transaksi dummy
        for ($i = 1; $i <= 10; $i++) {
            $transaction = Transaction::create([
                'kode_transaksi' => 'TRX-' . now()->format('Ymd') . '-' . Str::padLeft($i, 4, '0'),
                'user_id' => $kasirs->random()->id,
                'total' => 0, // sementara 0, nanti diupdate setelah item dibuat
                'metode_pembayaran' => fake()->randomElement(['cash', 'qris', 'debit']),
                'created_at' => fake()->dateTimeBetween('-30 days', 'now'),
            ]);

            // Setiap transaksi punya 1-5 item produk random
            $itemCount = rand(1, 5);
            $randomProducts = $products->random(min($itemCount, $products->count()));

            $total = 0;

            foreach ($randomProducts as $product) {
                $qty = rand(1, 3);
                $harga = $product->price ?? fake()->numberBetween(5000, 50000);
                $subtotal = $qty * $harga;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            // Update total transaksi sesuai jumlah item
            $transaction->update(['total' => $total]);
        }

        $this->command->info('50 transaksi dummy berhasil dibuat.');
    }
}