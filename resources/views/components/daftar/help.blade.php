@props(['title' => 'Ada pertanyaan?', 'text' => 'Chat Admin via WhatsApp', 'pesan' => 'Halo Admin PKBM MESRA, saya ingin bertanya tentang pengisian formulir pendaftaran.'])
<div {{ $attributes->merge(['class' => 'rounded-[22px] border border-line bg-white px-5 py-6 text-center']) }}>
    <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-primary-100 text-primary"><x-icon name="message-circle" class="h-5 w-5" /></span>
    <h2 class="mt-3 text-lg font-bold text-navy">{{ $title }}</h2>
    <p class="mt-1 text-[13px] text-ink-soft">{{ $text }}</p>
    <a href="{{ wa_link($pesan) }}" target="_blank" rel="noopener" class="btn-whatsapp mt-4 h-11 w-full">Hubungi Admin</a>
</div>
