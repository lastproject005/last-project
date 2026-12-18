<x-layouts.public :title="'Konfirmasi Data '.$program->name" body-class="bg-surface" noindex>
    @php
        $foto = $r->document('foto');
        $fotoUrl = $foto && $foto->isImage() ? route('pendaftaran.dokumen.lihat', [$program, 'foto']).'?v='.$foto->updated_at->timestamp : null;
        $signerLabel = $program->code === 'A' ? 'Nama Orangtua / Wali' : 'Nama Orangtua / Siswa';
        $tahun = $r->wave?->academicYear?->name ?? \App\Models\AcademicYear::active()?->name;
    @endphp

    <x-daftar.header :program="$program" :step="3" eyebrow="Konfirmasi Data Pendaftaran" :gratis="false" :crumbs="['Formulir '.$program->name => route('pendaftaran.formulir', $program), 'Konfirmasi Data' => null]" />

    <section class="pb-24 pt-7">
        <div class="container-site grid gap-6 lg:grid-cols-[1fr_340px] lg:gap-7">
            <div class="min-w-0 space-y-5">
                @if (session('peringatan'))<x-site.alert type="warning">{{ session('peringatan') }}</x-site.alert>@endif
                <x-site.alert type="warning">Periksa kembali semua data di bawah. Klik <strong>Ubah</strong> pada bagian yang perlu diperbaiki sebelum mengirim pendaftaran.</x-site.alert>
                @foreach ($peringatanUsia as $pesan)<x-site.alert type="info">{{ $pesan }}</x-site.alert>@endforeach

                {{-- Ringkasan per bagian (FR-K02) --}}
                @foreach ($sections as $section)
                    <div class="rounded-[22px] border border-line bg-white px-5 py-6 md:px-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[10px] bg-navy text-sm font-bold text-accent">{{ strtoupper($section['key']) }}</span>
                                <h2 class="text-[15px] font-bold uppercase text-navy md:text-base">{{ $section['title'] }}</h2>
                            </div>
                            <a href="{{ route('pendaftaran.formulir', $program) }}#bagian-{{ $section['key'] }}" class="inline-flex min-h-[40px] shrink-0 items-center gap-1.5 rounded-lg border border-line px-3 text-[13px] font-semibold text-primary hover:border-primary"><x-icon name="pencil" class="h-3.5 w-3.5" /> Ubah</a>
                        </div>
                        <dl class="mt-4 grid gap-x-7 md:grid-cols-2">
                            @foreach (\App\Support\FormSchema::summary($section, $data) as $row)
                                @isset($row['heading'])
                                    <p class="pt-4 text-[13px] font-semibold text-primary md:col-span-2">{{ $row['heading'] }}</p>
                                @else
                                    <div class="border-b border-line py-3 {{ $row['span'] === 2 ? 'md:col-span-2' : '' }}">
                                        <dt class="text-xs text-ink-soft">{{ $row['label'] }}</dt>
                                        <dd class="mt-1 break-words text-[15px] font-semibold {{ $row['value'] === '—' ? 'text-ink-muted' : 'text-navy' }}">{{ $row['value'] }}</dd>
                                    </div>
                                @endisset
                            @endforeach
                        </dl>
                    </div>
                @endforeach

                {{-- Dokumen (FR-K03) --}}
                <div class="rounded-[22px] border border-line bg-white px-5 py-6 md:px-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[15px] font-bold uppercase text-navy md:text-base">Dokumen Persyaratan</h2>
                        <a href="{{ route('pendaftaran.dokumen', $program) }}" class="inline-flex min-h-[40px] items-center gap-1.5 rounded-lg border border-line px-3 text-[13px] font-semibold text-primary hover:border-primary"><x-icon name="pencil" class="h-3.5 w-3.5" /> Ubah</a>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                        @foreach ($types as $t)
                            @php $d = $r->document($t->value); $url = route('pendaftaran.dokumen.lihat', [$program, $t->value]).'?v='.$d?->updated_at?->timestamp; @endphp
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="block rounded-2xl border border-line p-2.5 hover:border-primary">
                                <span class="block aspect-[4/3] overflow-hidden rounded-xl bg-primary-50">
                                    @if ($d?->isImage())
                                        <img src="{{ $url }}" alt="{{ $t->label() }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <span class="grid h-full place-items-center text-primary"><x-icon name="file-text" class="h-8 w-8" /></span>
                                    @endif
                                </span>
                                <span class="mt-2 block truncate text-[13px] font-semibold text-navy">{{ $t->shortLabel() }}</span>
                                <span class="block text-xs font-semibold text-success-dark">✓ Terunggah</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Kirim (FR-K05) --}}
                <form method="POST" action="{{ route('pendaftaran.kirim', $program) }}" x-data="{ ok: {{ old('confirm') ? 'true' : 'false' }}, sending: false }" @submit="sending = true" class="rounded-[22px] border border-line bg-white px-5 py-6 md:px-6">
                    @csrf
                    <input type="hidden" name="signed_place" value="{{ $r->signed_place }}">
                    <input type="hidden" name="signed_date" value="{{ $r->signed_date?->toDateString() }}">
                    <input type="hidden" name="signer_name" value="{{ $r->signer_name }}">
                    <p class="flex flex-wrap gap-x-6 gap-y-1 text-sm text-ink-soft">
                        <span>Tempat: <strong class="text-navy">{{ $r->signed_place ?: '—' }}</strong></span>
                        <span>Tanggal: <strong class="text-navy">{{ tanggal($r->signed_date) }}</strong></span>
                        <span>{{ $signerLabel }}: <strong class="text-navy">{{ $r->signer_name ?: '—' }}</strong></span>
                    </p>
                    @if ($errors->hasAny(['signed_place', 'signed_date', 'signer_name']))
                        <p class="field-error">Lengkapi tempat, tanggal, dan nama penanda tangan di bagian Pernyataan pada formulir.</p>
                    @endif
                    <label class="mt-4 flex cursor-pointer gap-3.5 rounded-2xl border bg-surface-soft px-5 py-4 text-sm leading-6 text-navy {{ $errors->has('confirm') ? 'border-danger' : 'border-primary-200' }}" @error('confirm') data-has-error @enderror>
                        <input type="checkbox" name="confirm" value="1" x-model="ok" class="mt-1 h-5 w-5 shrink-0 rounded border-[#9AA3B5] text-primary focus:ring-primary">
                        <span>Saya sudah memeriksa dan menyatakan bahwa seluruh data dan dokumen di atas benar.</span>
                    </label>
                    @error('confirm')<p class="field-error">{{ $message }}</p>@enderror
                    <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('pendaftaran.dokumen', $program) }}" class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-ink-soft hover:text-primary">← Kembali ke Upload Dokumen</a>
                        <button type="submit" :disabled="!ok || sending" class="btn-primary h-[52px] px-7 text-[15px]"><span x-text="sending ? 'Mengirim…' : 'Kirim Pendaftaran →'">Kirim Pendaftaran →</span></button>
                    </div>
                </form>
            </div>

            {{-- Sidebar profil (FR-K04) --}}
            <aside class="order-first space-y-5 lg:order-none">
                <div class="rounded-[24px] bg-navy px-6 pb-6 pt-6 text-center lg:sticky lg:top-24">
                    <span class="mx-auto block h-[118px] w-24 overflow-hidden rounded-xl border-4 border-white {{ $program->photo_background === 'merah' ? 'bg-[#B91C1C]' : 'bg-primary' }}">
                        @if ($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="Pas foto {{ $r->full_name }}" class="h-full w-full object-cover">
                        @else
                            <span class="flex h-full flex-col items-center justify-end"><span class="h-8 w-8 rounded-full bg-white/90"></span><span class="mt-1 h-9 w-16 rounded-t-full bg-white/90"></span></span>
                        @endif
                    </span>
                    <p class="mt-4 text-lg font-bold text-white">{{ $r->full_name }}</p>
                    <p class="mt-1 text-[13px] text-white/70">{{ config('spmb.options.gender.'.$r->gender) }} · {{ $r->birth_place }}, {{ tanggal($r->birth_date) }}</p>
                    <span class="badge mt-3 bg-accent px-3 py-1.5 text-xs font-bold text-navy">{{ $program->fullName() }}</span>
                    <dl class="mt-5 space-y-2.5 border-t border-white/10 pt-4 text-left text-[13px]">
                        <div class="flex justify-between"><dt class="text-white/70">Data formulir</dt><dd class="font-semibold text-[#4ADE80]">✓ Lengkap</dd></div>
                        <div class="flex justify-between"><dt class="text-white/70">Dokumen</dt><dd class="font-semibold text-[#4ADE80]">✓ {{ $r->uploadedCount() }} / {{ count($types) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-white/70">Tahun Pelajaran</dt><dd class="font-semibold text-white">{{ $tahun ?? '—' }}</dd></div>
                    </dl>
                </div>
                <x-daftar.help class="hidden lg:block" title="Ada data yang keliru?" text="Klik Ubah pada bagian terkait, atau tanyakan ke Admin." pesan="Halo Admin PKBM MESRA, saya ingin bertanya tentang data pendaftaran saya." />
            </aside>
        </div>
    </section>
</x-layouts.public>
