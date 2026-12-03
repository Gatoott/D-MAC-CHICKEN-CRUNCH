<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $ayamCrispy = Category::firstOrCreate(
            ['name' => 'Ayam Crispy'],
            [
                'slug' => Str::slug('Ayam Crispy'),
                'description' => 'Aneka pilihan ayam crispy renyah dengan beragam saus khas D-MAC.',
                'status' => true,
            ]
        );

        $pasta = Category::firstOrCreate(
            ['name' => 'Pasta'],
            [
                'slug' => Str::slug('Pasta'),
                'description' => 'Menu pasta hangat dengan pilihan saus favorit.',
                'status' => true,
            ]
        );

        $paket = Category::firstOrCreate(
            ['name' => 'Paket Pasta + Ayam Crispy'],
            [
                'slug' => Str::slug('Paket Pasta + Ayam Crispy'),
                'description' => 'Paket hemat kombinasi pasta dan chicken crunchy.',
                'status' => true,
            ]
        );

        $minuman = Category::firstOrCreate(
            ['name' => 'Minuman'],
            [
                'slug' => Str::slug('Minuman'),
                'description' => 'Minuman dingin penyegar pendamping menu utama.',
                'status' => true,
            ]
        );

        $products = [
            // Menu Ayam Crispy
            [
                'name' => 'Ayam Crispy Original',
                'category_id' => $ayamCrispy->id,
                'photo' => 'products/ayam-original.jpg',
                'price' => 13000,
                'stock' => 35,
                'description' => 'Ayam crispy original renyah dengan bumbu gurih khas D-MAC.',
            ],
            [
                'name' => 'Ayam Crispy Barbeque Spicy',
                'category_id' => $ayamCrispy->id,
                'photo' => 'products/ayam-bbq-spicy.jpg',
                'price' => 15000,
                'stock' => 30,
                'description' => 'Ayam crispy balutan saus barbeque pedas manis yang menggugah selera.',
            ],
            [
                'name' => 'Ayam Crispy Lada Hitam',
                'category_id' => $ayamCrispy->id,
                'photo' => 'products/ayam-lada-hitam.jpg',
                'price' => 15000,
                'stock' => 25,
                'description' => 'Ayam crispy dengan siraman saus lada hitam hangat beraroma khas.',
            ],
            [
                'name' => 'Ayam Crispy Teriyaki',
                'category_id' => $ayamCrispy->id,
                'photo' => 'products/ayam-teriyaki.jpg',
                'price' => 15000,
                'stock' => 25,
                'description' => 'Ayam crispy dengan glaze saus teriyaki manis gurih.',
            ],
            [
                'name' => 'Ayam Crispy Sadis',
                'category_id' => $ayamCrispy->id,
                'photo' => 'products/ayam-sadis.jpg',
                'price' => 15000,
                'stock' => 20,
                'description' => 'Ayam crispy ekstra pedas khusus pecinta sensasi pedas nampol.',
            ],
            [
                'name' => 'Ayam Crispy Keju',
                'category_id' => $ayamCrispy->id,
                'photo' => 'products/ayam-keju.jpg',
                'price' => 15000,
                'stock' => 28,
                'description' => 'Ayam crispy dengan saus keju creamy yang melimpah.',
            ],

            // Menu Pasta
            [
                'name' => 'Spaghetti',
                'category_id' => $pasta->id,
                'photo' => 'products/pasta-spaghetti.jpg',
                'price' => 11000,
                'stock' => 30,
                'description' => 'Pilihan saus: Carbonara, Garlic, Bolognese, atau Keju.',
            ],
            [
                'name' => 'Fettucini',
                'category_id' => $pasta->id,
                'photo' => 'products/pasta-fettucini.jpg',
                'price' => 11000,
                'stock' => 25,
                'description' => 'Fettucini lembut dengan saus Carbonara atau Bolognese pilihan.',
            ],
            [
                'name' => 'Macaroni',
                'category_id' => $pasta->id,
                'photo' => 'products/pasta-macaroni.jpg',
                'price' => 11000,
                'stock' => 25,
                'description' => 'Macaroni hangat dengan balutan saus keju gurih.',
            ],

            // Paket Pasta + Ayam Crispy
            [
                'name' => 'Spaghetti + Chicken Crunchy Original',
                'category_id' => $paket->id,
                'photo' => 'products/paket-spaghetti-ori.jpg',
                'price' => 22000,
                'stock' => 20,
                'description' => 'Paket hemat spaghetti lengkap dengan chicken crunchy original.',
            ],
            [
                'name' => 'Spaghetti + Chicken Crunchy BBQ Spicy',
                'category_id' => $paket->id,
                'photo' => 'products/paket-spaghetti-bbq.jpg',
                'price' => 24000,
                'stock' => 20,
                'description' => 'Paket hemat spaghetti dengan chicken crunchy saus BBQ spicy.',
            ],
            [
                'name' => 'Fettucini + Chicken Crunchy Original',
                'category_id' => $paket->id,
                'photo' => 'products/paket-fettucini-ori.jpg',
                'price' => 22000,
                'stock' => 18,
                'description' => 'Paket fettucini creamy dengan chicken crunchy original.',
            ],
            [
                'name' => 'Macaroni + Chicken Crunchy BBQ Spicy',
                'category_id' => $paket->id,
                'photo' => 'products/paket-macaroni-bbq.jpg',
                'price' => 24000,
                'stock' => 18,
                'description' => 'Paket macaroni keju dengan chicken crunchy BBQ spicy.',
            ],

            // Minuman
            [
                'name' => 'Es Teh Manis',
                'category_id' => $minuman->id,
                'photo' => 'products/minuman-es-teh.jpg',
                'price' => 5000,
                'stock' => 50,
                'description' => 'Es teh manis segar dengan gula asli.',
            ],
            [
                'name' => 'Lemon Tea Dingin',
                'category_id' => $minuman->id,
                'photo' => 'products/minuman-lemon-tea.jpg',
                'price' => 7000,
                'stock' => 40,
                'description' => 'Perpaduan teh dingin dan perasan lemon segar.',
            ],
            [
                'name' => 'Milo Dingin',
                'category_id' => $minuman->id,
                'photo' => 'products/minuman-milo.jpg',
                'price' => 9000,
                'stock' => 30,
                'description' => 'Minuman coklat malt dingin yang nikmat.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $item['category_id'],
                    'photo' => $item['photo'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'description' => $item['description'],
                    'status' => true,
                ]
            );
        }
    }
}
