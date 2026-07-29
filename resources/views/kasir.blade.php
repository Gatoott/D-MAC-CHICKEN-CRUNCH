<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    
    <!-- Font Poppins & Icon Boxicons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <title>Kasir - D'Mac Chicken Crunch</title>
</head>
<body>
    
    <!-- NAVBAR -->
    <nav>
        <img src="img/DmacLogo.png" alt="Logo">
        <div class="bungkus-teks">  
            <p class="teks1">D'mac Chicken Crunch</p>
            <p class="teks2">Nama Kasir - Soreang</p>
        </div>
    </nav>

    <div class="tata-letak-utama">
        
        <!-- ================= BAGIAN KIRI (MENU & PENCARIAN) ================= -->
        <div class="area-kiri">
            
            <!-- Search Bar -->
            <div class="cont-search-bar">
                <i class="bx bx-search"></i>
                <input type="text" placeholder="Cari menu...">
            </div>

            <!-- Kategori -->
            <div class="kategori-menu">
                <button class="btn-kategori aktif">Semua</button>
                <button class="btn-kategori">Ayam goreng</button>
                <button class="btn-kategori">Spaghetti</button>
                <button class="btn-kategori">Paket</button>
                <button class="btn-kategori">Minuman</button>
                <button class="btn-kategori">Snack</button>
            </div>

            <!-- ================= DAFTAR MENU (KIRI) ================= -->
            <div class="cont-menu"> 
                @foreach($products as $menu)
                <div class="card-menu">
                    
                    <div class="bungkus-gambar" style="position: relative;">
                        
                        <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">                        
                        
                        <form action="{{ route('kasir.add', $menu->id) }}" method="POST" style="position: absolute; top: 10px; right: 10px; z-index: 99;">
                            @csrf
                            <button type="submit" class="btn-plus">+</button>
                        </form>

                    </div>

                    <div class="bungkus-info">
                        <p class="nama-menu">{{ $menu->name }}</p>
                        <p class="harga-menu">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>

        </div>

        <!-- ================= BAGIAN KANAN (DETAIL PESANAN) ================= -->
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
                        <div class="item-pesanan">
                            <div class="info-item">
                                <p class="nama-item">{{ $item['name'] }}</p>
                                <p class="harga-satuan">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <p class="total-harga-item">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach

                        <hr class="garis-putus">

                        <div class="ringkasan">
                            <div class="baris-ringkasan">
                                <p>Subtotal</p>
                                <p>Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                            </div>
                            <div class="baris-ringkasan">
                                <p>Pajak 10%</p>
                                <p>Rp {{ number_format($pajak, 0, ',', '.') }}</p>
                            </div>
                            <div class="baris-ringkasan total-akhir">
                                <p>Total</p>
                                <p class="harga-total-akhir">Rp {{ number_format($totalAkhir, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <button class="btn-bayar">
                            Lanjut ke pembayaran 
                            <i class='bx bx-chevron-right'></i>
                        </button>
                    @endif

                </div>
            </div>
        </div>
        
    </div>
</body>
</html>