<x-layouts.public body-class="bg-surface">
    @php
        $poin = array_filter(preg_split('/\r?\n/', (string) setting('hero_poin', "Ijazah Resmi Diakui Negara\nJadwal Belajar fleksibel\nSekolah Telah Terakreditasi B\nTersedia Paket A, Paket B dan Paket C")));
        $articleTheme = [
            ['bg' => 'bg-[#1FCB3A]', 'circle' => 'bg-accent', 'icon' => 'text-white', 'badge' => 'bg-white text-[#16A34A]'],
            ['bg' => 'bg-accent', 'circle' => 'bg-white', 'icon' => 'text-navy', 'badge' => 'bg-navy text-white'],
            ['bg' => 'bg-navy', 'circle' => 'bg-primary', 'icon' => 'text-accent', 'badge' => 'bg-accent text-navy'],
        ];
        $galeriTone = ['bg-accent', 'bg-primary-200', 'bg-accent-100', 'bg-[#DCE6FF]'];
    @endphp

    @push('head')
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@context' => 'https://schema.org', '@type' => 'EducationalOrganization',
            'name' => setting('site_name', 'PKBM MESRA'), 'url' => route('public.beranda'), 'logo' => logo_url(),
            'telephone' => setting('telepon', '0812-6007-4354'), 'email' => setting('email', 'pkbmmesra@gmail.com'),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('alamat', 'Jalan Perjuangan Gg. Mufakat No. 31, Kec. Sunggal'), 'addressRegion' => 'Sumatera Utara', 'addressCountry' => 'ID'],
            'sameAs' => array_values(array_filter([setting('instagram_url'), setting('youtube_url'), setting('facebook_url')])),
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    {{-- ============ HERO (FR-H01) ============ --}}
    <section class="hero-utama relative overflow-hidden bg-primary pb-36 pt-14 md:pb-44 md:pt-24 lg:pb-[150px]" data-hero>
        {{-- Banner foto gedung: diganti lewat Admin → Konten → Banner Beranda --}}
        @if (setting('hero_banner_tampil', '1') === '1')
            <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                <img src="{{ banner_url() }}" alt="" fetchpriority="high" data-paralaks="0.25"
                     class="hero-banner absolute inset-0 h-[115%] w-full object-cover mix-blend-luminosity"
                     style="opacity: {{ ((int) setting('hero_banner_opasitas', 42)) / 100 }}; object-position: center {{ (int) setting('hero_banner_posisi', 60) }}%">
                <div class="absolute inset-0 bg-gradient-to-r from-primary/75 via-primary/30 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-primary/70 to-transparent"></div>
            </div>
        @endif
        <div aria-hidden="true" class="sorotan-kursor pointer-events-none absolute inset-0"></div>
        <div aria-hidden="true" class="melayang-lambat pointer-events-none absolute -bottom-[180px] -right-[160px] h-[320px] w-[320px] rounded-full bg-accent md:-bottom-[300px] md:-right-[120px] md:h-[700px] md:w-[700px] lg:bottom-auto lg:left-[58.3%] lg:right-auto lg:top-[358px] lg:h-[630px] lg:w-[630px]"></div>
        <div aria-hidden="true" class="berputar-lambat pointer-events-none absolute right-10 top-10 hidden h-[140px] w-[140px] rounded-full border-2 border-dashed border-white/80 md:block lg:left-[56%] lg:right-auto lg:top-[46px]"></div>
        <div aria-hidden="true" class="melayang pointer-events-none absolute left-[46%] top-[62%] hidden h-5 w-5 rounded-full bg-accent lg:block"></div>
        <div aria-hidden="true" class="denyut pointer-events-none absolute left-[8%] top-[78%] hidden h-3 w-3 rounded-full bg-white/70 md:block"></div>
        <div class="container-site relative grid items-end gap-8 lg:grid-cols-[1fr_360px]">
            <div class="hero-masuk" data-muncul-lewati>
            <h1 class="text-[32px] font-extrabold leading-[1.12] text-white sm:text-5xl lg:text-[64px] lg:leading-[72px]">
                {{ setting('hero_judul_1', 'Wujudkan Impianmu') }}<br>
                {{ setting('hero_judul_2', 'Bersama') }} <span class="teks-kilau">{{ setting('site_name', 'PKBM MESRA') }}</span><br>
                <span class="font-bold">TA {{ $tahun?->name ?? '2027/2028' }}</span>
            </h1>
            <ul class="mt-8 space-y-3 md:mt-12">
                @foreach ($poin as $p)
                    <li class="flex items-center gap-3 text-[15px] font-semibold text-white"><x-icon name="badge-check" class="h-5 w-5" stroke="1.75" /> {{ $p }}</li>
                @endforeach
            </ul>
            <div class="mt-10 flex flex-col gap-4 sm:flex-row sm:gap-8">
                <a href="{{ route('public.program') }}" class="btn-accent h-16 rounded-md px-5 text-[17px] sm:w-[218px] sm:justify-between">Daftar Sekarang <x-icon name="arrow-right" class="h-7 w-7" stroke="1.75" /></a>
                <a href="{{ route('public.brosur') }}" class="btn h-[68px] rounded-md border-2 border-accent bg-white px-6 text-[17px] font-semibold text-navy hover:bg-cream sm:w-[222px]"><x-icon name="file-text" class="h-7 w-7 fill-black text-white" stroke="1.5" /> Unduh Brosur</a>
            </div>
            </div>

            {{-- Foto talent: diganti lewat Admin → Konten → Talent --}}
            <div class="talent-hero relative mx-auto -mb-36 w-[240px] sm:w-[280px] md:-mb-44 lg:-mb-[150px] lg:w-[360px]" data-muncul-lewati>
                <picture>
                    <img src="{{ talent_url('talent_hero', 'images/talent.webp') }}" alt="Warga belajar {{ setting('site_name', 'PKBM MESRA') }}" width="462" height="886" fetchpriority="high" class="relative z-[1] h-auto w-full">
                </picture>
                <div class="lencana-melayang absolute -left-4 top-[30%] z-[2] flex items-center gap-2 rounded-2xl bg-white px-3.5 py-2.5 shadow-soft sm:-left-10">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-success-50 text-success"><x-icon name="badge-check" class="h-5 w-5" /></span>
                    <span class="text-left leading-tight"><span class="block text-[11px] text-ink-muted">Ijazah</span><span class="block text-sm font-bold text-navy">Diakui Negara</span></span>
                </div>
                <div class="lencana-melayang absolute -right-2 top-[55%] z-[2] flex items-center gap-2 rounded-2xl bg-navy px-3.5 py-2.5 text-white shadow-soft [animation-delay:1.2s] sm:-right-8">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-accent text-navy"><x-icon name="clock" class="h-5 w-5" /></span>
                    <span class="text-left leading-tight"><span class="block text-[11px] text-white/70">Jadwal</span><span class="block text-sm font-bold">Fleksibel</span></span>
                </div>
            </div>
        </div>
    </section>

    {{-- Kartu jadwal SPMB (FR-H02): hanya tampil selama pendaftaran dibuka --}}
    @if ($tahun?->waves->contains(fn ($w) => $w->isOpen()))
        <div class="container-site relative z-10 -mt-[76px]">
            <x-site.jadwal-card :tahun="$tahun" />
        </div>
    @endif

    {{-- ============ CEK STATUS (FR-H03) ============ --}}
    <section class="py-14 md:pb-[150px] md:pt-14">
        <div class="container-site text-center">
            <span class="section-badge h-10 rounded-full px-12 text-base md:px-[48px] md:text-lg">Pelacakan SPMB Online</span>
            <h2 class="mt-5 text-3xl font-bold text-[#111] md:text-[38px]">Cek Status Pendaftaran</h2>
            <p class="mt-3 text-sm font-medium text-ink-muted md:text-base">Pantau progres verifikasi berkas dan penerimaan peserta didik baru PKBM MESRA.</p>
            <x-site.cek-status-box class="mx-auto mt-6 max-w-[897px] text-left" />
        </div>
    </section>

    {{-- ============ PROGRAM (FR-H04) ============ --}}
    <section id="program" class="relative overflow-hidden bg-primary pb-12 pt-20">
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-[330px] -left-[230px] h-[860px] w-[860px] rounded-full bg-accent"></div>
        <div class="container-site relative text-center">
            <span class="section-badge h-10 whitespace-nowrap rounded-full px-6 text-sm md:px-16 md:text-lg">Program Kesetaraan</span>
            <h2 class="mt-5 text-3xl font-bold text-white md:text-[38px]">Pilihan Program Kejar Paket</h2>
            <p class="mt-3 text-base font-semibold text-white">Pilih program kejar paket yang ingin diambil</p>
            <div class="mt-6 grid gap-6 text-left sm:grid-cols-2 lg:grid-cols-3 lg:gap-[72px] lg:px-[60px]">
                @foreach ($programs as $i => $program)
                    <x-site.program-card :program="$program" @class(['lg:mt-2' => $i === 1]) />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ KENAPA (FR-H05) ============ --}}
    <section class="py-16 md:py-[76px]">
        <div class="container-site grid gap-10 lg:grid-cols-[440px_1fr] lg:gap-11">
            <div class="relative flex flex-col overflow-hidden rounded-[30px] bg-primary px-8 pt-12 md:px-11 lg:block lg:pb-[360px]" data-muncul="kiri">
                <div aria-hidden="true" class="melayang-lambat absolute -bottom-[120px] -right-[60px] h-[240px] w-[240px] rounded-full bg-accent md:h-[360px] md:w-[360px]"></div>
                <div aria-hidden="true" class="berputar-lambat absolute bottom-[90px] left-[30px] h-[118px] w-[118px] rounded-full border-2 border-dashed border-white/30"></div>

                {{-- Talent berpikir + tanda tanya beranimasi (Admin → Konten → Talent) --}}
                <div class="talent-pikir pointer-events-none relative order-last -mr-4 ml-auto mt-10 w-[210px] sm:-mt-6 lg:absolute lg:bottom-0 lg:right-4 lg:m-0 lg:w-[220px]" aria-hidden="true" data-muncul-lewati>
                    <picture>
                        <img src="{{ talent_url('talent_berpikir', 'images/talent-berpikir.webp') }}" alt="" width="462" height="886" loading="lazy" class="sosok relative z-[1] h-auto w-full">
                    </picture>
                    {{-- gelembung pikiran --}}
                    <span class="awan-pikir left-[2px] top-[6%] h-2.5 w-2.5"></span>
                    <span class="awan-pikir -left-3 top-[-2%] h-4 w-4 [animation-delay:.3s]"></span>
                    <span class="awan-pikir -left-[60px] top-[-12%] grid h-[56px] w-[56px] place-items-center [animation-delay:.6s]"><span class="tanya relative text-[38px] text-primary" style="position:relative">?</span></span>
                    <span class="tanya -right-1 top-[-6%] text-[46px]">?</span>
                    <span class="tanya putih right-[62%] top-[-16%] text-[30px] [animation-delay:.5s]">?</span>
                    <span class="tanya -right-6 top-[14%] text-[26px] [animation-delay:1s]">?</span>
                </div>
                <span class="section-badge relative z-[2] self-start">{{ $reasons->count() ?: 6 }} Alasan</span>
                <h2 class="relative z-[2] mt-6 text-[38px] font-bold leading-[1.15] text-white md:text-[44px]">Kenapa Harus <span class="text-accent">{{ setting('site_name', 'PKBM MESRA') }}?</span></h2>
                <p class="relative z-[2] mt-6 text-[17px] leading-7 text-white/90">Kami berkomitmen memberikan layanan pendidikan terbaik yang fleksibel, berkualitas, dan legal.</p>
                <a href="{{ route('public.program') }}" class="btn relative z-[2] mt-10 h-12 w-[196px] self-start justify-start rounded-lg bg-white px-6 text-[15px] font-bold text-primary hover:bg-primary-50">Daftar Sekarang</a>
            </div>
            <div class="grid content-start gap-5 sm:grid-cols-2">
                @foreach ($reasons as $i => $reason)
                    @php $kuning = $i % 2 === 1; @endphp
                    <div @class(['kartu-alasan group relative flex gap-4 overflow-hidden rounded-[22px] border-2 bg-white p-5 shadow-[0_10px_30px_-12px_rgba(16,24,64,.18)] md:p-6', 'border-primary/15 hover:border-primary' => ! $kuning, 'border-accent/30 hover:border-accent' => $kuning]) data-muncul="zoom" style="--jeda: {{ $i * 90 }}ms">
                        <span aria-hidden="true" @class(['absolute -right-10 -top-10 h-28 w-28 rounded-full opacity-60 transition-transform duration-500 group-hover:scale-[2.2]', 'bg-primary-50' => ! $kuning, 'bg-accent/15' => $kuning])></span>
                        <span @class(['relative grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-[22px] font-extrabold shadow-md', 'bg-primary text-white' => ! $kuning, 'bg-accent text-navy' => $kuning])><span class="angka-alasan" data-hitung="{{ str_pad($reason->number, 2, '0', STR_PAD_LEFT) }}">{{ str_pad($reason->number, 2, '0', STR_PAD_LEFT) }}</span></span>
                        <div class="relative">
                            <h3 class="text-lg font-bold leading-snug text-navy md:text-xl">{{ $reason->title }}</h3>
                            <p class="mt-2 text-sm leading-[22px] text-ink-soft md:text-[15px] md:leading-6">{{ $reason->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ TESTIMONI (FR-H06) ============ --}}
    @if ($testimonials->isNotEmpty())
        <section class="relative overflow-hidden bg-primary pb-20 pt-12" x-data="carousel">
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-[260px] -right-[260px] h-[760px] w-[760px] rounded-full bg-accent lg:left-[58%] lg:right-auto lg:top-[310px]"></div>
            <div class="container-site relative">
                <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                    <div>
                        <span class="section-badge">Testimoni Alumni</span>
                        <h2 class="mt-3 text-3xl font-bold text-white md:text-[44px] md:leading-[56px]">Testimoni Siswa {{ setting('site_name', 'PKBM MESRA') }}</h2>
                        <p class="mt-3 max-w-[680px] text-base leading-7 text-white/90">Dengarkan kisah nyata para warga belajar yang telah berhasil membuka peluang masa depan lebih cerah, melanjutkan kuliah, dan meningkatkan karir.</p>
                    </div>
                    <div class="flex gap-3 md:mb-16">
                        <button type="button" @click="step(-1)" :disabled="atStart" class="grid h-12 w-12 place-items-center rounded-full bg-white text-navy shadow transition disabled:bg-transparent disabled:text-white" aria-label="Testimoni sebelumnya"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                        <button type="button" @click="step(1)" :disabled="atEnd" class="grid h-12 w-12 place-items-center rounded-full bg-white text-navy shadow transition disabled:bg-transparent disabled:text-white" aria-label="Testimoni berikutnya"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                    </div>
                </div>
                <div x-ref="track" class="no-scrollbar mt-8 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2">
                    @foreach ($testimonials as $t)
                        <x-site.testimonial-card :t="$t" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ VIDEO CERITA (FR-H07) ============ --}}
        @php $videos = $testimonials->filter(fn ($t) => $t->video_url || $t->title)->take(6); @endphp
        @if ($videos->isNotEmpty())
            <section class="py-12 md:pb-16" x-data="carousel">
                <div class="container-site">
                    <div class="text-center">
                        <span class="section-badge h-10 whitespace-nowrap rounded-full px-6 text-sm md:px-16 md:text-lg">Dokumentasi &amp; Video Cerita</span>
                        <h2 class="mt-4 text-3xl font-bold text-navy md:text-[44px] md:leading-[56px]">Apa Kata Mereka Tentang {{ setting('site_name', 'PKBM MESRA') }}!</h2>
                        <p class="mx-auto mt-3 max-w-[600px] text-base leading-7 text-ink-soft">Saksikan langsung video testimoni, kisah perjuangan, dan inspirasi nyata dari para warga belajar kami.</p>
                    </div>
                    @if ($videos->count() > 2)
                        <div class="mt-6 flex justify-center gap-3 md:justify-end">
                            <button type="button" @click="step(-1)" :disabled="atStart" class="grid h-12 w-12 place-items-center rounded-full bg-primary text-white shadow transition disabled:bg-line disabled:text-ink-muted" aria-label="Video sebelumnya"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                            <button type="button" @click="step(1)" :disabled="atEnd" class="grid h-12 w-12 place-items-center rounded-full bg-primary text-white shadow transition disabled:bg-line disabled:text-ink-muted" aria-label="Video berikutnya"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                        </div>
                    @endif
                    <div x-ref="track" class="no-scrollbar mt-6 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2">
                        @foreach ($videos->values() as $i => $t)
                            <x-site.video-card :t="$t" :i="$i" besar />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endif

    {{-- ============ ARTIKEL (FR-H08) ============ --}}
    @if ($posts->isNotEmpty())
        <section class="relative overflow-hidden bg-primary pb-20 pt-8 md:pt-[30px]">
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-[300px] -right-[200px] h-[760px] w-[760px] rounded-full bg-accent lg:left-[58%] lg:right-auto lg:top-[380px]"></div>
            <div class="container-site relative">
                <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div>
                        <span class="section-badge">Wawasan &amp; Berita</span>
                        <h2 class="mt-4 text-3xl font-bold text-white md:text-[44px] md:leading-[56px]">Artikel &amp; Informasi Terbaru</h2>
                        <p class="mt-3 max-w-[640px] text-base leading-7 text-white/90">Dapatkan berita terkini, informasi penting penerimaan siswa baru, panduan belajar, serta edukasi kesetaraan dari PKBM MESRA.</p>
                    </div>
                    <a href="{{ route('public.blog.index') }}" class="btn-accent h-12 shrink-0 self-start md:self-auto">Lihat Semua Artikel →</a>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $i => $post)
                        @php $th = $articleTheme[$i % 3]; @endphp
                        <article class="group flex flex-col overflow-hidden rounded-[22px] bg-white">
                            <a href="{{ route('public.blog.show', $post) }}" class="relative block h-[200px] overflow-hidden {{ $th['bg'] }}" tabindex="-1" aria-hidden="true">
                                @if ($post->cover_image)
                                    <x-gambar :path="$post->cover_image" :alt="$post->title" sizes="(min-width: 1024px) 380px, (min-width: 768px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-110" />
                                    <span class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></span>
                                @else
                                    <span class="absolute -bottom-[70px] -right-[40px] h-[200px] w-[200px] rounded-full {{ $th['circle'] }}"></span>
                                    <x-icon :name="$post->category?->icon ?? 'file-text'" class="absolute bottom-9 left-9 h-16 w-16 {{ $th['icon'] }}" stroke="1.75" />
                                @endif
                                <span class="badge absolute left-5 top-5 px-3 py-1.5 text-xs {{ $th['badge'] }}">{{ $post->category?->name }}</span>
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <p class="flex items-center gap-2 text-xs text-ink-muted"><x-icon name="calendar" class="h-3.5 w-3.5 text-success" /> {{ tanggal($post->published_at) }} <span class="h-1 w-1 rounded-full bg-[#CBD5E1]"></span> {{ $post->authorName() }}</p>
                                <h3 class="mt-3 text-xl font-bold leading-7 text-navy"><a href="{{ route('public.blog.show', $post) }}" class="hover:text-primary">{{ $post->title }}</a></h3>
                                <p class="mt-3 line-clamp-3 text-sm leading-6 text-ink-muted">{{ $post->excerpt }}</p>
                                <a href="{{ route('public.blog.show', $post) }}" class="mt-auto pt-5 text-sm font-bold text-primary hover:underline">Baca Selengkapnya →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ GALERI (FR-H09) ============ --}}
    @if ($galeri->isNotEmpty())
        <section class="py-8 md:pb-8 md:pt-8">
            <div class="container-site">
                <span class="section-badge">Dokumentasi</span>
                <div class="mt-4 flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-navy md:text-[40px]">Galeri Kegiatan <span class="text-primary">{{ setting('site_name', 'PKBM MESRA') }}</span></h2>
                        <p class="mt-3 max-w-[640px] text-base leading-7 text-ink-soft">Momen kebersamaan warga belajar, tutor, dan keluarga besar PKBM MESRA dalam kegiatan belajar, ujian, hingga perayaan.</p>
                    </div>
                    <a href="{{ route('public.galeri') }}" class="btn-primary h-12 shrink-0">Lihat Semua Foto →</a>
                </div>
                @php $first = $galeri->first(); @endphp
                <div class="mt-4 grid gap-6 md:grid-cols-[505px_1fr] lg:gap-12">
                    <a href="{{ route('public.galeri', ['kategori' => $first->category?->slug]) }}" class="relative block aspect-[505/405] overflow-hidden rounded-2xl {{ $galeriTone[0] }}">
                        @if ($first->image)<x-gambar :path="$first->image" :alt="$first->title" sizes="(min-width: 768px) 505px, 100vw" class="h-full w-full object-cover" />@endif
                        <span class="absolute inset-x-6 bottom-6 flex items-end justify-between gap-3 rounded-xl bg-white px-3 py-2.5">
                            <span><span class="block text-xs font-semibold text-primary">{{ $first->category?->name }}</span><span class="block text-base font-semibold text-[#111]">{{ $first->title }}</span><span class="block text-[9px] text-ink-soft">{{ tanggal($first->taken_at, 'd F Y') }}</span></span>
                            <span class="text-sm font-semibold text-primary">Lihat Semua Foto →</span>
                        </span>
                    </a>
                    <div class="grid grid-cols-2 gap-4 lg:gap-x-7 lg:gap-y-6">
                        @foreach ($galeri->slice(1, 4)->values() as $i => $g)
                            <a href="{{ route('public.galeri', ['kategori' => $g->category?->slug]) }}" class="group relative block aspect-[290/190] overflow-hidden rounded-xl {{ $galeriTone[0] }}" aria-label="{{ $g->title }}">
                                @if ($g->image)<x-gambar :path="$g->image" :alt="$g->title" sizes="(min-width: 768px) 290px, 50vw" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />@endif
                                <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-3 text-xs font-semibold text-white opacity-0 transition group-hover:opacity-100">{{ $g->title }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ============ LOKASI (FR-H10) ============ --}}
    <section class="relative mt-8 overflow-hidden bg-primary py-16 md:py-[104px]">
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-[330px] -right-[200px] hidden h-[760px] w-[760px] rounded-full bg-accent lg:block lg:left-[58%] lg:right-auto lg:top-[300px]"></div>
        <div class="container-site relative grid items-center gap-10 lg:grid-cols-[440px_1fr] lg:gap-10">
            <div>
                <span class="inline-flex h-10 items-center whitespace-nowrap rounded-full bg-white px-6 text-sm font-bold uppercase text-navy md:px-16 md:text-lg">Lokasi Kami</span>
                <h2 class="mt-6 text-3xl font-bold text-white md:text-[40px]">Kunjungi</h2>
                <p class="mt-4 text-base leading-7 text-white/90">Datang langsung untuk konsultasi dan pendaftaran program Kejar Paket A, B, dan C.</p>
                <dl class="mt-8 space-y-5">
                    @foreach ([['map-pin', 'Alamat', setting('alamat', 'Jalan Perjuangan Gg. Mufakat No. 31, Kec. Sunggal, Kab. Deli Serdang, Prov. Sumatera Utara')], ['clock', 'Jam Operasional', setting('jam_operasional', 'Senin - Jumat: 08.00 - 16.00 WIB')], ['phone', 'Telepon / WhatsApp', setting('telepon', '0812-6007-4354')]] as [$ic, $lbl, $val])
                        <div class="flex gap-3.5">
                            <dt class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white text-navy"><x-icon :name="$ic" class="h-5 w-5" /><span class="sr-only">{{ $lbl }}</span></dt>
                            <dd><span class="block text-xs text-white/90">{{ $lbl }}</span><span class="mt-1 block text-[15px] font-bold leading-6 text-white">{{ $val }}</span></dd>
                        </div>
                    @endforeach
                </dl>
                <a href="{{ setting('maps_url', 'https://maps.google.com/?q=PKBM+MESRA') }}" target="_blank" rel="noopener" class="mt-6 inline-flex min-h-[44px] items-center gap-2.5 px-6 text-sm font-bold text-white hover:text-accent"><x-icon name="navigation" class="h-4 w-4" /> Buka Titik di Google Maps</a>
                <div class="mt-2"><a href="{{ wa_link('Halo Admin PKBM MESRA, saya ingin berkunjung untuk konsultasi pendaftaran.') }}" target="_blank" rel="noopener" class="btn-accent h-12 px-6"><x-icon name="message-circle" class="h-4 w-4" /> Chat WhatsApp</a></div>
            </div>
            <x-site.map-card class="aspect-[688/520]" />
        </div>
    </section>

    {{-- ============ FAQ (FR-H11) & CTA (FR-H12) ============ --}}
    <section class="pb-[72px] pt-14">
        <div class="mx-auto max-w-[860px] px-4 sm:px-6">
            <h2 class="text-center text-3xl font-bold text-navy md:text-[34px]">Pertanyaan yang Sering Diajukan (FAQ)</h2>
            <x-site.faq :faqs="$faqs" class="mt-6" />
            <x-site.cta-ragu class="mt-8" />
        </div>
    </section>

    @push('modals')
        <x-site.video-modal />
    @endpush
</x-layouts.public>
