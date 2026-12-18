@props(['title' => null, 'description' => null, 'ogType' => 'website', 'ogImage' => null, 'noindex' => false, 'bodyClass' => 'bg-white', 'hideFooter' => false, 'hideWhatsapp' => false, 'barAksi' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = setting('site_name', 'PKBM MESRA');
        $metaTitle = trim($title ? $title.' — '.$siteName : $siteName.' — SPMB Program Kesetaraan Paket A, B, C');
        $metaDesc = $description ?: setting('meta_description', 'Sistem Penerimaan Murid Baru (SPMB) PKBM MESRA untuk Program Pendidikan Kesetaraan Paket A, B, dan C. Ijazah resmi diakui negara.');
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?: asset('images/kelas-tka.jpg') }}">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#1D4ED8">
    @if ($noindex)<meta name="robots" content="noindex, nofollow">@endif
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-mesra.png') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body data-animasi class="{{ $bodyClass }} min-h-screen {{ $barAksi ? 'pb-20 md:pb-0' : '' }}">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Lewati ke konten</a>

    <x-site.navbar />

    <main id="konten">
        @if (session('info'))
            <div class="container-site pt-6"><x-site.alert type="info">{{ session('info') }}</x-site.alert></div>
        @endif
        {{ $slot }}
    </main>

    @unless ($hideFooter)
        <x-site.footer />
    @endunless

    @unless ($hideWhatsapp)
        <a href="{{ wa_link('Halo Admin PKBM MESRA, saya ingin bertanya tentang pendaftaran SPMB.') }}" target="_blank" rel="noopener"
           class="fixed {{ $barAksi ? 'bottom-24' : 'bottom-5' }} right-4 z-40 grid h-14 w-14 place-items-center rounded-full bg-success-dark text-white shadow-[0_10px_25px_rgba(31,138,76,.35)] transition hover:scale-105 md:bottom-8 md:right-8"
           aria-label="Chat WhatsApp Admin">
            <x-icon name="message-circle" class="wa-goyang h-6 w-6" />
        </a>
    @endunless

    @stack('modals')
    @stack('scripts')
</body>
</html>
