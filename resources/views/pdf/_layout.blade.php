<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }} — {{ $r->registration_number }}</title>
    <style>
        @page { margin: 28px 36px; }
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #1f2937; }
        .kop { border-bottom: 3px solid #1D4ED8; padding-bottom: 10px; margin-bottom: 16px; }
        .kop td { vertical-align: middle; }
        .kop .nama { font-size: 18px; font-weight: bold; color: #0B1B3A; }
        .kop .sub { font-size: 10px; color: #5B6478; }
        h1 { font-size: 16px; color: #0B1B3A; text-align: center; margin: 6px 0 2px; }
        .center { text-align: center; }
        .muted { color: #6B7280; }
        .box { border: 1px solid #E5EAF5; border-radius: 8px; padding: 12px 14px; margin-top: 12px; }
        .nomor { font-family: DejaVu Sans Mono, monospace; font-size: 22px; font-weight: bold; color: #D97706; letter-spacing: 1px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #EEF1F6; vertical-align: top; }
        table.data td.l { width: 40%; color: #5B6478; }
        table.data td.v { font-weight: bold; color: #0B1B3A; }
        .sec { background: #0B1B3A; color: #fff; font-weight: bold; padding: 6px 10px; margin-top: 14px; font-size: 11px; }
        .sub-h { color: #1D4ED8; font-weight: bold; padding-top: 6px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-weight: bold; font-size: 10px; }
        .ok { background: #DCFCE7; color: #1F8A4C; }
        .ttd td { vertical-align: top; }
        .footer { position: fixed; bottom: -10px; left: 0; right: 0; font-size: 9px; color: #9AA3B5; text-align: center; }
        ol { margin: 6px 0 0 16px; padding: 0; } li { margin-bottom: 4px; }
    </style>
</head>
<body>
    <table class="kop" width="100%"><tr>
        <td width="62">@if (is_file($logo))<img src="{{ $logo }}" width="54" height="54">@endif</td>
        <td>
            <div class="nama">{{ setting('site_name', 'PKBM MESRA') }}</div>
            <div class="sub">Pusat Kegiatan Belajar Masyarakat — Program Pendidikan Kesetaraan Paket A, B, dan C</div>
            <div class="sub">{{ setting('alamat', 'Jalan Perjuangan Gg. Mufakat No. 31, Kec. Sunggal, Kab. Deli Serdang, Prov. Sumatera Utara') }} · Telp/WA {{ setting('telepon', '0812-6007-4354') }} · {{ setting('email', 'pkbmmesra@gmail.com') }}</div>
        </td>
    </tr></table>
    @yield('isi')
    <div class="footer">Dokumen ini dibuat otomatis oleh sistem SPMB {{ setting('site_name', 'PKBM MESRA') }} pada {{ tanggal(now(), 'j F Y, H.i') }} WIB.</div>
</body>
</html>
