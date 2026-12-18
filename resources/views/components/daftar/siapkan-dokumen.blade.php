{{-- Daftar dokumen yang perlu disiapkan (FR-F03): sidebar di desktop, di atas formulir pada HP --}}
@props(['program'])
<div {{ $attributes->merge(['class' => 'rounded-[22px] border border-line bg-white p-5']) }}>
    <h2 class="text-base font-bold text-navy">Siapkan Dokumen</h2>
    <ul class="mt-3 space-y-2.5">
        @foreach ($program->requirements ?? [] as $req)
            <li class="flex gap-2.5 text-[13px] leading-5 text-navy"><span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full bg-accent"><x-icon name="check" class="h-2.5 w-2.5" stroke="3.5" /></span> {{ $req }}</li>
        @endforeach
    </ul>
</div>
