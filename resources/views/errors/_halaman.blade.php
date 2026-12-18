{{-- Halaman error bermerek. Sengaja berdiri sendiri (tanpa database dan Vite) agar tetap tampil saat sistem bermasalah. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $judul }} — PKBM MESRA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { min-height: 100vh; display: grid; place-items: center; padding: 24px 16px; background: #F5F8FF; color: #5B6478; font-family: Poppins, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; line-height: 1.6; }
        main { position: relative; overflow: hidden; width: 100%; max-width: 560px; padding: 40px 28px; text-align: center; background: #fff; border: 1px solid #E5EAF5; border-radius: 24px; }
        img { width: 64px; height: 64px; object-fit: contain; }
        .kode { margin-top: 16px; font-size: 72px; font-weight: 800; line-height: 1; color: #1D4ED8; }
        h1 { margin-top: 12px; font-size: 26px; line-height: 1.25; color: #0B1B3A; }
        p { margin-top: 12px; font-size: 15px; }
        .aksi { margin-top: 28px; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        a { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 22px; border-radius: 10px; font-size: 15px; font-weight: 600; text-decoration: none; }
        .utama { background: #FFC107; color: #0B1B3A; }
        .kedua { border: 1px solid #E5EAF5; color: #0B1B3A; }
        a:focus-visible { outline: 3px solid #1D4ED8; outline-offset: 2px; }
        @media (max-width: 480px) { .aksi a { width: 100%; } }
    </style>
</head>
<body>
    <main>
        <img src="{{ asset('images/logo-mesra.png') }}" alt="Logo PKBM MESRA">
        <div class="kode" aria-hidden="true">{{ $kode }}</div>
        <h1>{{ $judul }}</h1>
        <p>{{ $pesan }}</p>
        <div class="aksi">
            <a class="utama" href="{{ url('/') }}">Kembali ke Beranda</a>
            @if ($kode !== '503')<a class="kedua" href="{{ url('/cek-status') }}">Cek Status Pendaftaran</a>@endif
            <a class="kedua" href="https://wa.me/{{ config('spmb.whatsapp') }}" rel="noopener">Hubungi Panitia</a>
        </div>
    </main>
</body>
</html>
