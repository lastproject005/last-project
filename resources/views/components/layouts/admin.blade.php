@props(['title' => 'Panel Admin'])
@php
    $menu = [
        ['Utama', [
            ['Dashboard', 'admin.dashboard', 'dashboard', 'admin.dashboard'],
            ['Pendaftar', 'admin.pendaftar.index', 'users', 'admin.pendaftar.*'],
        ]],
        ['SPMB', [
            ['Tahun & Gelombang', 'admin.spmb.tahun-pelajaran.index', 'calendar', 'admin.spmb.tahun-pelajaran.*|admin.spmb.gelombang.*'],
            ['Program Paket', 'admin.spmb.program.index', 'graduation-cap', 'admin.spmb.program.*'],
        ]],
        ['Konten', [
            ['Artikel', 'admin.konten.artikel.index', 'file-text', 'admin.konten.artikel.*'],
            ['Kategori Artikel', 'admin.konten.kategori-artikel.index', 'folder', 'admin.konten.kategori-artikel.*'],
            ['Galeri', 'admin.konten.galeri.index', 'image', 'admin.konten.galeri.*'],
            ['Kategori Galeri', 'admin.konten.kategori-galeri.index', 'folder', 'admin.konten.kategori-galeri.*'],
            ['Testimoni', 'admin.konten.testimoni.index', 'star', 'admin.konten.testimoni.*'],
            ['FAQ', 'admin.konten.faq.index', 'help-circle', 'admin.konten.faq.*'],
            ['Alasan', 'admin.konten.alasan.index', 'award', 'admin.konten.alasan.*'],
            ['Banner Beranda', 'admin.konten.banner.edit', 'image', 'admin.konten.banner.*'],
            ['Talent', 'admin.konten.talent.edit', 'image', 'admin.konten.talent.*'],
            ['Notifikasi', 'admin.konten.notifikasi.index', 'bell', 'admin.konten.notifikasi.*'],
            ['Pesan Masuk', 'admin.konten.pesan.index', 'inbox', 'admin.konten.pesan.*'],
        ]],
        ['Sistem', [
            ['Pengaturan', 'admin.sistem.pengaturan', 'settings', 'admin.sistem.pengaturan*'],
            ['Akun Admin', 'admin.sistem.akun.index', 'key', 'admin.sistem.akun.*'],
            ['Log Aktivitas', 'admin.sistem.log', 'history', 'admin.sistem.log'],
        ]],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Admin {{ setting('site_name', 'PKBM MESRA') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="bg-surface-soft text-ink" x-data="{ nav: false }">
    {{-- Sidebar (laci di HP — FR-A16) --}}
    <div x-cloak x-show="nav" x-transition.opacity class="fixed inset-0 z-40 bg-navy/60 lg:hidden" @click="nav = false"></div>
    <aside class="fixed inset-y-0 left-0 z-50 flex w-[264px] -translate-x-full flex-col bg-navy text-white transition-transform duration-200 lg:translate-x-0" :class="nav && 'translate-x-0'" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
            <span class="grid h-9 w-9 place-items-center rounded-lg bg-white p-1"><img src="{{ logo_url() }}" alt="" class="h-full w-full object-contain"></span>
            <span><span class="block text-sm font-bold">{{ setting('site_name', 'PKBM MESRA') }}</span><span class="block text-[11px] text-accent">Panel Admin SPMB</span></span>
        </a>
        <nav class="no-scrollbar flex-1 overflow-y-auto px-3 py-4">
            @foreach ($menu as [$group, $items])
                <p class="mb-1.5 mt-4 px-3 text-[10px] font-bold uppercase tracking-wider text-white/40 first:mt-0">{{ $group }}</p>
                @foreach ($items as [$label, $route, $icon, $pattern])
                    @php $on = request()->routeIs(...explode('|', $pattern)); @endphp
                    <a href="{{ route($route) }}" @class(['flex min-h-[42px] items-center gap-3 rounded-xl px-3 text-[13px] font-medium transition', 'bg-white/10 text-white' => $on, 'text-white/70 hover:bg-white/5 hover:text-white' => ! $on]) @if ($on) aria-current="page" @endif>
                        <x-icon :name="$icon" class="h-[18px] w-[18px] {{ $on ? 'text-accent' : '' }}" />
                        <span class="flex-1">{{ $label }}</span>
                        @if ($route === 'admin.konten.pesan.index' && ($pesanBaru ?? 0) > 0)<span class="rounded-full bg-accent px-2 py-0.5 text-[10px] font-bold text-navy">{{ $pesanBaru }}</span>@endif
                    </a>
                @endforeach
            @endforeach
        </nav>
        <div class="border-t border-white/10 p-3">
            <a href="{{ route('public.beranda') }}" target="_blank" class="flex min-h-[40px] items-center gap-3 rounded-xl px-3 text-[13px] text-white/70 hover:bg-white/5 hover:text-white"><x-icon name="external-link" class="h-4 w-4" /> Lihat Situs</a>
        </div>
    </aside>

    <div class="lg:pl-[264px]">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-white/95 px-4 backdrop-blur md:px-6">
            <button type="button" class="grid h-11 w-11 place-items-center rounded-xl border border-line lg:hidden" @click="nav = true" aria-label="Buka menu"><x-icon name="menu" class="h-5 w-5" /></button>
            <h1 class="min-w-0 flex-1 truncate text-base font-bold text-navy md:text-lg">{{ $title }}</h1>
            <div class="flex items-center gap-2" x-data="{ open: false }">
                <button type="button" @click="open = !open" @click.outside="open = false" class="flex min-h-[44px] items-center gap-2.5 rounded-xl px-2 hover:bg-surface-soft" :aria-expanded="open">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-primary text-xs font-bold text-white">{{ auth()->user()->initials() }}</span>
                    <span class="hidden text-left sm:block"><span class="block text-[13px] font-semibold text-navy">{{ auth()->user()->name }}</span><span class="block text-[11px] text-ink-soft">Admin</span></span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-ink-soft" />
                </button>
                <div x-cloak x-show="open" x-transition class="absolute right-4 top-14 w-52 rounded-2xl border border-line bg-white p-2 shadow-card">
                    <a href="{{ route('admin.sistem.akun.edit', auth()->user()) }}" class="flex min-h-[40px] items-center gap-2.5 rounded-xl px-3 text-sm text-navy hover:bg-surface-soft"><x-icon name="key" class="h-4 w-4" /> Ganti Kata Sandi</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="flex min-h-[40px] w-full items-center gap-2.5 rounded-xl px-3 text-sm text-danger hover:bg-danger-50"><x-icon name="log-out" class="h-4 w-4" /> Keluar</button></form>
                </div>
            </div>
        </header>
        <main class="px-4 py-6 md:px-6 md:py-8">
            @if (session('sukses'))<x-site.alert type="success" class="mb-5">{{ session('sukses') }}</x-site.alert>@endif
            @if (session('gagal'))<x-site.alert type="danger" class="mb-5">{{ session('gagal') }}</x-site.alert>@endif
            @if ($errors->any() && ! ($hideErrors ?? false))
                <x-site.alert type="danger" class="mb-5"><strong>Periksa kembali isian:</strong><ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-site.alert>
            @endif
            {{ $slot }}
        </main>
    </div>
</body>
</html>
