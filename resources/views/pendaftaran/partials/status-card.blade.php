@use('App\Enums\RegistrationStatus', 'S')
@php
    $st = $r->status;
    $tone = [
        'blue' => ['head' => 'bg-primary-50', 'title' => 'text-primary', 'ring' => 'border-primary-200 text-primary', 'note' => 'bg-surface-soft'],
        'yellow' => ['head' => 'bg-accent-50', 'title' => 'text-[#A16207]', 'ring' => 'border-accent-100 text-[#A16207]', 'note' => 'bg-accent-50'],
        'orange' => ['head' => 'bg-warning-50', 'title' => 'text-warning-700', 'ring' => 'border-warning-100 text-warning-700', 'note' => 'bg-warning-50'],
        'green' => ['head' => 'bg-success-50', 'title' => 'text-success-dark', 'ring' => 'border-success-100 text-success-dark', 'note' => 'bg-success-50'],
        'red' => ['head' => 'bg-danger-50', 'title' => 'text-danger-700', 'ring' => 'border-danger-100 text-danger-700', 'note' => 'bg-danger-50'],
        'gray' => ['head' => 'bg-surface', 'title' => 'text-navy', 'ring' => 'border-line text-navy', 'note' => 'bg-surface'],
    ][$st->tone()];
    $wave = $r->wave;
    $nomor = $r->registration_number;
    $waPesan = "Halo Panitia SPMB, saya ingin konfirmasi pendaftaran nomor {$nomor}.";
@endphp
<article class="overflow-hidden rounded-[24px] border border-line bg-white" aria-labelledby="status-title">
    <header class="flex items-center gap-4 border-b border-line px-6 py-6 {{ $tone['head'] }}">
        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full border bg-white {{ $tone['ring'] }}"><x-icon :name="$st->icon()" class="h-6 w-6" /></span>
        <div>
            <p class="text-xs font-bold uppercase {{ $tone['title'] }}">Status Pendaftaran</p>
            <h2 id="status-title" class="mt-1 text-2xl font-bold md:text-[26px] {{ $tone['title'] }}">{{ $st->cardTitle() }} @if ($st === S::Accepted)<span aria-hidden="true">🎉</span>@endif</h2>
        </div>
    </header>
    <div class="p-6">
        <dl class="grid grid-cols-2 gap-x-6 gap-y-5">
            <div class="col-span-2 sm:col-span-1 lg:col-span-2"><dt class="text-xs text-ink-soft">Nomor Pendaftaran</dt><dd class="mt-1 font-mono text-[15px] font-bold tracking-tight text-navy" x-data="copyText(@js($nomor))">{{ $nomor }}
                <button type="button" @click="copy()" class="-my-2 inline-flex min-h-[44px] items-center gap-1 align-middle font-sans text-xs font-semibold tracking-normal text-primary hover:underline"><x-icon name="copy" class="h-3.5 w-3.5" /> <span x-text="copied ? 'Disalin!' : 'Salin'">Salin</span></button></dd></div>
            <div class="col-span-2 sm:col-span-1 lg:col-span-2"><dt class="text-xs text-ink-soft">Nama Lengkap</dt><dd class="mt-1 text-base font-bold text-navy">{{ $r->full_name }}</dd></div>
            <div><dt class="text-xs text-ink-soft">Program Kesetaraan</dt><dd class="mt-1 text-base font-bold text-navy">{{ $r->program->fullName() }}</dd></div>
            <div><dt class="text-xs text-ink-soft">Tanggal Mendaftar</dt><dd class="mt-1 text-base font-bold text-navy">{{ tanggal($r->submitted_at, 'j M Y') }}</dd></div>
        </dl>

        <div class="mt-6 rounded-2xl px-5 py-5 text-sm leading-6 text-ink-soft {{ $tone['note'] }}">
            <h3 class="text-[13px] font-bold text-navy">Keterangan Panitia SPMB</h3>
            <div class="mt-2">
                @switch($st)
                    @case(S::Submitted)
                        <p>{{ $r->admin_note ?: 'Formulir dan dokumen Anda sudah masuk ke sistem SPMB PKBM MESRA. Berkas akan masuk antrean verifikasi dalam 1×24 jam kerja.' }}</p>
                        @break
                    @case(S::Verifying)
                        <p>{{ $r->admin_note ?: 'Berkas pendaftaran Anda telah diterima di sistem kami dan sedang dalam antrean verifikasi administrasi panitia SPMB.' }}</p>
                        @break
                    @case(S::NeedsRevision)
                        <p>Panitia menemukan berkas yang perlu diperbaiki. Unggah ulang dokumen berikut paling lambat <strong class="text-navy">{{ tanggal($r->revision_deadline, 'j M Y') }}</strong>:</p>
                        <ul class="mt-3 space-y-2 text-navy">
                            @foreach ($r->revisionDocuments() as $doc)
                                <li class="flex gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-warning text-[11px] font-bold text-white">!</span> <span>{{ $doc->type->label() }} — {{ $doc->revision_note }}</span></li>
                            @endforeach
                        </ul>
                        @if ($r->admin_note)<p class="mt-3">{{ $r->admin_note }}</p>@endif
                        @if ($r->batasPerbaikanLewat())<p class="mt-3 font-semibold text-danger-700">Batas waktu unggah ulang sudah lewat. Silakan hubungi panitia.</p>@endif
                        @break
                    @case(S::Verified)
                        <p>{{ $r->admin_note ?: 'Berkas Anda sudah lengkap dan sesuai. Hasil penerimaan akan diumumkan'.($wave?->announcement_date ? ' pada '.tanggal($wave->announcement_date) : ' setelah gelombang ditutup').'. Pantau terus halaman ini.' }}</p>
                        @break
                    @case(S::Accepted)
                        <p>Anda resmi diterima sebagai peserta didik baru <strong class="text-navy">{{ $r->program->fullName() }}</strong> PKBM MESRA Tahun Pelajaran {{ $wave?->academicYear?->name }}. Langkah selanjutnya:</p>
                        <ol class="mt-3 space-y-2 text-navy">
                            <li class="flex gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-success text-[11px] font-bold text-white">1</span> <span>Daftar ulang di PKBM MESRA @if ($wave?->re_registration_deadline) paling lambat <strong>{{ tanggal($wave->re_registration_deadline, 'j M Y') }}</strong>@endif.</span></li>
                            <li class="flex gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-success text-[11px] font-bold text-white">2</span> <span>Bawa dokumen asli: {{ collect($r->program->documentTypes())->map(fn ($d) => strtolower($d->shortLabel()))->implode(', ') }}.</span></li>
                            <li class="flex gap-2.5"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-success text-[11px] font-bold text-white">3</span> <span>Gabung grup WhatsApp kelas untuk info jadwal belajar.</span></li>
                        </ol>
                        @if ($r->admin_note)<p class="mt-3">{{ $r->admin_note }}</p>@endif
                        @break
                    @case(S::Rejected)
                        <p>Mohon maaf, pendaftaran Anda pada gelombang ini belum dapat kami terima dengan alasan:</p>
                        <p class="mt-3 flex gap-2.5 text-navy"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-danger text-white"><x-icon name="x" class="h-3 w-3" stroke="3" /></span> <span>{{ $r->admin_note ?: 'Tidak memenuhi persyaratan.' }}</span></p>
                        <p class="mt-3 text-[13px]">Anda tetap dapat mendaftar kembali pada gelombang berikutnya atau berkonsultasi dengan panitia.</p>
                        @break
                    @case(S::ReRegistered)
                        <p>{{ $r->admin_note ?: 'Daftar ulang Anda sudah selesai. Selamat bergabung di PKBM MESRA! Silakan bergabung ke grup WhatsApp kelas untuk informasi jadwal belajar.' }}</p>
                        @break
                @endswitch
            </div>
        </div>

        <div class="mt-5 space-y-3">
            @switch($st)
                @case(S::NeedsRevision)
                    @if ($aksi['perbaikan'] ?? null)<a href="{{ $aksi['perbaikan'] }}" class="btn-warning h-[50px] w-full">Unggah Ulang Dokumen →</a>@endif
                    <a href="{{ wa_link("Halo Panitia SPMB, saya ingin bertanya tentang perbaikan berkas pendaftaran nomor {$nomor}.") }}" target="_blank" rel="noopener" class="btn-whatsapp-outline h-[50px] w-full"><x-icon name="message-circle" class="h-4 w-4" /> Tanya Panitia via WhatsApp</a>
                    @break
                @case(S::Accepted)
                @case(S::ReRegistered)
                    @if ($aksi['bukti'] ?? null)<a href="{{ $aksi['bukti'] }}" class="btn h-[50px] w-full bg-success text-white hover:bg-success-dark"><x-icon name="download" class="h-4 w-4" /> Unduh Bukti Penerimaan (PDF)</a>@endif
                    <a href="{{ $r->program->whatsapp_group_url ?: wa_link("Halo Panitia SPMB, saya {$r->full_name} ({$nomor}) ingin bergabung ke grup WhatsApp kelas.") }}" target="_blank" rel="noopener" class="btn-whatsapp-outline h-[50px] w-full"><x-icon name="message-circle" class="h-4 w-4" /> Gabung Grup WhatsApp Kelas</a>
                    @break
                @case(S::Rejected)
                    <a href="{{ $aksi['daftarKembali'] ?? route('public.program') }}" class="btn-primary h-[50px] w-full">Daftar di Gelombang Berikutnya</a>
                    <a href="{{ wa_link("Halo Panitia SPMB, saya ingin berkonsultasi tentang hasil pendaftaran nomor {$nomor}.") }}" target="_blank" rel="noopener" class="btn-whatsapp-outline h-[50px] w-full"><x-icon name="message-circle" class="h-4 w-4" /> Hubungi Panitia via WhatsApp</a>
                    @break
                @default
                    <a href="{{ wa_link($waPesan) }}" target="_blank" rel="noopener" class="btn-whatsapp h-[50px] w-full"><x-icon name="message-circle" class="h-4 w-4" /> Konfirmasi via WhatsApp Panitia</a>
            @endswitch
        </div>
    </div>
</article>
