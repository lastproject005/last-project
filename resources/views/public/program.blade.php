<x-layouts.public title="Program Paket" description="Pilihan Program Kejar Paket A (Setara SD), Paket B (Setara SMP), dan Paket C (Setara SMA) di PKBM MESRA. Gratis untuk usia di bawah 21 tahun.">
    {{-- Hero + kuis rekomendasi (FR-P01) --}}
    <section class="pb-12 pt-10 md:pb-16 md:pt-16">
        <div class="container-site grid items-center gap-10 lg:grid-cols-[1fr_540px] lg:gap-12">
            <div>
                <nav aria-label="Breadcrumb" class="text-[13px] text-ink-soft"><a href="{{ route('public.beranda') }}" class="hover:text-primary">Beranda</a> / <span class="font-semibold text-primary" aria-current="page">Kejar Paket</span></nav>
                <span class="section-badge mt-4 px-3 text-[11px]">Program Kesetaraan Resmi</span>
                <h1 class="mt-5 text-4xl font-bold leading-[1.15] text-navy md:text-[46px] md:leading-[52px]">Pilihan Program <span class="text-primary">Kejar Paket</span></h1>
                <p class="mt-6 max-w-[540px] text-base leading-7 text-ink-soft">Pilihan jenjang pendidikan setara formal dengan kurikulum adaptif, bimbingan intensif, dan ijazah resmi negara ber-NPSN Kemendikbudristek.</p>
            </div>

            <div x-data="kuisPaket" class="relative overflow-hidden rounded-[26px] bg-primary p-6 md:p-8">
                <div aria-hidden="true" class="absolute -right-[60px] -top-[60px] h-[190px] w-[190px] rounded-full bg-accent"></div>
                <p class="relative text-[13px] font-semibold text-accent">Cari paket yang cocok</p>
                <h2 class="relative mt-2 text-xl font-bold text-white md:text-2xl">Apa pendidikan terakhir Anda?</h2>
                <div class="relative mt-4 space-y-3" role="radiogroup" aria-label="Pendidikan terakhir">
                    @foreach (['belum_sd' => 'Belum tamat SD', 'sd' => 'Tamat SD / Paket A', 'smp' => 'Tamat SMP / Paket B'] as $val => $lbl)
                        <button type="button" role="radio" :aria-checked="pilihan === '{{ $val }}'" @click="pilihan = '{{ $val }}'"
                                class="flex min-h-[54px] w-full items-center justify-between rounded-xl border-2 px-4 text-left text-[15px] font-semibold transition"
                                :class="pilihan === '{{ $val }}' ? 'border-accent bg-white text-navy' : 'border-transparent bg-[#3563E9] text-white hover:bg-[#3F6BEB]'">
                            {{ $lbl }}
                            <span x-show="pilihan === '{{ $val }}'" class="text-xs font-semibold" x-text="'→ ' + map['{{ $val }}'].nama.split(' (')[0]"></span>
                        </button>
                    @endforeach
                </div>
                <div class="relative mt-4 flex items-center gap-4 rounded-xl bg-white px-4 py-4" aria-live="polite">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-lg bg-accent text-xl font-bold text-navy" x-text="hasil.kode"></span>
                    <div class="flex-1"><p class="text-xs text-ink-soft">Rekomendasi untuk Anda</p><p class="text-base font-semibold text-navy" x-text="hasil.nama"></p></div>
                    <a :href="hasil.anchor" class="text-[13px] font-bold text-primary hover:underline">Lihat detail ↓</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur 4 langkah (FR-P02) --}}
    <section class="pb-16">
        <div class="container-site grid gap-8 lg:grid-cols-[330px_1fr] lg:px-7">
            <div>
                <p class="text-[13px] font-semibold text-primary">Alur pendaftaran</p>
                <h2 class="mt-4 text-3xl font-bold leading-tight text-navy md:text-[34px] md:leading-[38px]">Daftar dalam 4 langkah mudah</h2>
            </div>
            <ol class="grid grid-cols-2 gap-x-3 gap-y-8 md:grid-cols-4">
                @foreach ([['Isi formulir online', 'Lengkapi data diri dan pilih paket.'], ['Siapkan dokumen', 'Unggah dokumen sesuai jenjang.'], ['Verifikasi admin', 'Pantau lewat Cek Pendaftaran.'], ['Mulai belajar', 'Ikuti kelas dengan jadwal fleksibel.']] as $i => [$t, $d])
                    <li class="border-t-4 pt-5 {{ $i % 2 ? 'border-accent' : 'border-primary' }}">
                        <span class="text-xs font-bold text-primary">0{{ $i + 1 }}</span>
                        <h3 class="mt-2 text-base font-semibold text-navy">{{ $t }}</h3>
                        <p class="mt-2 text-[13px] leading-5 text-ink-muted">{{ $d }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Kartu paket + sidebar (FR-P03, FR-P04) --}}
    <section id="persyaratan" class="border-t border-line pb-20">
        <div class="container-site grid gap-8 lg:grid-cols-[1fr_300px]">
            <div class="space-y-8">
                @foreach ($programs as $program)
                    @php $th = $program->theme(); @endphp
                    <article id="paket-{{ strtolower($program->code) }}" class="scroll-mt-28 overflow-hidden rounded-[22px] border border-line bg-white">
                        <header class="relative flex items-center gap-5 overflow-hidden px-6 py-6 md:px-8 {{ $th['header'] }}">
                            <span aria-hidden="true" class="pointer-events-none absolute -bottom-6 right-6 text-[170px] font-extrabold leading-none {{ $th['letter'] }}">{{ $program->code }}</span>
                            <span class="relative grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-white text-primary"><x-icon :name="$th['icon']" class="h-7 w-7" /></span>
                            <div class="relative">
                                <h2 class="text-2xl font-bold md:text-[30px] {{ $th['title'] }}">{{ $program->fullName() }}</h2>
                                <span class="badge mt-2 px-3 py-1.5 text-xs font-bold {{ $th['badge'] }}">GRATIS untuk usia di bawah 21 tahun*</span>
                            </div>
                        </header>
                        <div class="px-6 py-7 md:px-8">
                            <p class="text-base leading-7 text-ink-soft">{{ $program->description }}</p>
                            <div class="mt-6 grid gap-3.5 sm:grid-cols-2">
                                <div class="flex gap-4 rounded-2xl bg-primary-50 p-5">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary text-white"><x-icon name="clock" class="h-5 w-5" /></span>
                                    <div><h3 class="text-[15px] font-semibold text-navy">Lama Belajar</h3><p class="mt-1 text-[13px] leading-5 text-ink-muted">{{ $program->study_duration }}</p></div>
                                </div>
                                <div class="flex gap-4 rounded-2xl bg-cream p-5">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-accent text-navy"><x-icon name="monitor" class="h-5 w-5" /></span>
                                    <div><h3 class="text-[15px] font-semibold text-navy">Metode</h3><p class="mt-1 text-[13px] leading-5 text-ink-muted">{{ $program->method }}</p></div>
                                </div>
                            </div>
                            <h3 class="mt-8 text-lg font-semibold text-navy">Persyaratan Pendaftaran</h3>
                            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach ($program->requirements ?? [] as $req)
                                    <li class="flex items-start gap-3 rounded-xl border border-line px-4 py-3.5 text-[14px] leading-[22px] text-navy">
                                        <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-accent text-navy"><x-icon name="check" class="h-3 w-3" stroke="3" /></span>
                                        <span>{{ $req }}
                                            @if (\Illuminate\Support\Str::contains(strtolower($req), ['pas foto', 'latar']))
                                                <span class="badge ml-1 border px-2 py-0.5 text-[10px] font-bold {{ $program->photo_background === 'merah' ? 'border-danger-100 bg-danger-50 text-danger' : 'border-primary-200 bg-primary-50 text-primary' }}">Latar {{ ucfirst($program->photo_background) }}</span>
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                            @if ($waveOpen)
                                <a href="{{ route('pendaftaran.formulir', $program) }}" class="{{ $th['button'] }} mt-7 h-[52px] px-6 text-[15px]">Daftar {{ $program->fullName() }} →</a>
                            @else
                                <p class="mt-7 inline-flex items-center gap-2 rounded-xl bg-danger-50 px-4 py-3 text-sm font-semibold text-danger"><x-icon name="lock" class="h-4 w-4" /> Pendaftaran sedang ditutup</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="lg:pt-0">
                <div class="space-y-5 lg:sticky lg:top-24">
                    <div class="rounded-[22px] border border-line bg-white px-7 py-6 text-center">
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-primary-100 text-primary"><x-icon name="message-circle" class="h-6 w-6" /></span>
                        <h2 class="mt-4 text-xl font-bold text-navy">Ada pertanyaan?</h2>
                        <p class="mt-1 text-sm text-ink-soft">Chat Admin via WhatsApp</p>
                        <a href="{{ wa_link('Halo Admin PKBM MESRA, saya ingin bertanya tentang program kejar paket.') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5 h-[50px] w-full">Hubungi Admin</a>
                    </div>
                    <p class="rounded-2xl border border-accent-100 bg-cream px-5 py-5 text-[13px] leading-[22px] text-[#5C4400]">*syarat &amp; ketentuan berlaku, hubungi admin untuk info lengkap</p>
                    <nav class="rounded-[22px] bg-navy p-5" aria-label="Lompat ke paket">
                        <p class="px-1 text-[11px] font-bold uppercase tracking-wide text-accent">Lompat ke</p>
                        <ul class="mt-3 space-y-2">
                            @foreach ($programs as $program)
                                <li><a href="#paket-{{ strtolower($program->code) }}" class="flex min-h-[42px] items-center rounded-xl bg-white/5 px-3 text-sm font-semibold text-white hover:bg-white/10">{{ $program->fullName() }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
