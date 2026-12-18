<x-layouts.public title="Pendaftaran Berhasil" noindex hide-whatsapp>
    @php $nomor = $r->registration_number; @endphp
    <section class="relative overflow-hidden pb-24 pt-14 md:pt-16">
        <div aria-hidden="true" class="pointer-events-none absolute -left-[140px] top-[120px] h-[360px] w-[360px] rounded-full bg-accent-50"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-[50px] -top-[80px] h-[220px] w-[220px] rounded-full border-[40px] border-primary-100"></div>
        <div class="container-site relative text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-line bg-surface-soft px-4 py-2 text-[13px] font-semibold text-navy"><span class="h-2.5 w-2.5 shrink-0 rounded-full bg-primary"></span> {{ $r->program->fullName() }} · Tahun Pelajaran {{ $r->wave?->academicYear?->name }}</span>
            <span class="mx-auto mt-8 grid h-[100px] w-[100px] place-items-center rounded-full bg-[#22C55E] text-white"><x-icon name="circle-check" class="h-10 w-10" stroke="2.25" /></span>
            <h1 class="mt-8 text-[32px] font-bold text-navy md:text-[40px]">Pendaftaran Berhasil!</h1>
            <p class="mx-auto mt-4 max-w-[720px] text-base leading-7 text-ink-soft md:text-[17px] md:leading-[29px]">Data formulir pendaftaran Anda telah tersimpan ke sistem SPMB PKBM MESRA. Tim admin kami akan segera memverifikasi dan menghubungi Anda via WhatsApp.</p>

            <div class="mx-auto mt-10 max-w-[560px] rounded-[22px] border border-line bg-surface-soft px-6 py-8" x-data="copyText(@js($nomor))">
                <p class="text-sm font-semibold text-ink-soft">Nomor Bukti Pendaftaran Resmi Anda:</p>
                <p class="mt-3 whitespace-nowrap font-mono text-[clamp(20px,6vw,38px)] font-bold text-[#F0A500]">{{ $nomor }}</p>
                <p class="mt-4 text-[13px] text-ink-muted">Simpan nomor ini untuk melakukan pengecekan status verifikasi murid baru.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                    <button type="button" @click="copy()" class="btn-outline btn-sm h-10 rounded-lg"><x-icon name="copy" class="h-4 w-4" /> <span x-text="copied ? 'Nomor disalin!' : 'Salin Nomor'">Salin Nomor</span></button>
                    <a href="{{ URL::signedRoute('pendaftaran.sukses.pdf', ['nomor' => $nomor]) }}" class="btn-outline btn-sm h-10 rounded-lg"><x-icon name="download" class="h-4 w-4" /> Unduh Bukti (PDF)</a>
                </div>
            </div>

            <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                <a href="{{ wa_link("Halo Panitia SPMB, saya {$r->full_name} sudah mendaftar {$r->program->fullName()} dengan nomor {$nomor}. Mohon konfirmasinya.") }}" target="_blank" rel="noopener" class="btn h-16 rounded-xl bg-[#22C55E] px-8 text-lg font-semibold text-white hover:bg-success"><x-icon name="message-circle" class="h-6 w-6" /> Hubungi Panitia via WhatsApp</a>
                <a href="{{ route('pendaftaran.cek-status', ['q' => $nomor]) }}" class="btn-outline h-16 rounded-xl px-8 text-lg">Cek Status Pendaftaran</a>
            </div>
        </div>
    </section>
</x-layouts.public>
