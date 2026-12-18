{{-- Thumbnail artikel: foto sampul bila ada, jika tidak kotak warna kategori (desain Blog) --}}
@props(['post', 'iconClass' => 'h-9 w-9', 'photo' => true, 'circle' => 'bottom-left', 'sizes' => '(min-width: 640px) 420px, 100vw'])
@php $th = $post->category?->theme() ?? (new \App\Models\PostCategory)->theme(); @endphp
@if ($photo && $post->cover_image)
    <x-gambar :path="$post->cover_image" :sizes="$sizes" {{ $attributes->merge(['class' => 'object-cover']) }} />
@else
    <div {{ $attributes->merge(['class' => "relative overflow-hidden {$th['bg']}"]) }} aria-hidden="true">
        <span @class([
            'absolute aspect-square rounded-full '.$th['circle'],
            '-bottom-[45%] -left-[12%] w-[60%]' => $circle === 'bottom-left',
            '-right-[14%] -top-[40%] w-[45%]' => $circle === 'top-right',
        ])></span>
        <span class="absolute inset-0 grid place-items-center"><x-icon :name="$post->category?->icon ?? 'file-text'" class="{{ $iconClass }} {{ $th['icon'] }}" stroke="1.75" /></span>
    </div>
@endif
