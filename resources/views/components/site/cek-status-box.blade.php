@props(['q' => '', 'error' => null, 'accent' => false])
<form method="GET" action="{{ route('pendaftaran.cek-status') }}" {{ $attributes->merge(['class' => 'rounded-[20px] border border-[#D9DEE8] bg-white p-5 shadow-[0_10px_30px_rgba(11,27,58,.05)] sm:p-8 md:px-12 md:py-10']) }} role="search">
    <label for="cek-q" class="block text-sm font-bold uppercase text-[#111] md:text-lg">Masukkan Nomor Pendaftaran atau NIK</label>
    <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:gap-8">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-6 w-6 -translate-y-1/2 text-ink-muted md:left-7 md:h-8 md:w-8" />
            <input id="cek-q" name="q" value="{{ $q }}" autocomplete="off" inputmode="text" maxlength="30" required
                   placeholder="{{ \App\Services\Pendaftaran\NomorPendaftaranService::CONTOH }}"
                   class="h-14 w-full rounded-xl border bg-white pl-12 pr-4 text-base font-medium uppercase tracking-wide text-navy placeholder:normal-case placeholder:text-[#9AA3B5] focus:outline-none focus:ring-2 md:h-[70px] md:pl-[92px] md:text-2xl {{ $error ? 'border-danger focus:ring-danger/20' : 'border-primary focus:ring-primary/20' }}"
                   @if ($error) aria-invalid="true" aria-describedby="cek-err" @endif>
        </div>
        <button type="submit" class="{{ $accent ? 'btn-accent' : 'btn-primary' }} h-14 rounded-xl px-7 text-base md:h-[70px] md:w-[220px] md:text-xl">
            <x-icon name="search" class="h-6 w-6 md:h-8 md:w-8" /> Cari Data
        </button>
    </div>
    @if ($error)
        <p id="cek-err" class="field-error text-sm">{{ $error }}</p>
    @else
        <p class="mt-3 text-xs font-medium text-ink-muted md:text-sm">Nomor pendaftaran dapat dilihat pada bukti pendaftaran yang didapat setelah mengisi formulir online.</p>
    @endif
</form>
