<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component {

    public function getCategoriesDataProperty(): array
    {
        return Category::query()
            ->select(['id', 'name'])
            ->get()
            ->toArray();
    }

    public function getProductsDataProperty(): array
    {
        return Product::query()
            ->select(['id', 'category_id', 'name', 'price', 'photo'])
            ->get()
            ->toArray();
    }

    public function checkoutMidtrans(MidtransService $midtransService, array $clientCart = []): array
    {
        if (empty($clientCart)) {
            return [
                'ok' => false,
                'message' => 'Keranjang belanja masih kosong!',
            ];
        }

        try {
            $productIds = array_map('intval', array_keys($clientCart));
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $validatedItems = [];
            $subtotal = 0;

            foreach ($clientCart as $productId => $item) {
                $pid = (int) $productId;
                $qty = max(1, (int) ($item['qty'] ?? 0));
                $product = $products->get($pid);

                if (!$product) {
                    return [
                        'ok' => false,
                        'message' => 'Sebagian produk di keranjang tidak ditemukan.',
                    ];
                }

                $lineSubtotal = $product->price * $qty;
                $subtotal += $lineSubtotal;

                $validatedItems[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'harga' => $product->price,
                    'subtotal' => $lineSubtotal,
                ];
            }

            if (empty($validatedItems)) {
                return [
                    'ok' => false,
                    'message' => 'Keranjang belanja masih kosong!',
                ];
            }

            $totalAkhir = $subtotal + ($subtotal * 0.10);
            $kodeTransaksi = 'TRX-' . now('Asia/Jakarta')->format('YmdHis') . '-' . random_int(100, 999);
            $userId = Auth::id() ?? User::where('role', 'kasir')->value('id') ?? User::value('id');

            $transaction = DB::transaction(function () use ($kodeTransaksi, $userId, $totalAkhir, $validatedItems) {
                $trx = Transaction::create([
                    'kode_transaksi' => $kodeTransaksi,
                    'user_id' => $userId,
                    'total' => $totalAkhir,
                    'metode_pembayaran' => 'midtrans',
                    'status' => Transaction::STATUS_PENDING,
                ]);

                foreach ($validatedItems as $line) {
                    TransactionItem::create([
                        'transaction_id' => $trx->id,
                        'product_id' => $line['product_id'],
                        'qty' => $line['qty'],
                        'harga' => $line['harga'],
                        'subtotal' => $line['subtotal'],
                    ]);
                }

                return $trx;
            });

            $snapData = $midtransService->createSnapToken($transaction);

            return [
                'ok' => true,
                'snap_token' => $snapData['snap_token'],
                'receipt_url' => route('receipt.show', $transaction->kode_transaksi),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage(),
            ];
        }
    }

}; ?>

<div>
    <div class="tata-letak-utama"
         wire:ignore
         x-data="kasirPos(@js($this->categoriesData), @js($this->productsData), @js(asset('storage')))">

        <div class="area-kiri">
            <div class="cont-search-bar">
                <i class="bx bx-search"></i>
                <input type="text" placeholder="Cari menu..." x-model="search">
            </div>

            <div class="kategori-menu">
                <button type="button"
                        class="btn-kategori"
                        :class="{ 'aktif': selectedCategory === null }"
                        @click="filterKategori(null)">
                    Semua
                </button>

                <template x-for="kategori in categories" :key="kategori.id">
                    <button type="button"
                            class="btn-kategori"
                            :class="{ 'aktif': Number(selectedCategory) === Number(kategori.id) }"
                            @click="filterKategori(kategori.id)"
                            x-text="kategori.name">
                    </button>
                </template>
            </div>

            <div class="cont-menu">
                <template x-for="menu in filteredProducts" :key="menu.id">
                    <div class="card-menu">
                        <div class="bungkus-gambar">
                            <img :src="photoUrl(menu.photo)" :alt="menu.name"
                                 style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                        </div>
                        <div class="bungkus-info">
                            <p class="nama-menu" x-text="menu.name"></p>
                            <p class="harga-menu" x-text="formatRupiah(menu.price)"></p>
                        </div>
                        <button type="button" class="btn-tambah" @click="addToCart(menu)">
                            <i class="bx bx-plus"></i> Tambah
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <div class="area-kanan">
            <div class="panel-pesanan">
                <div class="header-pesanan">
                    <p class="teks-kecil">Pesanan Kasir</p>
                    <p class="teks-besar">Pesanan Anda</p>
                </div>

                <template x-if="errorMessage">
                    <div style="margin: 10px 15px; padding: 10px; background-color: #ffe6e6; color: #d62828; border-radius: 8px; font-size: 13px;"
                         x-text="errorMessage">
                    </div>
                </template>

                <div class="body-pesanan">
                    <template x-if="isCartEmpty">
                        <p style="text-align:center; margin-top:30px; color:#888;">Belum ada pesanan di keranjang.</p>
                    </template>

                    <template x-if="!isCartEmpty">
                        <div>
                            <template x-for="item in cartItems" :key="item.id">
                                <div class="item-pesanan">
                                    <div class="info-item">
                                        <p class="nama-item" x-text="item.name"></p>
                                        <div class="kontrol-qty" style="display:flex; align-items:center; gap:8px; margin-top:4px;">
                                            <button type="button" @click="decreaseQty(item.id)"
                                                    style="width:22px; height:22px; border-radius:6px; border:1px solid #ddd; background:#fff; cursor:pointer;">−</button>
                                            <span class="harga-satuan" x-text="`${item.qty} x ${formatRupiah(item.price)}`"></span>
                                            <button type="button" @click="increaseQty(item.id)"
                                                    style="width:22px; height:22px; border-radius:6px; border:1px solid #ddd; background:#fff; cursor:pointer;">+</button>
                                        </div>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <p class="total-harga-item" x-text="formatRupiah(item.price * item.qty)"></p>
                                        <button type="button" @click="removeItem(item.id)"
                                                title="Hapus item ini"
                                                style="border:none; background:none; color:#D62828; cursor:pointer; font-size:14px;">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <hr class="garis-putus">
                            <div class="ringkasan">
                                <div class="baris-ringkasan"><p>Subtotal</p><p x-text="formatRupiah(subtotal)"></p></div>
                                <div class="baris-ringkasan"><p>Pajak 10%</p><p x-text="formatRupiah(pajak)"></p></div>
                                <div class="baris-ringkasan total-akhir"><p>Total</p><p class="harga-total-akhir" x-text="formatRupiah(totalAkhir)"></p></div>
                            </div>

                            <button type="button" @click="checkoutMidtrans()" :disabled="isProcessing" class="btn-bayar">
                                <span x-show="!isProcessing">Bayar dengan Midtrans <i class='bx bx-credit-card'></i></span>
                                <span x-show="isProcessing">Memproses Payment... <i class='bx bx-loader-alt bx-spin'></i></span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

    </div>
</div>
