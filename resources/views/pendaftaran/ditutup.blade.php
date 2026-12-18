<x-layouts.public title="Pendaftaran Ditutup" noindex>
    <section class="relative overflow-hidden pb-24 pt-16">
        <div aria-hidden="true" class="pointer-events-none absolute -left-[140px] top-[100px] h-[320px] w-[320px] rounded-full bg-accent-50"></div>
        <div class="container-site relative mx-auto max-w-[680px] text-center">
            <span class="mx-auto grid h-24 w-24 place-items-center rounded-full bg-danger-50 text-danger"><x-icon name="lock" class="h-10 w-10" /></span>
            <h1 class="mt-8 text-3xl font-bold text-navy md:text-[38px]">Pendaftaran Ditutup</h1>
            <p class="mt-4 text-base leading-7 text-ink-soft">Saat ini tidak ada gelombang SPMB yang sedang dibuka{{ $program ? ' untuk '.$program->fullName() : '' }}.</p>
            @if ($next)
                <div class="mx-auto mt-8 rounded-[22px] border border-line bg-surface-soft px-6 py-6">
                    <p class="text-sm font-semibold text-ink-soft">Jadwal gelombang berikutnya</p>
                    <p class="mt-2 text-2xl font-bold text-primary">{{ $next->name }}</p>
                    <p class="mt-1 text-base font-semibold text-navy">{{ $next->rangeLabel('j F Y') }}</p>
                </div>
            @else
                <p class="mt-6 text-sm text-ink-soft">Jadwal gelombang berikutnya akan segera diumumkan. Pantau terus situs ini atau hubungi panitia.</p>
            @endif
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ wa_link('Halo Panitia SPMB, kapan gelombang pendaftaran berikutnya dibuka?') }}" target="_blank" rel="noopener" class="btn-whatsapp h-12 px-6"><x-icon name="message-circle" class="h-4 w-4" /> Tanya Panitia</a>
                <a href="{{ route('public.program') }}" class="btn-outline h-12 px-6">Lihat Program Paket</a>
            </div>
        </div>
    </section>
</x-layouts.public>
