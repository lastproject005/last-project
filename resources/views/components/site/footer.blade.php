<footer class="bg-navy text-white">
    <div class="container-site grid gap-10 py-12 md:grid-cols-[1.5fr_.8fr_1fr] md:gap-8 md:py-12">
        <div>
            <a href="{{ route('public.beranda') }}" class="flex items-center gap-2.5">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-white p-1"><img src="{{ logo_url() }}" alt="Logo PKBM MESRA" class="h-full w-full object-contain"></span>
                <span class="text-lg font-semibold">{{ setting('site_name', 'PKBM MESRA') }}</span>
            </a>
            <p class="mt-4 max-w-[330px] text-sm leading-6 text-white/80">{{ setting('footer_deskripsi', 'Sistem Penerimaan Murid Baru (SPMB) untuk Program Pendidikan Kesetaraan Paket A, B, dan C. Ijazah resmi diakui negara.') }}</p>
            <div class="mt-5 flex gap-2">
                @foreach (['instagram' => 'instagram_url', 'youtube' => 'youtube_url', 'facebook' => 'facebook_url'] as $ic => $key)
                    @if (setting($key))
                        <a href="{{ setting($key) }}" target="_blank" rel="noopener" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 transition hover:bg-accent hover:text-navy" aria-label="{{ ucfirst($ic) }}"><x-icon :name="$ic" class="h-[18px] w-[18px]" /></a>
                    @endif
                @endforeach
            </div>
        </div>
        <div>
            <h2 class="text-[15px] font-semibold text-white">Program Kesetaraan</h2>
            <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                @forelse ($footerPrograms ?? [] as $p)
                    <li><a href="{{ route('public.program') }}#paket-{{ strtolower($p->code) }}" class="hover:text-accent">{{ $p->fullName() }}</a></li>
                @empty
                    <li>Paket A (Setara SD)</li><li>Paket B (Setara SMP)</li><li>Paket C (Setara SMA)</li>
                @endforelse
            </ul>
            <h2 class="mt-6 text-[15px] font-semibold text-white">Website Belajar</h2>
            <a href="{{ setting('elearning_url', 'https://elearning.mesramediacendekia.sch.id/') }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-sm text-white/80 hover:text-accent">E-Learning PKBM MESRA <x-icon name="external-link" class="h-4 w-4" /></a>
        </div>
        <div>
            <h2 class="text-[15px] font-semibold text-white">Hubungi Kami</h2>
            <address class="mt-4 space-y-2.5 text-sm not-italic leading-6 text-white/80">
                <p>{{ setting('alamat', 'Jalan Perjuangan Gg. Mufakat No. 31, Kec. Sunggal, Kab. Deli Serdang, Prov. Sumatera Utara') }}</p>
                <a href="{{ setting('maps_url', 'https://maps.google.com/?q=PKBM+MESRA') }}" target="_blank" rel="noopener" class="inline-block text-[13px] font-semibold text-accent hover:underline">Buka Titik di Google Maps →</a>
                <p><a href="tel:{{ preg_replace('/\D/', '', setting('telepon', '081260074354')) }}" class="hover:text-accent">{{ setting('telepon', '0812-6007-4354') }}</a></p>
                <p><a href="mailto:{{ setting('email', 'pkbmmesra@gmail.com') }}" class="hover:text-accent">{{ setting('email', 'pkbmmesra@gmail.com') }}</a></p>
                <p>{{ setting('jam_operasional', 'Senin - Jumat: 08.00 - 16.00 WIB') }}</p>
            </address>
        </div>
    </div>
    <div class="container-wide border-t border-white/10">
        <p class="py-6 text-[13px] text-white/75 lg:px-6">© {{ setting('copyright_tahun', '2027') }} {{ setting('site_name', 'PKBM MESRA') }}. All rights reserved.</p>
    </div>
</footer>
