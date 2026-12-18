<?php

namespace App\Exports;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Semua sel ditulis sebagai teks: NIK/nomor HP tidak berubah menjadi angka ilmiah dan
 * isian pendaftar yang diawali "=" tidak dijalankan Excel sebagai rumus.
 */
class PendaftarExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private Builder $query) {}

    public function query()
    {
        return $this->query->with(['program', 'wave', 'parents']);
    }

    public function headings(): array
    {
        return ['Nomor Pendaftaran', 'Nama Lengkap', 'NIK', 'Nomor KK', 'Program', 'Gelombang', 'Status', 'Jenis Kelamin',
            'Tempat Lahir', 'Tanggal Lahir', 'Usia', 'Agama', 'Alamat', 'Nomor HP', 'Nama Ayah', 'Nama Ibu', 'Tanggal Daftar'];
    }

    /** @param  Registration  $r */
    public function map($r): array
    {
        return [
            $r->registration_number, $r->full_name, $r->nik, $r->kk_number,
            $r->program?->fullName(), $r->wave?->name, $r->status->label(), $r->gender === 'P' ? 'Perempuan' : 'Laki-Laki',
            $r->birth_place, $r->birth_date?->format('d/m/Y'), $r->age_at_registration, $r->religion, $r->address, $r->phone,
            $r->parent('ayah')?->name, $r->parent('ibu')?->name, $r->submitted_at?->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
