@php
    $th = $post->category?->theme() ?? (new \App\Models\PostCategory)->theme();
    $h = ['big' => 'min-h-[360px] md:h-full md:min-h-[518px]', 'wide' => 'min-h-[250px]', 'small' => 'min-h-[250px]', 'half' => 'min-h-[250px]'][$size];
    $circle = ['big' => 'right-0 -top-[150px] w-[300px] md:-right-[60px] md:w-[300px]', 'wide' => '-right-[40px] -top-[110px] w-[180px]', 'small' => '-right-[40px] -top-[110px] w-[160px]', 'half' => '-right-[40px] -top-[110px] w-[180px]'][$size];
@endphp
<a href="{{ route('public.blog.show', $post) }}" class="group relative flex h-full flex-col justify-end overflow-hidden rounded-[22px] p-6 transition hover:-translate-y-0.5 {{ $th['bg'] }} {{ $h }}">
    @if ($post->cover_image)
        @php $th['title'] = 'text-white'; $th['meta'] = 'text-white/85'; @endphp
        <x-gambar :path="$post->cover_image" :alt="$post->title" :sizes="$size === 'big' ? '(min-width: 1024px) 640px, 100vw' : '(min-width: 1024px) 420px, 100vw'" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-110" />
        <span aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/5"></span>
    @else
        <span aria-hidden="true" class="absolute aspect-square rounded-full {{ $th['circle'] }} {{ $circle }}"></span>
        <x-icon :name="$post->category?->icon ?? 'file-text'" class="absolute left-6 top-7 {{ $size === 'big' ? 'h-14 w-14' : 'h-8 w-8' }} {{ $th['icon'] }}" stroke="1.75" />
    @endif
    <span class="relative">
        <span class="badge px-2.5 py-1.5 text-[11px] font-bold {{ $th['badge'] }}">{{ $post->category?->name }}</span>
        <span class="mt-3 block font-bold {{ $th['title'] }} {{ $size === 'big' ? 'text-2xl leading-tight md:text-[32px] md:leading-[42px]' : ($size === 'small' ? 'text-lg leading-6' : 'text-xl leading-7 md:text-[22px]') }}">{{ $post->title }}</span>
        @if ($size === 'big')<span class="mt-3 block max-w-[480px] text-[15px] leading-6 {{ $th['meta'] }}">{{ $post->excerpt }}</span>@endif
        <span class="mt-2 block text-xs {{ $th['meta'] }}">{{ tanggal($post->published_at) }} · {{ $post->reading_minutes }} menit baca</span>
    </span>
</a>
