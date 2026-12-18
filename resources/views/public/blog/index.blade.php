<x-layouts.public title="Blog" description="Panduan pendaftaran, wawasan pendidikan kesetaraan, pengumuman, dan tips belajar dari PKBM MESRA.">
    <section class="pb-20 pt-10 md:pt-[60px]">
        <div class="container-site">
            <nav aria-label="Breadcrumb" class="text-[13px] text-ink-soft"><a href="{{ route('public.beranda') }}" class="hover:text-primary">Beranda</a> / <span class="font-semibold text-primary" aria-current="page">Blog</span></nav>
            <h1 class="mt-3 max-w-[480px] text-4xl font-bold leading-[1.15] text-navy md:text-[48px] md:leading-[54px]">Artikel &amp; <span class="text-primary">Informasi</span> Terbaru</h1>
            <p class="mt-4 max-w-[620px] text-base leading-7 text-ink-soft">Panduan pendaftaran, wawasan pendidikan kesetaraan, pengumuman, dan tips belajar dari PKBM MESRA.</p>

            {{-- Grid unggulan (FR-B01) --}}
            @if ($featured->isNotEmpty())
                @php
                    $card = function ($post, $size) {
                        return view('public.blog._featured', ['post' => $post, 'size' => $size]);
                    };
                @endphp
                <div class="mt-6 grid gap-[18px] md:grid-cols-2">
                    @isset($featured[0]) <div class="md:row-span-2">{!! $card($featured[0], 'big') !!}</div> @endisset
                    @isset($featured[1]) <div>{!! $card($featured[1], 'wide') !!}</div> @endisset
                    @if (isset($featured[2]))
                        <div class="grid gap-[18px] sm:grid-cols-2">
                            {!! $card($featured[2], 'small') !!}
                            @isset($featured[3]) {!! $card($featured[3], 'small') !!} @endisset
                        </div>
                    @endif
                    @isset($featured[4]) <div>{!! $card($featured[4], 'half') !!}</div> @endisset
                    @isset($featured[5]) <div>{!! $card($featured[5], 'half') !!}</div> @endisset
                </div>
            @endif

            <div class="mt-12 grid gap-10 lg:grid-cols-[1fr_340px] lg:gap-11">
                <div>
                    <p class="text-sm text-ink-soft">
                        Menampilkan <strong class="text-navy">{{ $posts->total() }}</strong> artikel ·
                        {{ $aktif ? 'Kategori '.$aktif->name : 'Semua kategori' }}@if ($q !== '') · pencarian “{{ $q }}”@endif
                    </p>
                    <div class="mt-4 space-y-5">
                        @forelse ($posts as $post)
                            <article class="grid gap-5 rounded-[20px] border border-line bg-white p-3.5 sm:grid-cols-[250px_1fr] sm:gap-6">
                                <a href="{{ route('public.blog.show', $post) }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden rounded-2xl">
                                    <x-site.post-thumb :post="$post" sizes="(min-width: 640px) 250px, 100vw" class="aspect-[250/170] h-full w-full rounded-2xl" />
                                </a>
                                <div class="pb-2 pr-2 sm:py-2">
                                    <p class="flex flex-wrap items-center gap-2.5 text-xs text-ink-soft"><span class="badge bg-accent-100 text-navy">{{ $post->category?->name }}</span> {{ tanggal($post->published_at) }} · {{ $post->reading_minutes }} menit baca</p>
                                    <h2 class="mt-2.5 text-xl font-bold leading-7 text-navy"><a href="{{ route('public.blog.show', $post) }}" class="hover:text-primary">{{ $post->title }}</a></h2>
                                    <p class="mt-2 line-clamp-2 text-sm leading-6 text-ink-soft">{{ $post->excerpt }}</p>
                                    <a href="{{ route('public.blog.show', $post) }}" class="mt-2.5 inline-flex min-h-[32px] items-center text-sm font-bold text-primary hover:underline">Baca Selengkapnya →</a>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-[20px] border border-dashed border-line px-6 py-14 text-center">
                                <x-icon name="search" class="mx-auto h-9 w-9 text-ink-muted" />
                                <p class="mt-3 font-semibold text-navy">Artikel tidak ditemukan</p>
                                <p class="mt-1 text-sm text-ink-soft">Coba kata kunci lain atau lihat semua kategori.</p>
                                <a href="{{ route('public.blog.index') }}" class="btn-outline mt-5">Lihat semua artikel</a>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-8">{{ $posts->links() }}</div>
                </div>

                <aside class="space-y-6">
                    <form method="GET" action="{{ route('public.blog.index') }}" role="search">
                        @if ($aktif)<input type="hidden" name="kategori" value="{{ $aktif->slug }}">@endif
                        <label for="blog-q" class="sr-only">Cari artikel</label>
                        <div class="relative">
                            <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-soft" />
                            <input id="blog-q" name="q" value="{{ $q }}" placeholder="Cari artikel…" class="h-[52px] w-full rounded-2xl border border-line bg-surface-soft pl-11 pr-4 text-base text-navy placeholder:text-[#9AA3B5] focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 md:text-sm">
                        </div>
                    </form>

                    <nav class="rounded-[20px] border border-line bg-white p-5" aria-label="Kategori artikel">
                        <h2 class="text-base font-semibold text-navy">Kategori</h2>
                        <ul class="mt-3 space-y-1.5">
                            <li><a href="{{ route('public.blog.index', array_filter(['q' => $q])) }}" @class(['flex min-h-[44px] items-center justify-between rounded-xl px-3 text-sm font-semibold', 'bg-primary text-white' => ! $aktif, 'text-navy hover:bg-surface-soft' => $aktif])>Semua <span @class(['grid h-6 min-w-[24px] place-items-center rounded-full px-1.5 text-[11px] font-bold', 'bg-accent text-navy' => ! $aktif, 'bg-[#EEF1F6] text-navy' => $aktif])>{{ $total }}</span></a></li>
                            @foreach ($kategori as $k)
                                <li><a href="{{ route('public.blog.index', array_filter(['kategori' => $k->slug, 'q' => $q])) }}" @class(['flex min-h-[44px] items-center justify-between rounded-xl px-3 text-sm font-semibold', 'bg-primary text-white' => $aktif?->is($k), 'text-navy hover:bg-surface-soft' => ! $aktif?->is($k)])>{{ $k->name }} <span @class(['grid h-6 min-w-[24px] place-items-center rounded-full px-1.5 text-[11px] font-bold', 'bg-accent text-navy' => $aktif?->is($k), 'bg-[#EEF1F6] text-navy' => ! $aktif?->is($k)])>{{ $k->posts_count }}</span></a></li>
                            @endforeach
                        </ul>
                    </nav>

                    @if ($terbaru->isNotEmpty())
                        <div class="rounded-[20px] border border-line bg-white p-5">
                            <h2 class="text-base font-semibold text-navy">Terbaru</h2>
                            <ul class="mt-4 space-y-4">
                                @foreach ($terbaru as $t)
                                    <li><a href="{{ route('public.blog.show', $t) }}" class="group flex gap-3.5">
                                        <x-site.post-thumb :post="$t" sizes="56px" icon-class="h-0 w-0" class="h-14 w-14 shrink-0 rounded-xl" />
                                        <span><span class="block text-sm font-semibold leading-5 text-navy group-hover:text-primary">{{ $t->title }}</span><span class="mt-1 block text-xs text-ink-soft">{{ tanggal($t->published_at) }}</span></span>
                                    </a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <x-site.help-card />
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
