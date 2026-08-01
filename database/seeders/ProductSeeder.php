<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $ayamCrispy = Category::firstOrCreate(
    ['name' => 'Ayam Crispy'],
    ['status' => true]
);
$pasta = Category::firstOrCreate(
    ['name' => 'Pasta'],
    ['status' => true]
);
$paket = Category::firstOrCreate(
    ['name' => 'Paket Pasta + Ayam Crispy'],
    ['status' => true]
);

        // ================= MENU AYAM CRISPY =================
        $ayamMenu = [
            ['name' => 'Ayam Crispy Original',       'price' => 13000],
            // ['name' => 'Ayam Crispy Barbeque Spicy',  'price' => 15000],
            // // ['name' => 'Ayam Crispy Lada Hitam',      'price' => 15000],
            // // ['name' => 'Ayam Crispy Teriyaki',        'price' => 15000],
            // // ['name' => 'Ayam Crispy Sadis',           'price' => 15000],
            // // ['name' => 'Ayam Crispy Keju',            'price' => 15000],
        ];

        foreach ($ayamMenu as $item) {
            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $ayamCrispy->id,
                    'photo'       => 'placeholder.jpg', // ganti manual lewat Filament nanti
                    'price'       => $item['price'],
                    'stock'       => 20,
                    'description' => 'Ayam crispy dengan pilihan saus, harga dapat berbeda tiap mitra/outlet.',
                    'status'      => true,
                ]
            );
        }

        // ================= MENU PASTA =================
        $pastaMenu = [
            // ['name' => 'Fettucini', 'price' => 11000],
            ['name' => 'Spaghetti', 'price' => 11000],
            // ['name' => 'Macaroni',  'price' => 11000],
        ];

        foreach ($pastaMenu as $item) {
            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $pasta->id,
                    'photo'       => 'placeholder.jpg',
                    'price'       => $item['price'],
                    'stock'       => 20,
                    'description' => 'Pilihan saus: Carbonara, Garlic, Bolognese, Keju.',
                    'status'      => true,
                ]
            );
        }

        // ================= PAKET PASTA + AYAM CRISPY =================
        // $paketMenu = [
        //     ['name' => 'Spaghetti + Chicken Crunchy Original',       'price' => 22000],
        //     ['name' => 'Spaghetti + Chicken Crunchy BBQ Spicy',      'price' => 24000],
        //     ['name' => 'Fettucini + Chicken Crunchy Original',       'price' => 22000],
        //     ['name' => 'Fettucini + Chicken Crunchy BBQ Spicy',      'price' => 24000],
        //     ['name' => 'Macaroni + Chicken Crunchy Original',        'price' => 22000],
        //     ['name' => 'Macaroni + Chicken Crunchy BBQ Spicy',       'price' => 24000],
        // ];

        // foreach ($paketMenu as $item) {
        //     Product::firstOrCreate(
        //         ['name' => $item['name']],
        //         [
        //             'category_id' => $paket->id,
        //             'photo'       => 'placeholder.jpg',
        //             'price'       => $item['price'],
        //             'stock'       => 20,
        //             'description' => 'Paket pasta dengan tambahan chicken crunchy pilihan.',
        //             'status'      => true,
        //         ]
        //     );
        // }
    }
}