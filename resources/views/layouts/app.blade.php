<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <title>Kasir - D'Mac Chicken Crunch</title>
    @livewireStyles
</head>
<body>

    <nav>
        <img src="{{ asset('img/DmacLogo.png') }}" alt="Logo">
        <div class="bungkus-teks">
            <p class="teks1">D'mac Chicken Crunch</p>
            <p class="teks2">Nama Kasir - Soreang</p>
        </div>

        <form action="{{  route('logout-kasir') }}" method="post" style="margin-left: auto">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bx bx-log-out"></i> Logout
            </button>
        </form>
    </nav>

    {{ $slot }}

    @livewireScripts
</body>
</html>