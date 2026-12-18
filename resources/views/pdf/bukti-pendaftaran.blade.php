@extends('pdf._layout', ['judul' => 'Bukti Pendaftaran'])
@section('isi')
    <h1>BUKTI PENDAFTARAN SPMB</h1>
    <p class="center muted">Tahun Pelajaran {{ $r->wave?->academicYear?->name ?? '—' }} · {{ $r->wave?->name }}</p>
    <div class="box center">
        <div class="muted">Nomor Bukti Pendaftaran</div>
        <div class="nomor">{{ $r->registration_number }}</div>
    </div>
    <div class="box">
        <table class="data">
            <tr><td class="l">Nama Lengkap</td><td class="v">{{ $r->full_name }}</td></tr>
            <tr><td class="l">NIK</td><td class="v">{{ substr($r->nik, 0, 6) }}••••••{{ substr($r->nik, -4) }}</td></tr>
            <tr><td class="l">Jenis Kelamin</td><td class="v">{{ config('spmb.options.gender.'.$r->gender) }}</td></tr>
            <tr><td class="l">Tempat, Tanggal Lahir</td><td class="v">{{ $r->birth_place }}, {{ tanggal($r->birth_date) }}</td></tr>
            <tr><td class="l">Program Kesetaraan</td><td class="v">{{ $r->program->fullName() }}</td></tr>
            <tr><td class="l">Tanggal Mendaftar</td><td class="v">{{ tanggal($r->submitted_at, 'j F Y, H.i') }} WIB</td></tr>
            <tr><td class="l">Status Saat Ini</td><td class="v">{{ $r->status->label() }}</td></tr>
        </table>
    </div>
    <div class="box">
        <strong>Langkah selanjutnya</strong>
        <ol>
            <li>Simpan nomor pendaftaran ini untuk mengecek status di {{ route('pendaftaran.cek-status') }}.</li>
            <li>Panitia akan memverifikasi berkas Anda. Jika ada dokumen yang perlu diperbaiki, informasinya tampil di halaman Cek Status.</li>
            @if ($r->wave?->announcement_date)<li>Pengumuman hasil: {{ tanggal($r->wave->announcement_date) }}.</li>@endif
            <li>Bawa dokumen asli saat verifikasi / daftar ulang di PKBM MESRA.</li>
        </ol>
    </div>
@endsection
