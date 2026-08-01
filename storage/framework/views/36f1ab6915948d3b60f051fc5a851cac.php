<?php
use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
?>

<div class="tata-letak-utama">

    <div class="area-kiri">
        <div class="cont-search-bar">
            <i class="bx bx-search"></i>
            <input type="text" placeholder="Cari menu..." wire:model.live.debounce.400ms="search">
            <i class="bx bx-loader-alt bx-spin" wire:loading wire:target="search" style="margin-left: 6px;"></i>
        </div>

        <div class="kategori-menu">
            <button type="button"
                    class="btn-kategori <?php echo e(is_null($selectedCategory) ? 'aktif' : ''); ?>"
                    wire:click="filterKategori(null)">
                Semua
            </button>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button type="button"
                        class="btn-kategori <?php echo e($selectedCategory === $kategori->id ? 'aktif' : ''); ?>"
                        wire:click="filterKategori(<?php echo e($kategori->id); ?>)">
                    <?php echo e($kategori->name); ?>

                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="cont-menu">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="card-menu" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'produk-'.e($menu->id).''; ?>wire:key="produk-<?php echo e($menu->id); ?>">
                <div class="bungkus-gambar" style="position: relative;">
                    <img src="<?php echo e(asset('storage/' . $menu->photo)); ?>" alt="<?php echo e($menu->name); ?>"
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                    <button type="button" class="btn-plus" style="position: absolute; top: 10px; right: 10px; z-index: 99;"
                            wire:click="addToCart(<?php echo e($menu->id); ?>)">+</button>
                </div>
                <div class="bungkus-info">
                    <p class="nama-menu"><?php echo e($menu->name); ?></p>
                    <p class="harga-menu">Rp <?php echo e(number_format($menu->price, 0, ',', '.')); ?></p>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    <div class="area-kanan">
        <div class="panel-pesanan">
            <div class="header-pesanan">
                <p class="teks-kecil">Pesanan Kasir</p>
                <p class="teks-besar">Pesanan Anda</p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
                <div style="margin: 10px 15px; padding: 10px; background-color: #ffe6e6; color: #d62828; border-radius: 8px; font-size: 13px;">
                    <?php echo e($errorMessage); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="body-pesanan">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(empty($cart)): ?>
                    <p style="text-align:center; margin-top:30px; color:#888;">Belum ada pesanan di keranjang.</p>
                <?php else: ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="item-pesanan" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'cart-'.e($id).''; ?>wire:key="cart-<?php echo e($id); ?>">
                        <div class="info-item">
                            <p class="nama-item"><?php echo e($item['name']); ?></p>
                            <div class="kontrol-qty" style="display:flex; align-items:center; gap:8px; margin-top:4px;">
                                <button type="button" wire:click="decreaseQty(<?php echo e($id); ?>)"
                                        style="width:22px; height:22px; border-radius:6px; border:1px solid #ddd; background:#fff; cursor:pointer;">−</button>
                                <span class="harga-satuan"><?php echo e($item['qty']); ?> x Rp <?php echo e(number_format($item['price'], 0, ',', '.')); ?></span>
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <p class="total-harga-item">Rp <?php echo e(number_format($item['price'] * $item['qty'], 0, ',', '.')); ?></p>
                            <button type="button" wire:click="removeItem(<?php echo e($id); ?>)"
                                    title="Hapus item ini"
                                    style="border:none; background:none; color:#D62828; cursor:pointer; font-size:14px;">
                                <i class='bx bx-trash'></i>
                            </button>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <hr class="garis-putus">
                    <div class="ringkasan">
                        <div class="baris-ringkasan"><p>Subtotal</p><p>Rp <?php echo e(number_format($this->subtotal, 0, ',', '.')); ?></p></div>
                        <div class="baris-ringkasan"><p>Pajak 10%</p><p>Rp <?php echo e(number_format($this->pajak, 0, ',', '.')); ?></p></div>
                        <div class="baris-ringkasan total-akhir"><p>Total</p><p class="harga-total-akhir">Rp <?php echo e(number_format($this->totalAkhir, 0, ',', '.')); ?></p></div>
                    </div>
                    <button type="button" wire:click="checkoutMidtrans" wire:loading.attr="disabled" class="btn-bayar">
                        <span wire:loading.remove>Bayar dengan Midtrans <i class='bx bx-credit-card'></i></span>
                        <span wire:loading>Memproses Payment... <i class='bx bx-loader-alt bx-spin'></i></span>
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

</div><?php /**PATH C:\xampp\htdocs\D-MAC-CHICKEN-CRUNCH\storage\framework\views/livewire/views/fe29d8cf.blade.php ENDPATH**/ ?>