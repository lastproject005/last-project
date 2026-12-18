@extends('pdf._layout', ['judul' => 'Bukti Penerimaan'])
@section('isi')
    <h1>BUKTI PENERIMAAN PESERTA DIDIK BARU</h1>
    <p class="center muted">Tahun Pelajaran {{ $r->wave?->academicYear?->name ?? '—' }}</p>
    <p style="margin-top:16px">Panitia Sistem Penerimaan Murid Baru (SPMB) {{ setting('site_name', 'PKBM MESRA') }} menerangkan bahwa:</p>
    <div class="box">
        <table class="data">
            <tr><td class="l">Nomor Pendaftaran</td><td class="v">{{ $r->registration_number }}</td></tr>
            <tr><td class="l">Nama Lengkap</td><td class="v">{{ $r->full_name }}</td></tr>
            <tr><td class="l">Tempat, Tanggal Lahir</td><td class="v">{{ $r->birth_place }}, {{ tanggal($r->birth_date) }}</td></tr>
            <tr><td class="l">Program Kesetaraan</td><td class="v">{{ $r->program->fullName() }}</td></tr>
            <tr><td class="l">Tanggal Pengumuman</td><td class="v">{{ tanggal($r->announced_at) }}</td></tr>
        </table>
    </div>
    <p class="center" style="margin-top:14px"><span class="badge ok" style="font-size:13px;padding:6px 18px">DINYATAKAN DITERIMA</span></p>
    <div class="box">
        <strong>Ketentuan daftar ulang</strong>
        <ol>
            <li>Daftar ulang di PKBM MESRA @if ($r->wave?->re_registration_deadline) paling lambat <strong>{{ tanggal($r->wave->re_registration_deadline) }}</strong>@endif.</li>
            <li>Membawa dokumen asli: {{ collect($r->program->documentTypes())->map(fn ($d) => strtolower($d->shortLabel()))->implode(', ') }}, serta bukti penerimaan ini.</li>
            <li>Kegiatan belajar dimulai {{ $r->wave?->classes_start_date ? tanggal($r->wave->classes_start_date, 'F Y') : 'sesuai jadwal dari panitia' }}.</li>
        </ol>
    </div>
    <table width="100%" class="ttd" style="margin-top:30px"><tr>
        <td width="60%"></td>
        <td class="center">{{ config('spmb.tempat_default') }}, {{ tanggal($r->announced_at) }}<br>Panitia SPMB {{ setting('site_name', 'PKBM MESRA') }}<br><br><br><br><strong>{{ setting('ketua_panitia', '( ............................ )') }}</strong></td>
    </tr></table>
@endsection
