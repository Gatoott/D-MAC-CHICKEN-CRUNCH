<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component {

    public array $cart = [];
    public ?int $selectedCategory = null;
    public string $search = '';
    public ?string $errorMessage = null;

    public function mount()
    {
        $this->cart = session()->get('cart', []);
    }

    public function filterKategori($categoryId = null)
    {
        $this->selectedCategory = $categoryId;
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        if (isset($this->cart[$id])) {
            $this->cart[$id]['qty']++;
        } else {
            $this->cart[$id] = [
                'name'  => $product->name,
                'qty'   => 1,
                'price' => $product->price,
            ];
        }

        session()->put('cart', $this->cart);
    }

    public function getCategoriesProperty()
    {
        return Category::all();
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['qty']);
    }

    public function getPajakProperty()
    {
        return $this->subtotal * 0.10;
    }

    public function getTotalAkhirProperty()
    {
        return $this->subtotal + $this->pajak;
    }

    public function decreaseQty($id)
    {
        if(!isset($this->cart[$id])){
            return;
        }

        if ($this->cart[$id]['qty'] > 1){
            $this->cart[$id]['qty']--;
        } else {
            unset($this->cart[$id]);
        }

        session()->put('cart', $this->cart);
    }

    public function removeItem($id)
    {
        unset($this->cart[$id]);
        session()->put('cart', $this->cart);
    }

    public function checkoutMidtrans(MidtransService $midtransService)
    {
        $this->errorMessage = null;

        if (empty($this->cart)) {
            $this->errorMessage = 'Keranjang belanja masih kosong!';
            return;
        }

        try {
            $kodeTransaksi = 'TRX-' . now('Asia/Jakarta')->format('YmdHis') . '-' . rand(100, 999);
            $userId = Auth::id() ?? 1;

            $transaction = DB::transaction(function () use ($kodeTransaksi, $userId) {
                $trx = Transaction::create([
                    'kode_transaksi' => $kodeTransaksi,
                    'user_id' => $userId,
                    'total' => $this->totalAkhir,
                    'metode_pembayaran' => 'midtrans',
                    'status' => Transaction::STATUS_PENDING,
                ]);

                foreach ($this->cart as $productId => $item) {
                    TransactionItem::create([
                        'transaction_id' => $trx->id,
                        'product_id'     => $productId,
                        'qty'            => $item['qty'],
                        'harga'          => $item['price'],
                        'subtotal'       => $item['price'] * $item['qty'],
                    ]);
                }

                return $trx;
            });

            $snapData = $midtransService->createSnapToken($transaction);
            $snapToken = $snapData['snap_token'];

            // Empty cart after successful Snap Token creation
            $this->cart = [];
            session()->forget('cart');

            // Trigger Midtrans Snap Popup directly via Livewire JS execution
            $receiptUrl = route('receipt.show', $transaction->kode_transaksi);
            $this->js("
                if (window.snap) {
                    window.snap.pay('{$snapToken}', {
                        onSuccess: function(result) {
                            window.location.href = '{$receiptUrl}';
                        },
                        onPending: function(result) {
                            window.location.href = '{$receiptUrl}';
                        },
                        onError: function(result) {
                            alert('Pembayaran Gagal / Dibatalkan!');
                        },
                        onClose: function() {
                            // User menutup popup tanpa menyelesaikan
                        }
                    });
                } else {
                    alert('SDK Midtrans Snap belum termuat. Pastikan MIDTRANS_CLIENT_KEY telah dikonfigurasi di file .env');
                }
            ");
        } catch (\Exception $e) {
            $this->errorMessage = 'Gagal memproses transaksi: ' . $e->getMessage();
        }
    }

    public function getProductsProperty()
    {
        return Product::when($this->selectedCategory, function ($query) {
            $query->where('category_id', $this->selectedCategory);
        })
        ->when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        })
        ->get();
    }

}; ?>

<div class="tata-letak-utama">

    <div class="area-kiri">
        <div class="cont-search-bar">
            <i class="bx bx-search"></i>
            <input type="text" placeholder="Cari menu..." wire:model.live.debounce.400ms="search">
            <i class="bx bx-loader-alt bx-spin" wire:loading wire:target="search" style="margin-left: 6px;"></i>
        </div>

        <div class="kategori-menu">
            <button type="button"
                    class="btn-kategori {{ is_null($selectedCategory) ? 'aktif' : '' }}"
                    wire:click="filterKategori(null)">
                Semua
            </button>

            @foreach($this->categories as $kategori)
                <button type="button"
                        class="btn-kategori {{ $selectedCategory === $kategori->id ? 'aktif' : '' }}"
                        wire:click="filterKategori({{ $kategori->id }})">
                    {{ $kategori->name }}
                </button>
            @endforeach
        </div>

        <div class="cont-menu">
            @foreach($this->products as $menu)
            <div class="card-menu" wire:key="produk-{{ $menu->id }}">
                <div class="bungkus-gambar" style="position: relative;">
                    <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}"
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                    <button type="button" class="btn-plus" style="position: absolute; top: 10px; right: 10px; z-index: 99;"
                            wire:click="addToCart({{ $menu->id }})">+</button>
                </div>
                <div class="bungkus-info">
                    <p class="nama-menu">{{ $menu->name }}</p>
                    <p class="harga-menu">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="area-kanan">
        <div class="panel-pesanan">
            <div class="header-pesanan">
                <p class="teks-kecil">Pesanan Kasir</p>
                <p class="teks-besar">Pesanan Anda</p>
            </div>

            @if($errorMessage)
                <div style="margin: 10px 15px; padding: 10px; background-color: #ffe6e6; color: #d62828; border-radius: 8px; font-size: 13px;">
                    {{ $errorMessage }}
                </div>
            @endif

            <div class="body-pesanan">
                @if(empty($cart))
                    <p style="text-align:center; margin-top:30px; color:#888;">Belum ada pesanan di keranjang.</p>
                @else
                    @foreach($cart as $id => $item)
                    <div class="item-pesanan" wire:key="cart-{{ $id }}">
                        <div class="info-item">
                            <p class="nama-item">{{ $item['name'] }}</p>
                            <div class="kontrol-qty" style="display:flex; align-items:center; gap:8px; margin-top:4px;">
                                <button type="button" wire:click="decreaseQty({{ $id }})"
                                        style="width:22px; height:22px; border-radius:6px; border:1px solid #ddd; background:#fff; cursor:pointer;">−</button>
                                <span class="harga-satuan">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <p class="total-harga-item">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                            <button type="button" wire:click="removeItem({{ $id }})"
                                    title="Hapus item ini"
                                    style="border:none; background:none; color:#D62828; cursor:pointer; font-size:14px;">
                                <i class='bx bx-trash'></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                    <hr class="garis-putus">
                    <div class="ringkasan">
                        <div class="baris-ringkasan"><p>Subtotal</p><p>Rp {{ number_format($this->subtotal, 0, ',', '.') }}</p></div>
                        <div class="baris-ringkasan"><p>Pajak 10%</p><p>Rp {{ number_format($this->pajak, 0, ',', '.') }}</p></div>
                        <div class="baris-ringkasan total-akhir"><p>Total</p><p class="harga-total-akhir">Rp {{ number_format($this->totalAkhir, 0, ',', '.') }}</p></div>
                    </div>
                    <button type="button" wire:click="checkoutMidtrans" wire:loading.attr="disabled" class="btn-bayar">
                        <span wire:loading.remove>Bayar dengan Midtrans <i class='bx bx-credit-card'></i></span>
                        <span wire:loading>Memproses Payment... <i class='bx bx-loader-alt bx-spin'></i></span>
                    </button>
                @endif
            </div>
        </div>
    </div>

</div>