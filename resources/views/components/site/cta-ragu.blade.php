<div {{ $attributes->merge(['class' => 'flex flex-col gap-5 rounded-[22px] bg-navy px-6 py-7 md:flex-row md:items-center md:justify-between md:px-7']) }}>
    <div>
        <h2 class="text-xl font-bold text-white md:text-[22px]">Masih ragu memilih paket yang sesuai?</h2>
        <p class="mt-1 text-sm text-white/75">Konsultasikan pilihan paket &amp; jenjang gratis.</p>
    </div>
    <div class="flex flex-col gap-3 sm:flex-row">
        <a href="{{ wa_link('Halo Admin PKBM MESRA, saya ingin konsultasi memilih paket kesetaraan yang sesuai.') }}" target="_blank" rel="noopener" class="btn-whatsapp h-12 px-5">Chat WhatsApp</a>
        <a href="{{ route('public.program') }}" class="btn-accent h-12 px-5">Daftar Sekarang</a>
    </div>
</div>
