{{-- Header formulir per paket + stepper (FR-F01) --}}
@props(['program', 'step' => 1, 'eyebrow' => 'Formulir Pendaftaran', 'crumbs' => [], 'gratis' => true, 'wave' => null])
@php
    $th = $program->theme();
    $wave ??= \App\Models\RegistrationWave::current();
    $tahun = $wave?->academicYear?->name ?? \App\Models\AcademicYear::active()?->name;
    $headerBg = ['A' => 'bg-primary-100', 'B' => 'bg-primary', 'C' => 'bg-accent'][$program->code] ?? 'bg-primary-100';
    $titleCls = $program->code === 'B' ? 'text-white' : 'text-navy';
    $letterCls = ['A' => 'text-[#C7D6FA]', 'B' => 'text-white/15', 'C' => 'text-[#F0B400]'][$program->code] ?? 'text-white/20';
@endphp
<section class="border-b border-line bg-white pb-8 pt-8 md:pt-10">
    <div class="container-site">
        <x-site.breadcrumb :items="array_merge(['Program Paket' => route('public.program')], $crumbs)" />
        <div class="relative mt-4 overflow-hidden rounded-[28px] px-6 py-7 md:px-7 md:py-9 {{ $headerBg }}">
            <span aria-hidden="true" class="pointer-events-none absolute -bottom-4 right-6 text-[150px] font-extrabold leading-none md:right-10 md:text-[210px] {{ $letterCls }}">{{ $program->code }}</span>
            <div class="relative flex items-center gap-5">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-primary md:h-[62px] md:w-[62px]"><x-icon :name="$th['icon']" class="h-6 w-6" /></span>
                <div>
                    <p class="text-xs font-semibold uppercase {{ $titleCls }}">{{ $eyebrow }}</p>
                    <h1 class="mt-1 text-[26px] font-bold leading-tight md:text-[36px] {{ $titleCls }}">{{ $program->fullName() }}</h1>
                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-2">
                        @if ($gratis)<span class="badge px-3 py-1.5 text-xs font-bold {{ $program->code === 'C' ? 'bg-white text-navy' : 'bg-accent text-navy' }}">GRATIS untuk usia di bawah 21 tahun*</span>@endif
                        @if ($tahun)<span class="text-sm font-semibold {{ $titleCls }}">Tahun Pelajaran {{ str_replace('/', ' / ', $tahun) }}</span>@endif
                    </div>
                </div>
            </div>
        </div>
        <x-daftar.stepper :step="$step" class="mt-5" />
    </div>
</section>
