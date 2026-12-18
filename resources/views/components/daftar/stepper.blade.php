@props(['step' => 1])
@php $steps = [1 => 'Isi Formulir', 2 => 'Upload Dokumen', 3 => 'Konfirmasi Data']; @endphp
<ol {{ $attributes->merge(['class' => 'flex items-center gap-2 rounded-2xl border border-line bg-surface-soft px-3 py-3.5 sm:px-4 md:gap-5']) }} aria-label="Langkah pendaftaran">
    @foreach ($steps as $n => $label)
        @php $done = $n < $step; $cur = $n === $step; @endphp
        <li @class(['flex min-w-0 items-center gap-2 md:gap-3', 'flex-1' => ! $loop->last && ! $cur, 'shrink-0 md:flex-1' => ! $loop->last && $cur]) @if ($cur) aria-current="step" @endif>
            <span @class([
                'grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm font-bold',
                'bg-success text-white' => $done,
                'bg-primary text-white' => $cur,
                'border border-line bg-white text-ink-soft' => ! $done && ! $cur,
            ])>{!! $done ? '&#10003;' : $n !!}</span>
            <span class="min-w-0 {{ $cur ? '' : 'hidden md:block' }}">
                <span @class(['block whitespace-nowrap text-[10px] font-bold uppercase', 'text-success' => $done, 'text-primary' => $cur, 'text-ink-soft' => ! $done && ! $cur])>{{ $done ? 'Selesai' : ($cur ? "Langkah $n dari 3" : "Langkah $n") }}</span>
                <span @class(['block whitespace-nowrap text-[13px] font-semibold sm:text-[15px]', 'text-navy' => $done || $cur, 'text-ink-soft' => ! $done && ! $cur])>{{ $label }}</span>
            </span>
            @unless ($loop->last)
                <span aria-hidden="true" class="h-[3px] min-w-3 flex-1 md:mx-1 rounded {{ $done ? 'bg-primary' : 'bg-[#DCE3EE]' }}"></span>
            @endunless
        </li>
    @endforeach
</ol>
