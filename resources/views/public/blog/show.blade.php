<x-layouts.public :title="$post->title" :description="$post->excerpt" og-type="article" :og-image="$post->cover_image ? media_url($post->cover_image) : null">
    @push('head')
        <meta property="article:published_time" content="{{ $post->published_at?->toAtomString() }}">
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->title,
            'datePublished' => $post->published_at?->toAtomString(), 'dateModified' => $post->updated_at?->toAtomString(),
            'author' => ['@type' => 'Organization', 'name' => 'PKBM MESRA'], 'image' => $post->cover_image ? media_url($post->cover_image) : asset('images/kelas-tka.jpg'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="pb-20 pt-10 md:pt-[60px]">
        <div class="container-site">
            <nav aria-label="Breadcrumb" class="text-[13px] text-ink-soft">
                <a href="{{ route('public.beranda') }}" class="hover:text-primary">Beranda</a> /
                <a href="{{ route('public.blog.index') }}" class="hover:text-primary">Blog</a> /
                <a href="{{ route('public.blog.index', ['kategori' => $post->category?->slug]) }}" class="font-semibold text-primary" aria-current="page">{{ $post->category?->name }}</a>
            </nav>

            <div class="mt-4 grid gap-8 lg:grid-cols-[1fr_340px]">
                <article class="overflow-hidden rounded-[24px] border border-line bg-white">
                    @if ($post->cover_image)
                        <x-gambar :path="$post->cover_image" :alt="$post->title" :lazy="false" sizes="(min-width: 1024px) 795px, 100vw" class="aspect-[795/380] w-full object-cover" />
                    @else
                        <x-site.post-thumb :post="$post" :photo="false" circle="top-right" icon-class="h-20 w-20" class="aspect-[795/380] w-full" />
                    @endif
                    <div class="px-5 pb-8 pt-7 md:px-9">
                        <p class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[13px] text-ink-soft">
                            <span class="badge bg-accent px-3 py-1.5 text-xs font-bold text-navy">{{ $post->category?->name }}</span>
                            <span class="flex items-center gap-1.5"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ tanggal($post->published_at, 'j M Y') }}</span>
                            <span class="flex items-center gap-1.5"><x-icon name="user" class="h-3.5 w-3.5" /> {{ $post->authorName() }}</span>
                            <span>· {{ $post->reading_minutes }} menit baca</span>
                        </p>
                        <h1 class="mt-5 text-[28px] font-bold leading-[1.25] text-navy md:text-[34px] md:leading-[45px]">{{ $post->title }}</h1>
                        <div class="prose-artikel mt-6">{!! $post->body !!}</div>

                        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5" x-data="share(@js($post->title), @js(route('public.blog.show', $post)))">
                            <p class="flex items-center gap-2 text-sm text-ink-soft"><x-icon name="sparkles" class="h-4 w-4 text-accent" /> Kategori: {{ $post->category?->name }}</p>
                            <div class="relative">
                                <button type="button" @click="go()" class="btn-outline h-11 rounded-xl"><x-icon name="share" class="h-4 w-4" /> Bagikan Artikel</button>
                                <div x-cloak x-show="menu" @click.outside="menu = false" x-transition class="absolute bottom-full right-0 z-10 mb-2 w-56 rounded-2xl border border-line bg-white p-2 shadow-card">
                                    <a href="https://wa.me/?text={{ urlencode($post->title.' '.route('public.blog.show', $post)) }}" target="_blank" rel="noopener" class="flex min-h-[44px] items-center gap-2.5 rounded-xl px-3 text-sm font-semibold text-navy hover:bg-surface-soft"><x-icon name="whatsapp" class="h-4 w-4 text-success-dark" /> Bagikan ke WhatsApp</a>
                                    <button type="button" @click="copy()" class="flex min-h-[44px] w-full items-center gap-2.5 rounded-xl px-3 text-sm font-semibold text-navy hover:bg-surface-soft"><x-icon name="link" class="h-4 w-4 text-primary" /> <span x-text="copied ? 'Tautan disalin!' : 'Salin tautan'"></span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <aside class="space-y-5">
                    <div class="rounded-[22px] border border-line bg-white px-6 py-5">
                        <h2 class="text-base font-semibold text-navy">Info Artikel</h2>
                        <dl class="mt-3 divide-y divide-line text-sm">
                            <div class="flex justify-between gap-4 py-3"><dt class="text-ink-soft">Kategori</dt><dd class="font-semibold text-navy">{{ $post->category?->name }}</dd></div>
                            <div class="flex justify-between gap-4 py-3"><dt class="text-ink-soft">Tanggal</dt><dd class="font-semibold text-navy">{{ tanggal($post->published_at, 'j M Y') }}</dd></div>
                            <div class="flex justify-between gap-4 py-3"><dt class="text-ink-soft">Penulis</dt><dd class="font-semibold text-navy">{{ $post->authorName() }}</dd></div>
                        </dl>
                    </div>
                    @if ($lainnya->isNotEmpty())
                        <div class="rounded-[22px] border border-line bg-white px-6 py-5">
                            <h2 class="text-base font-semibold text-navy">Artikel Lainnya</h2>
                            <ul class="mt-4 space-y-4">
                                @foreach ($lainnya as $l)
                                    <li><a href="{{ route('public.blog.show', $l) }}" class="group flex gap-3">
                                        <x-site.post-thumb :post="$l" sizes="72px" icon-class="h-5 w-5" class="h-[60px] w-[72px] shrink-0 rounded-lg" />
                                        <span><span class="block text-[13px] font-semibold leading-[18px] text-navy group-hover:text-primary">{{ $l->title }}</span><span class="mt-1 block text-[11px] text-ink-soft">{{ $l->category?->name }} · {{ tanggal($l->published_at, 'j M Y') }}</span></span>
                                    </a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="relative overflow-hidden rounded-[22px] bg-primary p-6">
                        <span aria-hidden="true" class="absolute -right-12 -top-12 h-[150px] w-[150px] rounded-full bg-accent"></span>
                        <h2 class="relative text-xl font-bold text-white">Ingin bergabung?</h2>
                        <p class="relative mt-2 text-sm leading-6 text-white/85">Pendaftaran Paket A, B, &amp; C dibuka. Gratis untuk usia di bawah 21 tahun*.</p>
                        <a href="{{ route('public.program') }}" class="btn-accent relative mt-5 h-11 w-full">Daftar Sekarang</a>
                    </div>
                </aside>
            </div>

            @if ($bacaJuga->isNotEmpty())
                <h2 class="mt-16 text-2xl font-bold text-navy">Baca Juga</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:max-w-[852px]">
                    @foreach ($bacaJuga as $b)
                        <article class="overflow-hidden rounded-[20px] border border-line bg-white">
                            <a href="{{ route('public.blog.show', $b) }}" tabindex="-1" aria-hidden="true"><x-site.post-thumb :post="$b" circle="top-right" icon-class="h-12 w-12" class="aspect-[415/200] w-full" /></a>
                            <div class="p-5">
                                <p class="flex items-center gap-2.5 text-xs text-ink-soft"><span class="badge bg-accent text-navy">{{ $b->category?->name }}</span> {{ tanggal($b->published_at, 'j M Y') }}</p>
                                <h3 class="mt-2.5 text-lg font-bold leading-6 text-navy"><a href="{{ route('public.blog.show', $b) }}" class="hover:text-primary">{{ $b->title }}</a></h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
