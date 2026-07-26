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

    <!-- TATA LETAK UTAMA (KIRI & KANAN) -->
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
                <button class="btn-kategori">Paket</button>
                <button class="btn-kategori">Minuman</button>
                <button class="btn-kategori">Snack</button>
            </div>

            <!-- Daftar Menu -->
            <div class="cont-menu">
                <!-- Card 1 -->
                <div class="card-menu">
                    <div class="bungkus-gambar">
                        <i class='bx bx-image-alt icon-placeholder'></i> 
                        <button class="btn-plus">+</button>
                    </div>
                    <div class="bungkus-info">
                        <p class="nama-menu">Ayam Original 1pc</p>
                        <p class="harga-menu">Rp 18.000</p>
                    </div>
                </div>
                
                <!-- Card 2 -->
                <div class="card-menu">
                    <div class="bungkus-gambar">
                        <i class='bx bx-image-alt icon-placeholder'></i> 
                        <button class="btn-plus">+</button>
                    </div>
                    <div class="bungkus-info">
                        <p class="nama-menu">Ayam Spicy 1pc</p>
                        <p class="harga-menu">Rp 20.000</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="card-menu">
                    <div class="bungkus-gambar">
                        <i class='bx bx-image-alt icon-placeholder'></i> 
                        <button class="btn-plus">+</button>
                    </div>
                    <div class="bungkus-info">
                        <p class="nama-menu">Paket Nasi + Ayam</p>
                        <p class="harga-menu">Rp 25.000</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="card-menu">
                    <div class="bungkus-gambar">
                        <i class='bx bx-image-alt icon-placeholder'></i> 
                        <button class="btn-plus">+</button>
                    </div>
                    <div class="bungkus-info">
                        <p class="nama-menu">Es Teh Manis</p>
                        <p class="harga-menu">Rp 6.000</p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="card-menu">
                    <div class="bungkus-gambar">
                        <i class='bx bx-image-alt icon-placeholder'></i> 
                        <button class="btn-plus">+</button>
                    </div>
                    <div class="bungkus-info">
                        <p class="nama-menu">Kentang Goreng</p>
                        <p class="harga-menu">Rp 12.000</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ================= BAGIAN KANAN (DETAIL PESANAN) ================= -->
        <div class="area-kanan">
            <div class="panel-pesanan">
                <!-- Header Merah -->
                <div class="header-pesanan">
                    <p class="teks-kecil">Pesanan #124 - Dine in Meja 4</p>
                    <p class="teks-besar">Pesanan Anda</p>
                </div>

                <!-- Isi Panel -->
                <div class="body-pesanan">
                    
                    <!-- Daftar Pesanan -->
                    <div class="item-pesanan">
                        <div class="info-item">
                            <p class="nama-item">Ayam Original 1pc</p>
                            <p class="harga-satuan">2 x Rp 18.000</p>
                        </div>
                        <p class="total-harga-item">Rp 36.000</p>
                    </div>
                    
                    <div class="item-pesanan">
                        <div class="info-item">
                            <p class="nama-item">Es Teh Manis</p>
                            <p class="harga-satuan">2 x Rp 6.000</p>
                        </div>
                        <p class="total-harga-item">Rp 12.000</p>
                    </div>

                    <div class="item-pesanan">
                        <div class="info-item">
                            <p class="nama-item">Kentang Goreng</p>
                            <p class="harga-satuan">1 x Rp 12.000</p>
                        </div>
                        <p class="total-harga-item">Rp 12.000</p>
                    </div>

                    <hr class="garis-putus">

                    <!-- Ringkasan -->
                    <div class="ringkasan">
                        <div class="baris-ringkasan">
                            <p>Subtotal</p>
                            <p>Rp 60.000</p>
                        </div>
                        <div class="baris-ringkasan">
                            <p>Pajak 10%</p>
                            <p>Rp 6.000</p>
                        </div>
                        <div class="baris-ringkasan total-akhir">
                            <p>Total</p>
                            <p class="harga-total-akhir">Rp 66.000</p>
                        </div>
                    </div>

                    <!-- Tombol Lanjut -->
                    <button class="btn-bayar">
                        Lanjut ke pembayaran 
                        <i class='bx bx-chevron-right'></i>
                    </button>
                    
                </div>
            </div>
        </div>
        
    </div>
</body>
</html>