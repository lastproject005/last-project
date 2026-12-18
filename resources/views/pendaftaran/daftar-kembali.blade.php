<x-layouts.public title="Daftar Kembali" body-class="bg-surface" noindex>
    <section class="pb-24 pt-10">
        <div class="container-site max-w-[680px]">
            <x-site.breadcrumb :items="['Cek Status' => route('pendaftaran.cek-status', ['q' => $r->registration_number]), 'Daftar Kembali' => null]" />
            <div class="mt-5 rounded-[24px] border border-line bg-white p-6 md:p-8">
                <h1 class="text-[26px] font-bold text-navy md:text-[32px]">Daftar di Gelombang Berikutnya</h1>
                @if ($wave)
                    <p class="mt-3 text-sm leading-6 text-ink-soft">Formulir {{ $r->program->fullName() }} untuk <strong class="text-navy">{{ $wave->name }}</strong> akan terisi otomatis dari pendaftaran <span class="font-mono font-semibold text-navy">{{ $r->registration_number }}</span>. Untuk melindungi data pribadi, masukkan tanggal lahir calon peserta didik.</p>
                    <form method="POST" action="{{ request()->fullUrl() }}" class="mt-6">
                        @csrf
                        <label for="birth_date" class="label">Tanggal lahir</label>
                        <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}" max="{{ now()->toDateString() }}" required @class(['input h-[50px]', 'input-error' => $errors->has('birth_date')]) @error('birth_date') aria-invalid="true" aria-describedby="birth_date_err" @enderror>
                        @error('birth_date')<p id="birth_date_err" class="field-error">{{ $message }}</p>@enderror
                        <button type="submit" class="btn-primary mt-5 h-[52px] w-full text-[15px]">Buka Formulir →</button>
                    </form>
                    <p class="mt-4 text-center text-sm text-ink-soft">Ingin memilih paket lain? <a href="{{ route('public.program') }}" class="font-bold text-primary hover:underline">Isi formulir baru</a></p>
                @else
                    <p class="mt-3 text-sm leading-6 text-ink-soft">Saat ini belum ada gelombang yang dibuka.@if ($next) Gelombang berikutnya: <strong class="text-navy">{{ $next->name }}</strong>, {{ $next->rangeLabel('j F Y') }}.@endif Buka kembali halaman ini lewat Cek Status saat pendaftaran dibuka.</p>
                    <a href="{{ wa_link('Halo Panitia SPMB, kapan gelombang pendaftaran berikutnya dibuka?') }}" target="_blank" rel="noopener" class="btn-whatsapp mt-6 h-12 w-full">Tanya Panitia</a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
