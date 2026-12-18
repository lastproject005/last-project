<x-layouts.public title="Cek Status Pendaftaran" description="Pantau progres verifikasi berkas dan penerimaan calon peserta didik baru PKBM MESRA." noindex>
    <section class="relative overflow-hidden bg-primary pb-[110px] pt-12 md:pb-[100px] md:pt-[52px]">
        <div aria-hidden="true" class="pointer-events-none absolute -top-[110px] right-[120px] hidden h-[220px] w-[220px] rounded-full bg-[#3563E9] md:block"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-[180px] -left-[120px] h-[300px] w-[300px] rounded-full border-[60px] border-accent"></div>
        <div class="container-site relative text-center">
            <span class="section-badge">Pelacakan SPMB Online</span>
            <h1 class="mt-5 text-[34px] font-bold text-white md:text-[46px]">Cek Status Pendaftaran</h1>
            <p class="mx-auto mt-4 max-w-[560px] text-base leading-7 text-white/90">Pantau progres verifikasi berkas dan penerimaan calon peserta didik baru PKBM MESRA.</p>
        </div>
    </section>

    @php
        $tidakAda = $q !== '' && ! $r;
        $err = $errors->first('q') ?: ($terlaluBanyak ?? null);
    @endphp
    <section class="pb-20">
        <div class="container-site">
            <form method="GET" action="{{ route('pendaftaran.cek-status') }}" class="relative mx-auto -mt-[96px] max-w-[812px] rounded-[24px] bg-white px-5 pb-2 pt-6 md:px-6" role="search">
                <label for="q" class="block text-xs font-bold uppercase text-ink-soft">Masukkan Nomor Pendaftaran atau NIK</label>
                <div class="mt-2.5 flex flex-col gap-2.5 sm:flex-row">
                    <input id="q" name="q" value="{{ old('q', $q) }}" required maxlength="30" autocomplete="off" placeholder="Contoh: MESRA-2026-7K4P-Q9XD atau NIK 16 digit"
                           @class(['h-14 w-full shrink-0 rounded-xl sm:w-auto sm:flex-1 sm:shrink border-2 px-4 text-base text-navy placeholder:text-[#9AA3B5] focus:outline-none focus:ring-2', 'border-danger focus:ring-danger/20' => $tidakAda || $err, 'border-primary focus:ring-primary/20' => ! ($tidakAda || $err)])
                           @if ($tidakAda || $err) aria-invalid="true" @endif aria-describedby="q-help">
                    <button type="submit" class="btn-accent h-14 px-7 text-base sm:w-[155px]"><x-icon name="search" class="h-4 w-4" stroke="2.5" /> Cari Data</button>
                </div>
                <p id="q-help" class="mt-4 text-[13px] text-ink-soft">*Nomor pendaftaran dapat dilihat pada bukti pendaftaran yang didapat setelah mengisi formulir online.</p>
            </form>

            <div class="mx-auto mt-6 max-w-[964px] space-y-4">
                @if (session('sukses'))<x-site.alert type="success">{{ session('sukses') }}</x-site.alert>@endif
                @if (session('gagal'))<x-site.alert type="danger">{{ session('gagal') }}</x-site.alert>@endif
                @if ($err)<x-site.alert type="danger">{{ $err }}</x-site.alert>@endif
            </div>

            @if ($tidakAda)
                {{-- FR-S05 --}}
                <div class="mx-auto mt-10 flex max-w-[812px] flex-col gap-5 rounded-[24px] border border-danger-100 bg-danger-50 p-6 sm:flex-row md:p-7" role="alert">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-danger text-2xl font-bold text-white">!</span>
                    <div>
                        <h2 class="text-xl font-bold text-navy">Data tidak ditemukan</h2>
                        <p class="mt-2 text-sm leading-6 text-ink-soft">{{ str_starts_with($q, 'MESRA') ? 'Nomor pendaftaran' : 'NIK' }} <strong class="text-navy">{{ $q }}</strong> tidak terdaftar. Periksa kembali nomor pada bukti pendaftaran Anda, atau coba cari menggunakan NIK. Jika masih bermasalah, hubungi panitia SPMB melalui WhatsApp.</p>
                        <div class="mt-4 flex flex-col gap-2.5 sm:flex-row">
                            <a href="{{ wa_link('Halo Panitia SPMB, data pendaftaran saya dengan nomor/NIK '.$q.' tidak ditemukan di Cek Status.') }}" target="_blank" rel="noopener" class="btn-whatsapp h-11">Hubungi Panitia</a>
                            <a href="{{ route('public.program') }}" class="btn-outline h-11">Belum daftar? Daftar Sekarang</a>
                        </div>
                    </div>
                </div>
            @elseif ($r)
                <div class="mx-auto mt-10 grid max-w-[964px] gap-6 lg:grid-cols-[504px_1fr] lg:items-start">
                    @include('pendaftaran.partials.status-card', ['r' => $r, 'aksi' => $aksi])
                    @include('pendaftaran.partials.tahapan', ['steps' => $steps, 'r' => $r])
                </div>
            @else
                <div class="h-24"></div>
            @endif
        </div>
    </section>
</x-layouts.public>
