<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link rel="stylesheet" href="{{ asset('css/errors-404.css') }}">
</head>
<body>

    <div class="error-container">
        <div class="error-code">404</div>
        <h1 class="error-title">HALAMAN TIDAK DI TEMUKAN</h1>
        <p class="error-description">
            halaman yang kamu cari tidak dapat di termukan, Ayo masukan Alamat URL yang benar !
        </p>
        <a href="{{ url('/') }}" class="btn-back">
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>