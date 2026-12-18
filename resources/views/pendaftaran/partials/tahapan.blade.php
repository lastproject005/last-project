@use('App\Services\Shared\TahapanService')
<div class="rounded-[24px] border border-line bg-white p-6">
    <h2 class="text-lg font-bold text-navy">Tahapan Pendaftaran</h2>
    <ol class="mt-5">
        @foreach ($steps as $i => $s)
            @php
                $style = TahapanService::stateStyle($s['state']);
                $sym = match ($s['state']) { 'done', 'accepted' => '✓', 'revision' => '!', 'failed' => '✕', 'na' => '–', default => $i + 1 };
                $last = $loop->last;
            @endphp
            <li class="relative flex gap-4 {{ $last ? '' : 'pb-6' }}">
                @unless ($last)<span aria-hidden="true" class="absolute left-[17px] top-10 h-[calc(100%-44px)] w-[3px] rounded {{ $style['line'] }}"></span>@endunless
                <span class="relative z-10 grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm font-bold {{ $style['circle'] }}">{{ $sym }}</span>
                <div class="pt-1">
                    <p class="flex flex-wrap items-center gap-2"><span class="text-[15px] font-bold {{ $style['title'] }}">{{ $s['title'] }}</span> <span class="badge px-2 py-1 text-[10px] {{ $style['badgeClass'] }}">{{ $style['badge'] }}</span></p>
                    <p class="mt-1.5 text-[13px] leading-5 text-ink-soft">{{ $s['desc'] }}</p>
                    @if ($s['date'])<p class="mt-1 text-[11px] text-ink-muted">{{ $s['date'] }}</p>@endif
                </div>
            </li>
        @endforeach
    </ol>
    <p class="mt-5 border-t border-line pt-4 text-[13px] text-ink-soft">Butuh bantuan? <a href="{{ wa_link('Halo Panitia SPMB, saya butuh bantuan terkait pendaftaran nomor '.$r->registration_number.'.') }}" target="_blank" rel="noopener" class="font-bold text-primary hover:underline">Hubungi Admin</a></p>
</div>
