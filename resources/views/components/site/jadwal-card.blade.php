@props(['tahun' => null])
@php
    $waves = $tahun?->waves?->where('is_active', true)->values() ?? collect();
    $current = $waves->first(fn ($w) => $w->phase() === 'dibuka');
    $mulai = $waves->sortByDesc('closes_at')->first()?->classes_start_date;
    $mulaiPhase = $mulai && now()->startOfDay()->gte($mulai) ? 'selesai' : 'akan_datang';
    $phaseStyle = [
        'selesai' => ['Selesai', 'bg-primary-100 text-primary', 'bg-primary ring-primary-100', 'bg-primary'],
        'dibuka' => ['DIBUKA', 'bg-success-100 text-success-dark', 'bg-success ring-success-100', 'bg-line'],
        'akan_datang' => ['Akan datang', 'bg-[#EEF1F6] text-ink-soft', 'bg-[#CBD5E1] ring-[#EEF1F6]', 'bg-line'],
    ];
@endphp
<div {{ $attributes->merge(['class' => 'rounded-[24px] bg-white p-6 shadow-[0_20px_50px_rgba(11,27,58,.10)] md:p-8 lg:px-8 lg:py-7']) }}>
    <div class="grid gap-6 lg:grid-cols-[300px_1fr_220px] lg:items-center lg:gap-10">
        <div>
            <p class="text-xs font-bold uppercase tracking-wide text-ink-soft">Jadwal SPMB TA {{ $tahun?->name ?? '—' }}</p>
            @if ($current)
                <p class="mt-2 flex items-center gap-2.5 text-[22px] font-bold text-success-dark"><span class="h-2.5 w-2.5 rounded-full bg-success"></span> Pendaftaran Dibuka</p>
                <p class="mt-1.5 text-sm text-ink-soft">{{ $current->name }} · {{ tanggal($current->opens_at, 'j F') }} – {{ tanggal($current->closes_at, 'j F Y') }}</p>
            @endif
        </div>

        <ol class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-0">
            @foreach ($waves as $w)
                @php $ps = $phaseStyle[$w->phase()]; @endphp
                <li class="relative flex gap-3 sm:block">
                    <div class="flex items-center sm:mb-3">
                        <span class="relative z-10 h-3.5 w-3.5 rounded-full ring-4 {{ $ps[2] }}"></span>
                        <span class="hidden h-[3px] flex-1 sm:block {{ $ps[3] }}"></span>
                    </div>
                    <div>
                        <p class="text-[15px] font-semibold text-navy">{{ $w->name }}</p>
                        <p class="mt-1 text-xs text-ink-soft">{{ $w->rangeLabel() }}</p>
                        <span class="badge mt-2 px-2.5 py-1 text-[11px] {{ $ps[1] }}">{{ $ps[0] }}</span>
                    </div>
                </li>
            @endforeach
            <li class="relative flex gap-3 sm:block">
                <div class="flex items-center sm:mb-3"><span class="relative z-10 h-3.5 w-3.5 rounded-full ring-4 {{ $phaseStyle[$mulaiPhase][2] }}"></span><span class="hidden h-[3px] flex-1 bg-line sm:block"></span></div>
                <div>
                    <p class="text-[15px] font-semibold text-navy">Mulai Belajar</p>
                    <p class="mt-1 text-xs text-ink-soft">{{ $mulai ? tanggal($mulai, 'F Y') : '—' }}</p>
                    <span class="badge mt-2 px-2.5 py-1 text-[11px] {{ $phaseStyle[$mulaiPhase][1] }}">{{ $phaseStyle[$mulaiPhase][0] }}</span>
                </div>
            </li>
        </ol>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
            <a href="{{ route('public.program') }}" class="btn-accent h-12 w-full">Daftar Sekarang</a>
            <a href="{{ route('public.program') }}#persyaratan" class="btn-outline h-12 w-full">Lihat Persyaratan</a>
        </div>
    </div>
</div>
