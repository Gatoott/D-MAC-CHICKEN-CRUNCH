<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo e(asset('css/index.css')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <title>Kasir - D'Mac Chicken Crunch</title>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <script type="text/javascript"
            src="https://app.<?php echo e(config('midtrans.is_production') ? '' : 'sandbox.'); ?>midtrans.com/snap/snap.js"
            data-client-key="<?php echo e(config('midtrans.client_key')); ?>"></script>
</head>
<body>

    <nav>
        <img src="<?php echo e(asset('img/DmacLogo.png')); ?>" alt="Logo">
        <div class="bungkus-teks">
            <p class="teks1">D'mac Chicken Crunch</p>
            <p class="teks2"><?php echo e(Auth::user()->name ?? 'Kasir'); ?> - Soreang</p>
        </div>

        <div class="realtime-clock" style="margin-left: auto; margin-right: 15px; font-weight: 600; color: #2d3748; display: flex; align-items: center; gap: 6px; font-size: 14px; background: #ffffff; padding: 6px 14px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <i class='bx bx-time-five' style="font-size: 18px; color: #d62828;"></i>
            <span id="live-clock-time">--:--:-- WIB</span>
        </div>

        <form action="<?php echo e(route('logout-kasir')); ?>" method="post" style="margin-left: 0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-logout">
                <i class="bx bx-log-out"></i> Logout
            </button>
        </form>
    </nav>

    <?php echo e($slot); ?>


    <script>
        function updateRealtimeClock() {
            const now = new Date();
            const timeOptions = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            const dateOptions = { timeZone: 'Asia/Jakarta', day: 'numeric', month: 'short', year: 'numeric' };
            const timeStr = now.toLocaleTimeString('id-ID', timeOptions).replace(/\./g, ':');
            const dateStr = now.toLocaleDateString('id-ID', dateOptions);
            const clockEl = document.getElementById('live-clock-time');
            if (clockEl) {
                clockEl.textContent = `${dateStr} ${timeStr} WIB`;
            }
        }
        setInterval(updateRealtimeClock, 1000);
        document.addEventListener('DOMContentLoaded', updateRealtimeClock);
    </script>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html><?php /**PATH C:\xampp\htdocs\D-MAC-CHICKEN-CRUNCH\resources\views/layouts/app.blade.php ENDPATH**/ ?>