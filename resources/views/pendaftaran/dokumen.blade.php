<x-layouts.public :title="'Upload Dokumen '.$program->name" body-class="bg-surface" noindex bar-aksi>
    @php
        $docs = [];
        foreach ($types as $t) {
            $d = $r->document($t->value);
            $docs[$t->value] = $d ? $d->toUploadArray() + ['url' => route('pendaftaran.dokumen.lihat', [$program, $t->value]).'?v='.$d->updated_at->timestamp] : ['uploaded' => false];
        }
        $cfg = [
            'docs' => $docs,
            'required' => collect($types)->map->value->values(),
            'uploadUrl' => url('daftar/'.$program->slug.'/dokumen/__JENIS__'),
        ];
        $tone = ['akta' => 'bg-primary', 'kk' => 'bg-success', 'foto' => 'bg-accent', 'ijazah' => 'bg-navy'];
        $latar = $program->photo_background ?? 'biru';
    @endphp

    <x-daftar.header :program="$program" :step="2" eyebrow="Upload Dokumen Persyaratan" :gratis="false" :crumbs="['Formulir '.$program->name => route('pendaftaran.formulir', $program), 'Upload Dokumen' => null]" />

    <section class="pb-24 pt-7" x-data="uploader(@js($cfg))">
        <div class="container-site grid gap-6 lg:grid-cols-[1fr_320px] lg:gap-7">
            <div class="min-w-0 space-y-5">
                @if (session('draf'))<x-site.alert type="success">{{ session('draf') }}</x-site.alert>@endif
                @if (session('peringatan'))<x-site.alert type="warning">{{ session('peringatan') }}</x-site.alert>@endif

                {{-- Penghitung (FR-U04) --}}
                <div class="rounded-[22px] border border-line bg-white px-6 py-5">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-bold text-navy md:text-lg">Dokumen terunggah</h2>
                        <p class="text-sm font-bold text-primary" aria-live="polite"><span x-text="count"></span> dari {{ count($types) }} dokumen</p>
                    </div>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-[#E8EDF5]" role="progressbar" aria-label="Kemajuan unggah dokumen" :aria-valuenow="count" aria-valuemin="0" aria-valuemax="{{ count($types) }}">
                        <div class="h-full rounded-full bg-primary transition-all duration-300" :style="`width: ${count / {{ count($types) }} * 100}%`"></div>
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($types as $i => $t)
                        @php $j = $t->value; @endphp
                        <div class="rounded-[22px] border bg-white p-5 transition" :class="docs.{{ $j }}?.uploaded ? 'border-success-100' : 'border-line'">
                            <div class="flex gap-4">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl" :class="docs.{{ $j }}?.uploaded ? 'bg-success-50 text-success' : 'bg-primary-100 text-primary'"><x-icon :name="$t->icon()" class="h-5 w-5" /></span>
                                <div>
                                    <h3 class="flex flex-wrap items-center gap-2 text-base font-bold text-navy md:text-[17px]">{{ $i + 1 }}. {{ $t->label() }} <span class="badge border border-danger-100 bg-danger-50 px-2 py-0.5 text-[11px] text-danger">Wajib</span></h3>
                                    <p class="mt-1 text-[13px] leading-5 text-ink-soft">{{ $t->description($program) }}</p>
                                </div>
                            </div>

                            {{-- Sudah terunggah (FR-U03) --}}
                            <div x-show="docs.{{ $j }}?.uploaded && !progress.{{ $j }}" x-cloak class="mt-4 flex items-center gap-3.5 rounded-2xl border border-success-100 bg-success-50 p-3">
                                <a :href="docs.{{ $j }}?.url" target="_blank" rel="noopener" class="block h-14 w-[74px] shrink-0 overflow-hidden rounded-lg {{ $tone[$j] }}" aria-label="Lihat dokumen">
                                    <template x-if="docs.{{ $j }}?.is_image"><img :src="docs.{{ $j }}?.url" alt="" class="h-full w-full object-cover"></template>
                                    <template x-if="!docs.{{ $j }}?.is_image"><span class="flex h-full flex-col justify-center gap-1.5 px-2"><span class="h-1 w-full rounded bg-white/80"></span><span class="h-1 w-4/5 rounded bg-white/80"></span><span class="h-1 w-3/5 rounded bg-white/80"></span></span></template>
                                </a>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-navy" x-text="docs.{{ $j }}?.name"></p>
                                    <p class="mt-0.5 text-xs font-semibold text-success-dark">✓ Berhasil diunggah · <span x-text="docs.{{ $j }}?.size"></span></p>
                                    <div class="mt-1.5 h-1 rounded-full bg-success"></div>
                                </div>
                                <div class="flex shrink-0 flex-col items-center gap-1">
                                    <button type="button" @click="pick('{{ $j }}')" class="min-h-[36px] rounded-lg border border-line bg-white px-3 text-xs font-semibold text-navy hover:border-primary">Ganti</button>
                                    <button type="button" @click="remove('{{ $j }}')" class="min-h-[32px] px-2 text-xs font-semibold text-danger hover:underline">Hapus</button>
                                </div>
                            </div>

                            {{-- Sedang mengunggah --}}
                            <div x-show="progress.{{ $j }}" x-cloak class="mt-4 rounded-2xl border border-primary-200 bg-primary-50 p-4">
                                <p class="text-sm font-semibold text-navy">Mengunggah… <span x-text="progress.{{ $j }} + '%'"></span></p>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white"><div class="h-full bg-primary transition-all" :style="`width:${progress.{{ $j }}}%`"></div></div>
                            </div>

                            {{-- Kosong: area seret-lepas (FR-U01) --}}
                            <div x-show="!docs.{{ $j }}?.uploaded && !progress.{{ $j }}"
                                 @dragover.prevent="dragging = '{{ $j }}'" @dragleave.prevent="dragging = null" @drop.prevent="onDrop('{{ $j }}', $event)"
                                 class="mt-4 rounded-2xl border-2 border-dashed px-4 py-6 text-center transition"
                                 :class="dragging === '{{ $j }}' ? 'border-primary bg-primary-50' : (errors.{{ $j }} ? 'border-danger bg-danger-50' : 'border-[#C9D3EA] bg-surface-soft')">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-primary-100 text-primary"><x-icon name="upload" class="h-5 w-5" /></span>
                                <p class="mt-3 text-sm font-semibold text-navy">Klik untuk unggah atau seret file ke sini</p>
                                <p class="mt-1 text-xs text-ink-soft">Foto JPG/PNG dikecilkan otomatis · PDF maks. 4 MB</p>
                                <div class="mt-4 flex justify-center gap-2.5">
                                    <button type="button" @click="pick('{{ $j }}')" class="btn-primary btn-sm h-10 rounded-lg">Pilih File</button>
                                    <button type="button" @click="pick('{{ $j }}', true)" class="btn-outline btn-sm h-10 rounded-lg"><x-icon name="camera" class="h-4 w-4" /> Ambil Foto</button>
                                </div>
                            </div>
                            <p x-show="errors.{{ $j }}" x-cloak class="field-error" role="alert" x-text="errors.{{ $j }}"></p>

                            <input type="file" data-kompres="tidak" x-ref="file_{{ $j }}" class="hidden" accept="image/jpeg,image/png,application/pdf" @change="onChange('{{ $j }}', $event)" aria-label="Pilih file {{ $t->label() }}">
                            <input type="file" data-kompres="tidak" x-ref="cam_{{ $j }}" class="hidden" accept="image/*" capture="environment" @change="onChange('{{ $j }}', $event)" aria-label="Ambil foto {{ $t->label() }}">
                        </div>
                    @endforeach
                </div>

                <form id="form-draf" method="POST" action="{{ route('pendaftaran.dokumen.draf', $program) }}" class="hidden">@csrf</form>
                <div class="flex flex-col-reverse gap-3 rounded-[22px] border border-line bg-white px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('pendaftaran.formulir', $program) }}" class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-ink-soft hover:text-primary">← Kembali ke Formulir</a>
                    <div class="bar-aksi">
                        <button type="submit" form="form-draf" class="btn-outline h-[52px]">Simpan Draf</button>
                        <a :href="complete ? @js(route('pendaftaran.konfirmasi', $program)) : null" :aria-disabled="!complete"
                           class="btn h-[52px]" :class="complete ? 'bg-primary text-white hover:bg-primary-800' : 'pointer-events-none bg-[#CBD5E1] text-ink-muted'">
                            <span x-text="complete ? 'Lanjut: Konfirmasi →' : 'Lengkapi Dokumen Dulu'"></span>
                        </a>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="rounded-[22px] bg-navy p-6">
                    <p class="text-[11px] font-bold uppercase text-accent">Tips Foto Dokumen</p>
                    <ol class="mt-3 space-y-3 text-[13px] leading-5 text-white">
                        <li class="flex gap-2.5"><span class="font-bold text-accent">1</span> Foto di tempat terang, tidak buram, dan tidak terpotong.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-accent">2</span> Letakkan dokumen di permukaan datar, ambil foto dari atas.</li>
                        <li class="flex gap-2.5"><span class="font-bold text-accent">3</span> Foto siswa memakai latar {{ $latar }}, berpakaian rapi.</li>
                    </ol>
                </div>
                <p class="rounded-2xl border border-accent-100 bg-cream px-4 py-4 text-[13px] leading-5 text-[#5C4400]">Dokumen asli tetap dibawa saat verifikasi di PKBM MESRA.</p>
                <x-daftar.help title="Kesulitan unggah?" text="Kirim foto dokumen lewat WhatsApp Admin" pesan="Halo Admin PKBM MESRA, saya kesulitan mengunggah dokumen pendaftaran {{ $program->name }}." />
            </aside>
        </div>
    </section>
</x-layouts.public>
