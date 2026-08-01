<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - <?php echo e($transaction->kode_transaksi); ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap');

        /* ================================================
           SCREEN PREVIEW — tampilan di browser
        ================================================ */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #d1d5db;
            font-family: 'Space Mono', 'Courier New', monospace;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            padding: 24px 12px 48px;
        }

        /* === RECEIPT CARD (screen) === */
        .receipt {
            background: #fff;
            width: 219px;          /* 58mm @ 96dpi ≈ 219px */
            min-height: 302px;     /* 80mm @ 96dpi ≈ 302px */
            padding: 7px 8px 8px;
            font-size: 7.2pt;
            line-height: 1.4;
            color: #000;
            box-shadow: 0 4px 24px rgba(0,0,0,0.20);
            border-radius: 2px;
        }

        /* — header — */
        .r-header { text-align: center; padding-bottom: 5px; border-bottom: 1px dashed #777; margin-bottom: 5px; }
        .r-title   { font-size: 8.5pt; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
        .r-sub     { font-size: 6.5pt; color: #555; }

        /* — meta rows — */
        .r-meta { display: flex; justify-content: space-between; font-size: 6.5pt; margin-bottom: 1px; }
        .r-meta .lbl { color: #666; }
        .r-meta .val { text-align: right; font-weight: 700; }

        /* — order code — */
        .r-code {
            text-align: center; font-size: 5.8pt; font-weight: 700;
            letter-spacing: 0.10em; color: #333;
            word-break: break-all; margin: 2px 0 4px;
        }

        /* — dividers — */
        .dashed { border: none; border-top: 1px dashed #999; margin: 4px 0; }
        .solid  { border: none; border-top: 1px solid  #333; margin: 4px 0; }

        /* — items — */
        .r-item { margin-bottom: 3px; }
        .r-item-name   { font-weight: 700; font-size: 7pt; }
        .r-item-detail { display: flex; justify-content: space-between; font-size: 6.5pt; padding-left: 4px; color: #444; }

        /* — totals — */
        .r-row { display: flex; justify-content: space-between; font-size: 7pt; margin-bottom: 1px; }
        .r-grand {
            display: flex; justify-content: space-between;
            font-size: 8.5pt; font-weight: 700;
            border-top: 1px solid #000; border-bottom: 1px solid #000;
            padding: 2px 0; margin: 3px 0;
        }

        /* — status — */
        .r-status {
            text-align: center; font-size: 6.5pt; font-weight: 700;
            padding: 2px 0; margin: 3px 0;
            text-transform: uppercase; letter-spacing: 0.08em;
        }
        .s-ok  { background: #d1fae5; color: #065f46; border: 1px dashed #34d399; }
        .s-wait{ background: #fef3c7; color: #92400e; border: 1px dashed #fbbf24; }
        .s-err { background: #fee2e2; color: #991b1b; border: 1px dashed #f87171; }

        /* — footer — */
        .r-footer { text-align: center; font-size: 6pt; color: #555; line-height: 1.5; margin-top: 4px; }
        .r-footer .ty { font-size: 7pt; font-weight: 700; color: #000; letter-spacing: 0.08em; }

        /* === ACTION BAR (screen-only) === */
        .action-bar {
            margin-top: 14px; display: flex; flex-direction: column;
            gap: 7px; width: 219px;
        }
        .btn-cetak {
            width: 100%; padding: 9px; background: #111827; color: #fff;
            border: none; border-radius: 6px; cursor: pointer;
            font-family: 'Space Mono', monospace; font-size: 7.5pt; font-weight: 700;
            letter-spacing: 0.06em; display: flex; align-items: center;
            justify-content: center; gap: 6px; transition: background .2s;
        }
        .btn-cetak:hover { background: #374151; }
        .btn-back {
            width: 100%; padding: 7px; background: transparent; color: #666;
            border: 1px dashed #9ca3af; border-radius: 6px; cursor: pointer;
            font-family: 'Space Mono', monospace; font-size: 7pt;
            text-align: center; text-decoration: none; display: block;
            transition: all .2s;
        }
        .btn-back:hover { border-color: #374151; color: #111; }
        .hint {
            font-size: 6pt; color: #9ca3af; text-align: center;
            line-height: 1.6; font-family: 'Space Mono', monospace;
        }

        /* ================================================
           PRINT — 58mm × 80mm exact
        ================================================ */
        @media print {

            @page {
                size: 58mm 80mm;
                margin: 0mm;
            }

            /* Paksa browser pakai ukuran 58×80 */
            html {
                width: 58mm;
                height: 80mm;
            }

            body {
                width: 58mm !important;
                height: 80mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                display: block !important;
                overflow: hidden !important;
            }

            /* Sembunyikan action bar */
            .action-bar { display: none !important; }

            /* Receipt persis 58×80mm */
            .receipt {
                width: 58mm !important;
                height: 80mm !important;
                padding: 2mm 2mm 2mm !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                font-size: 6.5pt !important;
                line-height: 1.30 !important;
                overflow: hidden !important;

                /* Jaga agar konten tidak meluap dengan scale */
                display: block !important;
            }

            /* Kompres elemen agar pas 80mm */
            .r-header        { padding-bottom: 3px !important; margin-bottom: 3px !important; }
            .r-title         { font-size: 8pt !important; }
            .r-sub           { font-size: 6pt !important; }
            .dashed, .solid  { margin: 2.5px 0 !important; }
            .r-code          { margin: 1px 0 3px !important; font-size: 5.5pt !important; }
            .r-meta          { font-size: 6pt !important; margin-bottom: 0.5px !important; }
            .r-item          { margin-bottom: 2px !important; }
            .r-item-name     { font-size: 6.5pt !important; }
            .r-item-detail   { font-size: 6pt !important; }
            .r-row           { font-size: 6.5pt !important; margin-bottom: 0.5px !important; }
            .r-grand         { font-size: 8pt !important; padding: 1.5px 0 !important; margin: 2px 0 !important; }
            .r-status        { font-size: 6pt !important; padding: 1.5px 0 !important; margin: 2px 0 !important; }
            .r-footer        { font-size: 5.5pt !important; margin-top: 2px !important; }
            .r-footer .ty    { font-size: 6.5pt !important; }

            /* Warna badge tetap tercetak */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    
    <div class="receipt" id="receipt">

        
        <div class="r-header">
            <div class="r-title">D'Mac Chicken Crunch</div>
            <div class="r-sub">Soreang, Bandung</div>
            <div class="r-sub"><?php echo e(now()->format('d/m/Y H:i')); ?> WIB</div>
        </div>

        
        <div class="r-meta"><span class="lbl">No. Transaksi</span></div>
        <div class="r-code"><?php echo e($transaction->kode_transaksi); ?></div>

        <div class="r-meta">
            <span class="lbl">Kasir</span>
            <span class="val"><?php echo e($transaction->user->name ?? '-'); ?></span>
        </div>
        <div class="r-meta">
            <span class="lbl">Pembayaran</span>
            <span class="val"><?php echo e(strtoupper($transaction->metode_pembayaran)); ?></span>
        </div>

        <hr class="dashed">

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transaction->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="r-item">
                <div class="r-item-name"><?php echo e($item->product->name ?? 'Produk'); ?></div>
                <div class="r-item-detail">
                    <span><?php echo e($item->qty); ?>x Rp<?php echo e(number_format($item->harga, 0, ',', '.')); ?></span>
                    <span><strong>Rp<?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></strong></span>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        <hr class="solid">

        
        <?php
            $subtotal = $transaction->items->sum('subtotal');
            $pajak    = $transaction->total - $subtotal;
        ?>
        <div class="r-row">
            <span>Subtotal</span>
            <span>Rp<?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pajak > 0): ?>
        <div class="r-row">
            <span>Pajak 10%</span>
            <span>Rp<?php echo e(number_format($pajak, 0, ',', '.')); ?></span>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="r-grand">
            <span>TOTAL</span>
            <span>Rp<?php echo e(number_format($transaction->total, 0, ',', '.')); ?></span>
        </div>

        
        <?php
            $sc = match($transaction->status) {
                'settlement','capture' => 's-ok',
                'pending'              => 's-wait',
                default                => 's-err',
            };
            $sl = match($transaction->status) {
                'settlement','capture' => '✓ LUNAS',
                'pending'              => '⏳ MENUNGGU PEMBAYARAN',
                'expire'               => '✕ KADALUARSA',
                'cancel'               => '✕ DIBATALKAN',
                'deny'                 => '✕ DITOLAK',
                default                => strtoupper($transaction->status),
            };
        ?>
        <div class="r-status <?php echo e($sc); ?>"><?php echo e($sl); ?></div>

        <hr class="dashed">

        
        <div class="r-footer">
            <div class="ty">— TERIMA KASIH —</div>
            <div>Selamat menikmati hidangan</div>
        </div>

    </div>

    
    <div class="action-bar">
        <button class="btn-cetak" onclick="window.print()">
            🖨️ &nbsp; CETAK STRUK
        </button>
        <a href="<?php echo e(route('kasir.index')); ?>" class="btn-back">← Kembali ke Kasir</a>
        <div class="hint">
            Di dialog print: <strong>Paper size → 58 × 80 mm</strong><br>
            Margins → <strong>None</strong> &nbsp;|&nbsp; Scale → <strong>100%</strong>
        </div>
    </div>

    <script>
        // Auto-buka dialog print 500ms setelah halaman siap
        window.addEventListener('load', function() {
            setTimeout(function() { window.print(); }, 500);
        });
    </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\D-MAC-CHICKEN-CRUNCH\resources\views/pages/receipt.blade.php ENDPATH**/ ?>