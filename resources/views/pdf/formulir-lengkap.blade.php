@extends('pdf._layout', ['judul' => 'Formulir Pendaftaran'])
@section('isi')
    @php $data = $r->formData(); @endphp
    <h1>FORMULIR PENDAFTARAN {{ strtoupper($r->program->fullName()) }}</h1>
    <p class="center muted">Nomor {{ $r->registration_number ?? '(draf)' }} · Tahun Pelajaran {{ $r->wave?->academicYear?->name ?? '—' }} · Status: {{ $r->status->label() }}</p>
    @foreach ($r->program->formSections() as $section)
        <div class="sec">{{ strtoupper($section['key']) }}. {{ strtoupper($section['title']) }}</div>
        <table class="data">
            @foreach (\App\Support\FormSchema::summary($section, $data) as $row)
                @isset($row['heading'])
                    <tr><td colspan="2" class="sub-h">{{ $row['heading'] }}</td></tr>
                @else
                    <tr><td class="l">{{ $row['label'] }}</td><td class="v">{{ $row['value'] }}</td></tr>
                @endisset
            @endforeach
        </table>
    @endforeach
    <div class="sec">DOKUMEN PERSYARATAN</div>
    <table class="data">
        @foreach ($r->program->documentTypes() as $t)
            @php $d = $r->document($t->value); @endphp
            <tr><td class="l">{{ $t->label() }}</td><td class="v">{{ $d ? 'Terunggah ('.$d->sizeLabel().')' : 'Belum ada' }}</td></tr>
        @endforeach
    </table>
    <table width="100%" class="ttd" style="margin-top:24px"><tr>
        <td width="55%" class="muted">Pernyataan disetujui secara elektronik pada {{ tanggal($r->statement_agreed_at, 'j F Y, H.i') }} WIB.</td>
        <td class="center">{{ $r->signed_place }}, {{ tanggal($r->signed_date) }}<br>{{ $r->program->code === 'A' ? 'Orangtua / Wali' : 'Orangtua / Siswa' }}<br><br><br><strong>{{ $r->signer_name }}</strong></td>
    </tr></table>
@endsection
