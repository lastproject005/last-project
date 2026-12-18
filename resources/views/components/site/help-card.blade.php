@props(['title' => 'Ada pertanyaan?', 'text' => 'Chat Admin via WhatsApp untuk info pendaftaran Kejar Paket.', 'pesan' => 'Halo Admin PKBM MESRA, saya ingin bertanya tentang pendaftaran.'])
<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[22px] bg-navy p-6']) }}>
    <span aria-hidden="true" class="absolute -right-10 -top-10 h-28 w-28 rounded-full bg-primary"></span>
    <h2 class="relative text-xl font-bold text-white">{{ $title }}</h2>
    <p class="relative mt-2 text-sm leading-6 text-white/75">{{ $text }}</p>
    <a href="{{ wa_link($pesan) }}" target="_blank" rel="noopener" class="btn-accent relative mt-5 h-11 w-full">Hubungi Admin</a>
</div>
