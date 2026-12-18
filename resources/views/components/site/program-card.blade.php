@props(['program'])
<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-[6px] border border-[#D9D9D9] bg-white shadow-[0_4px_10px_rgba(0,0,0,.18)]']) }}>
    <div class="relative aspect-[317/203] overflow-hidden">
        <x-gambar :path="$program->image ?: 'images/kelas-tka.jpg'" :alt="'Kegiatan belajar '.$program->name" sizes="(min-width: 1024px) 320px, (min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover" />
        <div class="absolute inset-x-0 bottom-0 flex items-center gap-2 bg-gradient-to-t from-black/65 to-transparent px-4 pb-3 pt-8">
            <span class="grid h-6 w-6 place-items-center rounded bg-accent text-[11px] font-bold text-navy">{{ $program->code }}</span>
            <span class="text-xs font-semibold text-white">{{ $program->short_description ?: 'Program Kesetaraan' }}</span>
        </div>
    </div>
    <div class="flex flex-1 flex-col px-4 pb-0 pt-4">
        <h3 class="text-xl font-bold text-[#111]">{{ $program->fullName() }}</h3>
        <p class="mt-1 text-[12.5px] leading-[18px] text-ink-soft">{{ \Illuminate\Support\Str::limit($program->description, 140) }}</p>
        <p class="mt-4 text-[11px] font-semibold uppercase tracking-wide text-ink-soft">Fasilitas &amp; Keunggulan</p>
        <ul class="mt-1.5 space-y-1.5 pb-4">
            @foreach (array_slice($program->facilities ?? [], 0, 3) as $f)
                <li class="flex items-start gap-2.5 text-[12.5px] text-ink-soft"><x-icon name="circle-check" class="h-[18px] w-[18px] text-success" stroke="1.75" /> {{ $f }}</li>
            @endforeach
        </ul>
    </div>
    <div class="mt-auto flex items-center justify-between gap-3 border-t border-[#E5E5E5] px-4 py-4">
        <a href="{{ route('public.program') }}#paket-{{ strtolower($program->code) }}" class="inline-flex min-h-[40px] items-center rounded-md bg-[#F0F0F0] px-4 text-xs text-ink-soft hover:bg-[#E5E7EB]">Detail Syarat</a>
        <a href="{{ route('pendaftaran.formulir', $program) }}" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-md bg-accent px-4 text-xs font-bold text-navy hover:bg-[#F5B700]">Daftar {{ $program->name }} <x-icon name="arrow-right" class="h-4 w-4" stroke="2.5" /></a>
    </div>
</article>
