<x-layouts.public title="Hubungi Kami" description="Konsultasikan kebutuhan pendidikan kesetaraan Anda langsung dengan tim PKBM MESRA melalui WhatsApp, telepon, atau email.">
    @php
        $wa = setting('whatsapp_tampil', setting('telepon', '0812-6007-4354'));
        $telp = setting('telepon', '0812-6007-4354');
        $email = setting('email', 'pkbmmesra@gmail.com');
        $koordinat = setting('maps_koordinat');
        $alamat = setting('alamat', 'Jalan Perjuangan Gg. Mufakat No. 31, Kec. Sunggal, Kab. Deli Serdang, Prov. Sumatera Utara');
        $embed = 'https://www.google.com/maps?q='.urlencode($koordinat ?: 'PKBM MESRA '.$alamat).'&z=16&output=embed';
    @endphp
    <section class="relative overflow-hidden bg-primary pb-[150px] pt-12 md:pt-[50px]">
        <div aria-hidden="true" class="pointer-events-none absolute -right-[90px] -top-[200px] h-[400px] w-[400px] rounded-full bg-accent md:-right-[60px] md:-top-[150px] md:h-[330px] md:w-[330px]"></div>
        <div class="container-site relative">
            <x-site.breadcrumb :items="['Hubungi Kami' => null]" light />
            <h1 class="mt-4 text-4xl font-bold text-white md:text-[46px]">Hubungi Kami</h1>
            <p class="mt-4 max-w-[600px] text-base leading-7 text-white/90">Konsultasikan kebutuhan pendidikan kesetaraan Anda langsung dengan tim konsultan kami.</p>
        </div>
    </section>

    <section class="pb-16">
        <div class="container-site">
            {{-- 4 kartu kontak (FR-C01) --}}
            <div class="-mt-[100px] grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['message-circle', 'bg-primary text-white', 'WhatsApp Admin', $wa, 'Chat WhatsApp →', wa_link('Halo Admin PKBM MESRA, saya ingin bertanya tentang pendaftaran.'), true],
                    ['phone', 'bg-accent text-navy', 'Telepon', $telp, 'Hubungi →', 'tel:'.preg_replace('/\D/', '', $telp), false],
                    ['mail', 'bg-primary-100 text-primary', 'Email', $email, 'Kirim Email →', 'mailto:'.$email, false],
                    ['clock', 'bg-navy text-accent', 'Jam Operasional', setting('jam_operasional', 'Senin - Jumat: 08.00 - 16.00 WIB'), setting('jam_tutup', 'Sabtu, Minggu & hari libur tutup'), null, false],
                ] as [$ic, $icCls, $lbl, $val, $cta, $href, $blank])
                    <div class="relative flex flex-col rounded-[22px] border border-line bg-white p-6">
                        <span class="grid h-12 w-12 place-items-center rounded-xl {{ $icCls }}"><x-icon :name="$ic" class="h-5 w-5" /></span>
                        <p class="mt-5 text-[13px] text-ink-soft">{{ $lbl }}</p>
                        <p class="mt-2 break-words {{ $href ? 'text-base' : 'text-sm' }} font-bold text-navy">{{ $val }}</p>
                        @if ($href)
                            <a href="{{ $href }}" @if ($blank) target="_blank" rel="noopener" @endif class="mt-auto inline-flex min-h-[40px] items-center pt-5 text-sm font-bold text-primary after:absolute after:inset-0 hover:underline">{{ $cta }}</a>
                        @else
                            <p class="mt-auto pt-5 text-[13px] text-ink-soft">{{ $cta }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                {{-- Form Kirim Pesan (FR-C02) --}}
                <form method="POST" action="{{ route('public.kontak.kirim') }}" class="rounded-[24px] border border-line bg-white p-6 md:px-7 md:py-10">
                    @csrf
                    <h2 class="text-2xl font-bold text-navy md:text-[26px]">Kirim Pesan</h2>
                    <p class="mt-2 text-sm text-ink-soft">Isi formulir, lalu pesan Anda diteruskan ke WhatsApp Admin.</p>

                    <div class="mt-5" @error('name') data-has-error @enderror>
                        <label for="k-nama" class="label">Nama Lengkap</label>
                        <input id="k-nama" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name" @class(['input h-[50px]', 'input-error' => $errors->has('name')])>
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-5" @error('message') data-has-error @enderror>
                        <label for="k-pesan" class="label">Pesan</label>
                        <textarea id="k-pesan" name="message" rows="5" required maxlength="1000" @class(['input min-h-[120px]', 'input-error' => $errors->has('message')])>{{ old('message') }}</textarea>
                        @error('message')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-whatsapp mt-6 h-[52px] w-full text-[15px]"><x-icon name="message-circle" class="h-4 w-4" /> Kirim via WhatsApp</button>
                </form>

                {{-- Peta + alamat (FR-C03) --}}
                <div class="flex flex-col overflow-hidden rounded-[24px] border border-line bg-white">
                    <div class="relative min-h-[300px] flex-1 bg-[#EEF2F9]">
                        <iframe src="{{ $embed }}" title="Peta lokasi PKBM MESRA" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="absolute inset-0 h-full w-full border-0"></iframe>
                    </div>
                    <div class="flex gap-4 p-6">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-cream text-navy"><x-icon name="map-pin" class="h-5 w-5" /></span>
                        <div>
                            <h2 class="text-lg font-bold text-navy">Alamat</h2>
                            <p class="mt-1.5 text-sm leading-6 text-ink-soft">{{ $alamat }}</p>
                            <a href="{{ setting('maps_url', 'https://maps.google.com/?q=PKBM+MESRA') }}" target="_blank" rel="noopener" class="mt-2 inline-flex min-h-[36px] items-center text-sm font-bold text-primary hover:underline">Buka Titik di Google Maps →</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Banner "Siap mendaftar?" (FR-C04) --}}
            <div class="mt-16 flex flex-col gap-5 rounded-[24px] bg-accent px-6 py-8 md:flex-row md:items-center md:justify-between md:px-9">
                <div>
                    <h2 class="text-2xl font-bold text-navy">Siap mendaftar?</h2>
                    <p class="mt-2 text-sm text-navy">Konsultasikan kebutuhan pendidikan kesetaraan Anda langsung dengan tim konsultan kami.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="{{ wa_link('Halo Admin PKBM MESRA, saya siap mendaftar dan ingin konsultasi.') }}" target="_blank" rel="noopener" class="btn-navy h-12 px-6">Chat WhatsApp</a>
                    <a href="{{ route('public.program') }}" class="btn h-12 bg-white px-6 text-navy hover:bg-cream">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
