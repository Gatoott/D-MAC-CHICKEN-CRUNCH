<?php

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

new class extends Component {

    public array $cart = [];
    public ?int $selectedCategory = null;

    public function mount()
    {
        $this->cart = session()->get('cart', []);
    }

    public function filterKategori($categoryId = null)
    {
        $this->selectedCategory = $categoryId;
    }

    public function getProductsProperty()
    {
        return Product::when($this->selectedCategory, function ($query) {
            $query->where('category_id', $this->selectedCategory);
        })->get();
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

        if ($this -> cart[$id]['qty'] > 1){
            $this -> cart[$id]['qty'] --;
        }else {
            unset ($this -> cart [$id]);
        } 
        
        session()->put('cart', $this -> cart);

    }

    public function removeItem($id){
        unset($this->cart[$id]);
        session() -> put('cart', $this -> cart);
    }

}; ?>

<div class="tata-letak-utama">

    <div class="area-kiri">
        <div class="cont-search-bar">
            <i class="bx bx-search"></i>
            <input type="text" placeholder="Cari menu...">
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
                <p class="teks-kecil">Pesanan #124 - Dine in Meja 4</p>
                <p class="teks-besar">Pesanan Anda</p>
            </div>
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
                    <button class="btn-bayar">Lanjut ke pembayaran <i class='bx bx-chevron-right'></i></button>
                @endif
            </div>
        </div>
    </div>

</div>