{{-- Ilustrasi peta (desain Beranda) dengan tautan ke Google Maps --}}
<a href="{{ setting('maps_url', 'https://maps.google.com/?q=PKBM+MESRA') }}" target="_blank" rel="noopener"
   {{ $attributes->merge(['class' => 'group relative block overflow-hidden rounded-[28px] border-[6px] border-white/70 bg-[#EEF2F9] shadow-xl']) }} aria-label="Buka lokasi PKBM MESRA di Google Maps">
    <svg viewBox="0 0 688 520" class="block h-full w-full" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <rect width="688" height="520" fill="#EEF2F9"/>
        @foreach ([[0,10],[125,10],[280,10],[425,10],[575,10],[0,215],[125,215],[425,215],[575,215],[0,345],[125,345],[280,345],[425,345],[575,345]] as $k => [$x,$y])
            <rect x="{{ $x + 6 }}" y="{{ $y + 6 }}" width="{{ $x === 575 ? 105 : 118 }}" height="{{ $y === 215 ? 100 : 76 }}" rx="10" fill="{{ in_array($k, [2, 4, 7]) ? '#DDEFE3' : '#DFE5F0' }}"/>
        @endforeach
        <path d="M600 0 C 610 120, 640 200, 650 300 S 660 450, 640 520" stroke="#C9DBF5" stroke-width="26" fill="none"/>
        <path d="M0 70 C 180 50, 380 120, 688 110" stroke="#fff" stroke-width="26" fill="none"/>
        <path d="M0 300 C 200 290, 400 265, 688 255" stroke="#fff" stroke-width="26" fill="none"/>
        <path d="M270 0 L 290 520" stroke="#fff" stroke-width="20"/>
        <text x="245" y="96" transform="rotate(88 245 96)" font-family="Poppins" font-size="13" font-weight="600" fill="#9AA3B5">Gg. Mufakat</text>
        <text x="462" y="262" font-family="Poppins" font-size="13" font-weight="600" fill="#9AA3B5">Jl. Perjuangan</text>
        <circle cx="343" cy="260" r="45" fill="#1D4ED8" opacity=".12"/>
        <circle cx="343" cy="260" r="22" fill="#1D4ED8" opacity=".2"/>
        <path d="M343 262 C 322 236 308 218 308 198 a35 35 0 0 1 70 0 c0 20 -14 38 -35 64z" fill="#1D4ED8" stroke="#fff" stroke-width="4"/>
        <circle cx="343" cy="196" r="12" fill="#FFC107"/>
    </svg>
    <span class="absolute left-1/2 top-[10%] md:top-[24%] -translate-x-1/2 rounded-full bg-navy px-6 py-2 text-xs font-bold text-white shadow md:text-sm">{{ setting('site_name', 'PKBM MESRA') }}</span>
    <span class="absolute bottom-5 left-5 flex items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-lg">
        <img src="{{ logo_url() }}" alt="" class="h-9 w-9 object-contain">
        <span><span class="block text-sm font-bold text-navy">{{ setting('site_name', 'PKBM MESRA') }}</span><span class="block text-xs text-ink-soft">{{ setting('alamat_singkat', 'Kec. Sunggal, Deli Serdang') }}</span></span>
    </span>
</a>
