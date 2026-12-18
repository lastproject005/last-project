@php
    $menus = [
        ['Beranda', 'public.beranda', 'public.beranda'],
        ['Program Paket', 'public.program', 'public.program'],
        ['Galeri Kegiatan', 'public.galeri', 'public.galeri'],
        ['Blog', 'public.blog.index', 'public.blog.*'],
        ['Cek Status Pendaftaran', 'pendaftaran.cek-status', 'pendaftaran.cek-status'],
        ['Hubungi Kami', 'public.kontak', 'public.kontak'],
    ];
@endphp
<header x-data="{ open: false }" class="navbar-masuk sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur" @keydown.escape.window="open = false">
    <div class="mx-auto flex h-[68px] w-full max-w-[1440px] items-center justify-between gap-4 px-4 sm:px-6 md:h-[76px] md:px-8 xl:pl-[114px] xl:pr-[27px]">
        <a href="{{ route('public.beranda') }}" class="group/logo flex items-center gap-2.5" aria-label="Beranda PKBM MESRA">
            <img src="{{ logo_url() }}" alt="Logo PKBM MESRA" class="logo-goyang h-10 w-10 object-contain md:h-11 md:w-11" width="44" height="44">
            <span class="text-lg font-semibold text-[#1F1F1F] md:text-xl">{{ setting('site_name', 'PKBM MESRA') }}</span>
        </a>

        <nav class="hidden items-center gap-px xl:flex" aria-label="Menu utama">
            @foreach ($menus as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @class([
                    'tautan-nav whitespace-nowrap rounded-lg px-2 py-2 text-[14px] transition',
                    'aktif font-semibold text-accent' => request()->routeIs($pattern),
                    'text-[#4B5563] hover:text-primary' => ! request()->routeIs($pattern),
                ]) @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a href="{{ route('public.program') }}" class="btn-accent ml-[22px] h-11 rounded-lg px-[18px] text-base font-bold text-[#1F1F1F]">Daftar Sekarang</a>
        </nav>

        <div class="flex items-center gap-2 xl:-ml-2">
            <x-site.lonceng />
            <button type="button" class="grid h-11 w-11 place-items-center rounded-xl border border-line text-navy xl:hidden" @click="open = !open" :aria-label="open ? 'Tutup menu' : 'Buka menu'" :aria-expanded="open" aria-controls="menu-hp">
                <x-icon name="menu" class="h-6 w-6" x-show="!open" />
                <x-icon name="x" class="h-6 w-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    {{-- Menu HP: turun ke bawah dari navbar (bukan position:fixed, karena navbar memakai backdrop-blur) --}}
    <div x-cloak x-show="open" x-transition.opacity.duration.200ms class="absolute inset-x-0 top-full h-screen bg-navy/50 xl:hidden" @click="open = false" aria-hidden="true"></div>
    <div x-cloak x-show="open" id="menu-hp" role="navigation" aria-label="Menu utama"
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="-translate-y-4 opacity-0"
         class="absolute inset-x-0 top-full max-h-[calc(100vh-68px)] overflow-y-auto rounded-b-3xl border-b border-line bg-white shadow-2xl xl:hidden">
        <nav class="px-4 pb-2 pt-3">
            @foreach ($menus as $i => [$label, $route, $pattern])
                <a href="{{ route($route) }}" @class([
                    'menu-hp-item flex min-h-[52px] items-center justify-between rounded-xl px-4 text-[15px] font-medium',
                    'bg-accent-50 font-semibold text-[#B8860B]' => request()->routeIs($pattern),
                    'text-navy hover:bg-surface-soft' => ! request()->routeIs($pattern),
                ]) style="--i: {{ $i }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    <span @class(['relative', 'after:absolute after:-bottom-1.5 after:left-0 after:h-[3px] after:w-full after:rounded-full after:bg-accent' => request()->routeIs($pattern)])>{{ $label }}</span>
                    <x-icon name="chevron-right" class="h-4 w-4 opacity-50" />
                </a>
            @endforeach
        </nav>
        <div class="grid gap-3 border-t border-line p-4 sm:grid-cols-2">
            <a href="{{ route('public.program') }}" class="btn-accent w-full">Daftar Sekarang</a>
            <a href="{{ wa_link('Halo Admin PKBM MESRA, saya ingin bertanya tentang pendaftaran SPMB.') }}" target="_blank" rel="noopener" class="btn-whatsapp w-full"><x-icon name="whatsapp" class="h-5 w-5" /> Chat WhatsApp</a>
        </div>
    </div>
</header>
