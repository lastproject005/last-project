<x-layouts.public :title="'Formulir '.$program->name" body-class="bg-surface" noindex bar-aksi>
    @php
        $hasOld = session()->hasOldInput();
        $v = fn ($k, $d = null) => $hasOld ? old($k) : ($data[$k] ?? $d);
        $act = $v('current_activity') ?? 'tidak';
        $signerLabel = $program->code === 'A' ? 'Nama Orangtua / Wali' : 'Nama Orangtua / Siswa';
    @endphp

    <x-daftar.header :program="$program" :step="1" :wave="$wave" :crumbs="['Formulir '.$program->name => null]" />

    <section class="pb-24 pt-7" x-data="formSpy">
        <div class="container-site grid gap-6 lg:grid-cols-[1fr_320px] lg:gap-7">
            <form method="POST" action="{{ route('pendaftaran.formulir.simpan', $program) }}" novalidate x-data="{ act: @js($act) }" class="min-w-0 space-y-5">
                @csrf
                @if (session('draf'))<x-site.alert type="success">{{ session('draf') }}</x-site.alert>@endif
                @if (session('peringatan'))<x-site.alert type="warning">{{ session('peringatan') }}</x-site.alert>@endif
                @if ($errors->any())
                    <x-site.alert type="danger"><strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki.</strong> Periksa kolom bertanda merah di bawah.
                        @if (str_contains($errors->first('nik'), 'sudah terdaftar'))<a href="{{ route('pendaftaran.cek-status') }}" class="font-bold underline">Buka Cek Status →</a>@endif
                    </x-site.alert>
                @endif
                <x-site.alert type="info">Isi data sesuai dokumen resmi (akta kelahiran, KK, dan ijazah). Bagian bertanda <strong>Diisi bila ada</strong> boleh dikosongkan.</x-site.alert>

                <x-daftar.siapkan-dokumen :program="$program" class="lg:hidden" />

                @foreach ($sections as $section)
                    <fieldset id="bagian-{{ $section['key'] }}" data-form-section class="scroll-mt-24 rounded-[22px] border border-line bg-white px-5 pb-7 pt-6 md:px-7">
                        <legend class="sr-only">Bagian {{ strtoupper($section['key']) }}: {{ $section['title'] }}</legend>
                        <div class="flex items-center gap-3.5 border-b border-line pb-5" aria-hidden="true">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-[10px] bg-navy text-sm font-bold text-accent">{{ strtoupper($section['key']) }}</span>
                            <h2 class="text-base font-bold uppercase text-navy md:text-lg">{{ $section['title'] }}</h2>
                            @if (! empty($section['optional']))<span class="badge bg-[#EEF1F6] text-ink-soft">Diisi bila ada</span>@endif
                        </div>
                        @foreach ($section['items'] as $item)
                            <div @class(['pt-5', 'mt-5 border-t border-line' => isset($item['title']) && ! $loop->first])>
                                @isset($item['title'])
                                    <h3 class="mb-4 text-[15px] font-semibold text-navy">@if ($item['group'] !== '')<span class="mr-1 text-primary">{{ $item['group'] }}.</span>@endif {{ $item['title'] }}</h3>
                                @endisset
                                <div class="grid gap-x-5 gap-y-5 md:grid-cols-2">
                                    @foreach ($item['fields'] as $f)
                                        @isset($f['subheading'])
                                            <p class="text-sm font-semibold text-primary md:col-span-2">{{ $f['subheading'] }}</p>
                                        @else
                                            <x-daftar.field :f="$f" :data="$data" :hide-label="isset($item['title']) && ($f['type'] ?? '') === 'radio' && ! isset($f['no'])" />
                                        @endisset
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        @if ($loop->first)
                            {{-- Peringatan usia (PRD 14): hanya informasi, pendaftaran tetap boleh --}}
                            <div x-data="usiaPendaftar(@js($peringatanUsia))" @change.window="$event.target.name === 'birth_date' && hitung($event.target.value)" aria-live="polite">
                                <div x-cloak x-show="terlaluMuda"><x-site.alert type="warning" class="mt-5">{{ \App\Support\PeringatanUsia::pesanTerlaluMuda($program->code) }}</x-site.alert></div>
                            </div>
                        @endif
                    </fieldset>
                @endforeach

                {{-- Pernyataan & Tanda Tangan (FR-F06) --}}
                <div id="pernyataan" class="rounded-[22px] border border-line bg-white px-5 pb-7 pt-7 md:px-7">
                    <h2 class="text-lg font-bold text-navy md:text-xl">Pernyataan &amp; Tanda Tangan</h2>
                    <div class="mt-5 grid gap-5 md:grid-cols-2">
                        <div @error('signed_place') data-has-error @enderror>
                            <label for="signed_place" class="label">Tempat</label>
                            <input id="signed_place" name="signed_place" value="{{ $v('signed_place', config('spmb.tempat_default')) ?? config('spmb.tempat_default') }}" maxlength="100" @class(['input h-[50px]', 'input-error' => $errors->has('signed_place')])>
                            @error('signed_place')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div @error('signed_date') data-has-error @enderror>
                            <label for="signed_date" class="label">Tanggal</label>
                            <input id="signed_date" type="date" name="signed_date" value="{{ $v('signed_date') ?? now()->toDateString() }}" @class(['input h-[50px]', 'input-error' => $errors->has('signed_date')])>
                            @error('signed_date')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2" @error('signer_name') data-has-error @enderror>
                            <label for="signer_name" class="label">{{ $signerLabel }}</label>
                            <input id="signer_name" name="signer_name" value="{{ $v('signer_name') }}" maxlength="150" placeholder="Nama yang menandatangani" @class(['input h-[50px]', 'input-error' => $errors->has('signer_name')])>
                            @error('signer_name')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="mt-5" @error('statement') data-has-error @enderror>
                        <label class="flex cursor-pointer gap-3.5 rounded-2xl border bg-cream px-5 py-4 text-sm leading-6 text-navy {{ $errors->has('statement') ? 'border-danger' : 'border-accent-100' }}">
                            <input type="checkbox" name="statement" value="1" @checked($hasOld ? old('statement') : $draf?->statement_agreed_at) class="mt-1 h-5 w-5 shrink-0 rounded border-[#9AA3B5] text-primary focus:ring-primary">
                            <span>Saya menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan. Formulir ini menggantikan tanda tangan {{ $program->code === 'A' ? 'Orangtua / Wali' : 'Orangtua / Siswa' }}.</span>
                        </label>
                        @error('statement')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <p class="mt-5 text-[13px] text-ink-soft">Setelah ini, Anda akan diminta mengunggah foto dokumen persyaratan.</p>
                    <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('public.program') }}" class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-ink-soft hover:text-primary">← Kembali ke Program Paket</a>
                        <div class="bar-aksi">
                            <button type="submit" formaction="{{ route('pendaftaran.formulir.draf', $program) }}" formnovalidate class="btn-outline h-[52px]">Simpan Draf</button>
                            <button type="submit" class="btn-primary h-[52px]">Lanjut<span class="max-sm:hidden">: Upload Dokumen</span> →</button>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Sidebar (FR-F03) --}}
            <aside class="hidden lg:block">
                <div class="no-scrollbar space-y-5 lg:sticky lg:top-24 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto">
                    <nav class="rounded-[22px] bg-navy p-5" aria-label="Bagian formulir">
                        <p class="text-[11px] font-bold uppercase text-accent">Bagian Formulir · {{ count($sections) }}</p>
                        <ul class="mt-3 space-y-1">
                            @foreach ($sections as $section)
                                <li><button type="button" @click="go('bagian-{{ $section['key'] }}')" class="flex min-h-[44px] w-full items-center gap-3 rounded-xl px-2 text-left text-[13px] font-semibold transition"
                                        :class="active === 'bagian-{{ $section['key'] }}' ? 'bg-white/10 text-white' : 'text-white/90 hover:bg-white/5'">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-md text-[10px] font-bold" :class="active === 'bagian-{{ $section['key'] }}' ? 'bg-accent text-navy' : 'bg-white/10 text-accent'">{{ strtoupper($section['key']) }}</span>
                                    {{ $section['title'] }}
                                </button></li>
                            @endforeach
                        </ul>
                    </nav>
                    <x-daftar.siapkan-dokumen :program="$program" />
                    <x-daftar.help />
                    <p class="rounded-2xl border border-accent-100 bg-cream px-4 py-4 text-[13px] leading-5 text-[#5C4400]">*syarat &amp; ketentuan berlaku, hubungi admin untuk info lengkap</p>
                </div>
            </aside>
        </div>

        {{-- Navigasi bagian di HP --}}
        <div class="fixed bottom-24 left-4 z-30 md:bottom-8 lg:hidden">
            <button type="button" @click="drawer = true" class="btn-navy h-12 rounded-full px-5 shadow-lg"><x-icon name="list" class="h-4 w-4" /> Bagian Formulir</button>
        </div>
        <div x-cloak x-show="drawer" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Bagian formulir">
            <div class="absolute inset-0 bg-navy/60" @click="drawer = false"></div>
            <nav x-show="drawer" x-transition:enter="transition" x-transition:enter-start="translate-y-full" class="absolute inset-x-0 bottom-0 max-h-[75vh] overflow-y-auto rounded-t-[24px] bg-navy p-5">
                <div class="flex items-center justify-between"><p class="text-xs font-bold uppercase text-accent">Bagian Formulir · {{ count($sections) }}</p><button type="button" @click="drawer = false" class="grid h-11 w-11 place-items-center text-white" aria-label="Tutup"><x-icon name="x" class="h-5 w-5" /></button></div>
                <ul class="mt-2 space-y-1">
                    @foreach ($sections as $section)
                        <li><button type="button" @click="go('bagian-{{ $section['key'] }}')" class="flex min-h-[48px] w-full items-center gap-3 rounded-xl px-2 text-left text-sm font-semibold text-white" :class="active === 'bagian-{{ $section['key'] }}' && 'bg-white/10'"><span class="grid h-7 w-7 place-items-center rounded-md bg-white/10 text-xs font-bold text-accent">{{ strtoupper($section['key']) }}</span>{{ $section['title'] }}</button></li>
                    @endforeach
                    <li><button type="button" @click="go('pernyataan')" class="flex min-h-[48px] w-full items-center gap-3 rounded-xl px-2 text-left text-sm font-semibold text-white"><span class="grid h-7 w-7 place-items-center rounded-md bg-white/10 text-accent"><x-icon name="pencil" class="h-3.5 w-3.5" /></span>Pernyataan &amp; Tanda Tangan</button></li>
                </ul>
            </nav>
        </div>
    </section>
</x-layouts.public>
