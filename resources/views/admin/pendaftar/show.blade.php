@use('App\Enums\RegistrationStatus', 'S')
@use('App\Support\FormSchema')
<x-layouts.admin :title="'Pendaftar '.$r->registration_number">
    @php $st = $r->status; $sections = $r->program->formSections(); @endphp

    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('admin.pendaftar.index') }}" class="mb-4 inline-flex min-h-[40px] items-center gap-1.5 text-sm font-semibold text-ink-soft hover:text-primary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali</a>

    <div class="mb-6 flex flex-col gap-4 rounded-[20px] border border-line bg-white p-5 md:flex-row md:items-center md:justify-between">
        <div class="flex items-center gap-4">
            @php $foto = $r->document('foto'); @endphp
            @if ($foto?->isImage())
                <img src="{{ route('admin.dokumen', $foto) }}" alt="" class="h-16 w-14 rounded-lg object-cover">
            @else
                <span class="grid h-14 w-14 place-items-center rounded-full bg-primary text-lg font-bold text-white">{{ $r->initials() }}</span>
            @endif
            <div>
                <p class="text-xs font-semibold text-primary">{{ $r->registration_number }}</p>
                <h2 class="text-xl font-bold text-navy">{{ $r->full_name }}</h2>
                <p class="text-sm text-ink-soft">{{ $r->program->fullName() }} · {{ $r->wave?->name }} {{ $r->wave?->academicYear?->name }} · Usia {{ $r->age_at_registration ?? '—' }} th</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <x-admin.status-badge :status="$st" class="px-3.5 py-2 text-xs" />
            <a href="{{ route('admin.pendaftar.pdf', $r) }}" class="btn-outline h-10 px-4 text-sm"><x-icon name="printer" class="h-4 w-4" /> PDF Formulir</a>
            <a href="{{ 'https://wa.me/'.preg_replace('/^0/', '62', (string) $r->phone).'?text='.rawurlencode("Halo {$r->full_name}, kami dari Panitia SPMB PKBM MESRA terkait pendaftaran nomor {$r->registration_number}.") }}" target="_blank" rel="noopener" class="btn-whatsapp h-10 px-4 text-sm"><x-icon name="message-circle" class="h-4 w-4" /> Chat Pendaftar</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">
        <div class="min-w-0 space-y-5">
            {{-- Dokumen + pratinjau (FR-A03) --}}
            <x-admin.card title="Dokumen Persyaratan">
                <div x-data="{ open: false, src: '', pdf: false, title: '', zoom: false }" class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($r->program->documentTypes() as $t)
                        @php $d = $r->document($t->value); @endphp
                        <div class="rounded-2xl border p-2.5 {{ $d?->review_status === 'revision' ? 'border-warning' : 'border-line' }}">
                            @if ($d)
                                <button type="button" class="block aspect-[4/3] w-full overflow-hidden rounded-xl bg-surface-soft" @click="open = true; zoom = false; src = @js(route('admin.dokumen', $d)); pdf = {{ $d->isImage() ? 'false' : 'true' }}; title = @js($t->label())">
                                    @if ($d->isImage())<img src="{{ route('admin.dokumen', $d) }}" alt="{{ $t->label() }}" class="h-full w-full object-cover" loading="lazy">@else<span class="grid h-full place-items-center text-primary"><x-icon name="file-text" class="h-8 w-8" /></span>@endif
                                </button>
                                <p class="mt-2 text-[13px] font-semibold text-navy">{{ $t->shortLabel() }}</p>
                                <p class="text-[11px] text-ink-soft">{{ $d->sizeLabel() }} · {{ tanggal($d->uploaded_at, 'j M, H.i') }}</p>
                                @if ($d->review_status === 'revision')<p class="mt-1 text-[11px] font-semibold text-warning-700">Perbaikan: {{ $d->revision_note }}</p>@elseif ($d->review_status === 'ok')<p class="mt-1 text-[11px] font-semibold text-success-dark">✓ Sesuai</p>@endif
                            @else
                                <div class="grid aspect-[4/3] place-items-center rounded-xl bg-danger-50 text-xs font-semibold text-danger">Belum ada</div>
                                <p class="mt-2 text-[13px] font-semibold text-navy">{{ $t->shortLabel() }}</p>
                            @endif
                        </div>
                    @endforeach

                    <div x-cloak x-show="open" class="fixed inset-0 z-[60] flex flex-col bg-navy/90 p-4" @keydown.escape.window="open = false" role="dialog" aria-modal="true">
                        <div class="mb-3 flex items-center justify-between text-white">
                            <p class="font-semibold" x-text="title"></p>
                            <div class="flex gap-2">
                                <button type="button" x-show="!pdf" @click="zoom = !zoom" class="btn btn-sm bg-white/10 text-white" x-text="zoom ? 'Perkecil' : 'Perbesar'"></button>
                                <a :href="src" target="_blank" class="btn btn-sm bg-white/10 text-white">Buka di tab baru</a>
                                <button type="button" @click="open = false" class="grid h-10 w-10 place-items-center rounded-full bg-accent text-navy" aria-label="Tutup"><x-icon name="x" class="h-5 w-5" /></button>
                            </div>
                        </div>
                        <div class="flex-1 overflow-auto rounded-xl bg-white/5" @click.self="open = false">
                            <template x-if="pdf"><iframe :src="src" class="h-full w-full rounded-xl bg-white" title="Pratinjau PDF"></iframe></template>
                            <template x-if="!pdf"><img :src="src" alt="" class="mx-auto cursor-zoom-in" :class="zoom ? 'max-w-none w-[180%]' : 'max-h-full max-w-full object-contain'" @click="zoom = !zoom"></template>
                        </div>
                    </div>
                </div>
            </x-admin.card>

            {{-- Isian formulir per bagian --}}
            @foreach ($sections as $section)
                <details class="group rounded-[20px] border border-line bg-white" @if ($loop->first) open @endif>
                    <summary class="flex min-h-[56px] cursor-pointer list-none items-center gap-3 px-5 py-3">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-navy text-xs font-bold text-accent">{{ strtoupper($section['key']) }}</span>
                        <span class="flex-1 text-sm font-bold uppercase text-navy">{{ $section['title'] }}</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-ink-soft transition group-open:rotate-180" />
                    </summary>
                    <dl class="grid gap-x-6 border-t border-line px-5 pb-4 md:grid-cols-2">
                        @foreach (FormSchema::summary($section, $data) as $row)
                            @isset($row['heading'])
                                <p class="pt-3 text-xs font-semibold text-primary md:col-span-2">{{ $row['heading'] }}</p>
                            @else
                                <div class="border-b border-line py-2.5 {{ $row['span'] === 2 ? 'md:col-span-2' : '' }}"><dt class="text-[11px] text-ink-soft">{{ $row['label'] }}</dt><dd class="mt-0.5 break-words text-sm font-semibold {{ $row['value'] === '—' ? 'text-ink-muted' : 'text-navy' }}">{{ $row['value'] }}</dd></div>
                            @endisset
                        @endforeach
                    </dl>
                </details>
            @endforeach
            <x-admin.card title="Pernyataan">
                <p class="text-sm text-ink">{{ $r->signed_place }}, {{ tanggal($r->signed_date) }} — <strong>{{ $r->signer_name }}</strong> · disetujui {{ tanggal($r->statement_agreed_at, 'j M Y, H.i') }}</p>
            </x-admin.card>
        </div>

        {{-- Panel verifikasi (FR-A04) --}}
        <div class="space-y-5">
            <x-admin.card title="Aksi Verifikasi">
                @if ($r->admin_note)<p class="mb-4 rounded-xl bg-surface-soft px-4 py-3 text-xs leading-5 text-ink"><strong class="text-navy">Keterangan panitia saat ini:</strong> {{ $r->admin_note }}</p>@endif
                <div class="space-y-4">
                    @if (in_array($st, [S::Submitted, S::NeedsRevision], true))
                        <form method="POST" action="{{ route('admin.pendaftar.mulai', $r) }}">@csrf<button class="btn-accent h-11 w-full">{{ $st === S::Submitted ? 'Mulai Verifikasi' : 'Verifikasi Ulang' }}</button></form>
                    @endif

                    @if ($st === S::Verifying)
                        <form method="POST" action="{{ route('admin.pendaftar.verifikasi', $r) }}" class="space-y-2">
                            @csrf
                            <textarea name="catatan" rows="2" class="input text-sm" placeholder="Catatan untuk pendaftar (opsional)"></textarea>
                            <button class="btn-primary h-11 w-full"><x-icon name="check-circle" class="h-4 w-4" /> Berkas Terverifikasi</button>
                        </form>
                        <details class="rounded-2xl border border-warning-100 bg-warning-50 p-4" @if ($errors->has('dokumen') || $errors->has('batas') || $errors->has('dokumen.*')) open @endif>
                            <summary class="cursor-pointer text-sm font-bold text-warning-700">Tandai Perlu Perbaikan</summary>
                            <form method="POST" action="{{ route('admin.pendaftar.perbaikan', $r) }}" class="mt-3 space-y-3">
                                @csrf
                                @foreach ($r->program->documentTypes() as $t)
                                    <div x-data="{ on: {{ old('dokumen.'.$t->value.'.pilih') ? 'true' : 'false' }} }" class="rounded-xl bg-white p-3">
                                        <label class="flex items-center gap-2.5 text-sm font-semibold text-navy"><input type="checkbox" name="dokumen[{{ $t->value }}][pilih]" value="1" x-model="on" class="h-4 w-4 rounded text-warning"> {{ $t->label() }}</label>
                                        <input x-show="on" x-cloak name="dokumen[{{ $t->value }}][alasan]" value="{{ old('dokumen.'.$t->value.'.alasan') }}" placeholder="Alasan, mis. foto buram, nama tidak terbaca" class="input mt-2 h-10 text-sm">
                                    </div>
                                @endforeach
                                <div><label class="label text-xs">Batas waktu unggah ulang</label><input type="date" name="batas" value="{{ old('batas', now()->addDays(config('spmb.batas_perbaikan_hari'))->toDateString()) }}" min="{{ now()->addDay()->toDateString() }}" class="input h-10 text-sm"></div>
                                <textarea name="catatan" rows="2" class="input text-sm" placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                                <button class="btn-warning h-11 w-full">Kirim Permintaan Perbaikan</button>
                            </form>
                        </details>
                    @endif

                    @if ($st === S::Verified)
                        <form method="POST" action="{{ route('admin.pendaftar.terima', $r) }}" class="space-y-2" onsubmit="return confirm('Nyatakan pendaftar DITERIMA?')">
                            @csrf
                            <input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="input h-10 text-sm" aria-label="Tanggal pengumuman">
                            <textarea name="catatan" rows="2" class="input text-sm" placeholder="Catatan (opsional)"></textarea>
                            <button class="btn h-11 w-full bg-success text-white hover:bg-success-dark"><x-icon name="badge-check" class="h-4 w-4" /> Terima</button>
                        </form>
                    @endif

                    @if (in_array($st, [S::Verified, S::NeedsRevision], true))
                        <details class="rounded-2xl border border-danger-100 bg-danger-50 p-4" @error('alasan') open @enderror>
                            <summary class="cursor-pointer text-sm font-bold text-danger-700">Tolak Pendaftaran</summary>
                            <form method="POST" action="{{ route('admin.pendaftar.tolak', $r) }}" class="mt-3 space-y-2" onsubmit="return confirm('Tolak pendaftaran ini?')">
                                @csrf
                                <textarea name="alasan" rows="3" required class="input text-sm" placeholder="Alasan penolakan (tampil di Cek Status)">{{ old('alasan') }}</textarea>
                                <button class="btn-danger h-11 w-full">Tolak</button>
                            </form>
                        </details>
                    @endif

                    @if ($st === S::Accepted)
                        <form method="POST" action="{{ route('admin.pendaftar.daftar-ulang', $r) }}" onsubmit="return confirm('Tandai sudah daftar ulang?')">@csrf<button class="btn-navy h-11 w-full"><x-icon name="clipboard-check" class="h-4 w-4" /> Tandai Sudah Daftar Ulang</button></form>
                    @endif

                    @if (in_array($st, [S::Rejected, S::ReRegistered], true))
                        <p class="text-sm text-ink-soft">Tidak ada aksi lanjutan untuk status ini.</p>
                    @endif
                    @if ($st === S::NeedsRevision)
                        <p class="text-xs text-ink-soft">Menunggu pendaftar mengunggah ulang hingga {{ tanggal($r->revision_deadline) }}. Lewat batas, sistem menolak otomatis.</p>
                    @endif
                </div>
            </x-admin.card>

            <x-admin.card title="Riwayat Status">
                <ol class="space-y-4">
                    @foreach ($r->statusLogs as $log)
                        <li class="relative border-l-2 border-line pl-4">
                            <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full bg-primary"></span>
                            <x-admin.status-badge :status="$log->to_status" />
                            <p class="mt-1 text-xs text-ink">{{ $log->note }}</p>
                            <p class="mt-0.5 text-[11px] text-ink-soft">{{ tanggal($log->created_at, 'j M Y, H.i') }} · {{ $log->user?->name ?? 'Sistem / Pendaftar' }}</p>
                        </li>
                    @endforeach
                </ol>
            </x-admin.card>
        </div>
    </div>
</x-layouts.admin>
