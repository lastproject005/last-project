{{-- Kotak warna pengganti foto (gaya desain): 0 biru, 1 kuning, 2 navy, 3 biru muda --}}
@props(['tone' => 0, 'icon' => 'image', 'iconClass' => 'h-12 w-12'])
@php
    $t = [
        ['bg-primary', 'bg-accent', 'text-white'],
        ['bg-accent', 'bg-white', 'text-navy'],
        ['bg-navy', 'bg-primary', 'text-accent'],
        ['bg-[#DCE6FF]', 'bg-white', 'text-primary'],
    ][$tone % 4];
@endphp
<div {{ $attributes->merge(['class' => "relative overflow-hidden {$t[0]}"]) }} aria-hidden="true">
    <span class="absolute -bottom-[30%] -right-[12%] aspect-square w-[62%] rounded-full {{ $t[1] }}"></span>
    <span class="absolute inset-0 grid place-items-center"><x-icon :name="$icon" class="{{ $iconClass }} {{ $t[2] }}" stroke="1.75" /></span>
</div>
