{{-- Gambar konten dengan srcset WebP 480/960/1440 (PRD 15.1). "sizes" = lebar tampil di tiap breakpoint. --}}
@props(['path', 'alt' => '', 'sizes' => '100vw', 'lazy' => true])
@php
    $srcset = collect(\App\Services\Shared\GambarService::varian($path))->map(fn ($p, $l) => media_url($p)." {$l}w")->implode(', ');
@endphp
<img src="{{ media_url($path) }}" alt="{{ $alt }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif @if ($lazy) loading="lazy" @else fetchpriority="high" @endif {{ $attributes }}>
