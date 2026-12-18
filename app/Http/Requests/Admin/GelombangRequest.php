<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GelombangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:50'],
            'opens_at' => ['required', 'date'],
            'closes_at' => ['required', 'date', 'after_or_equal:opens_at'],
            'announcement_date' => ['nullable', 'date', 'after_or_equal:closes_at'],
            're_registration_deadline' => ['nullable', 'date', 'after_or_equal:announcement_date'],
            'classes_start_date' => ['nullable', 'date'],
            'quota' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'academic_year_id' => 'tahun pelajaran', 'name' => 'nama gelombang', 'opens_at' => 'tanggal buka', 'closes_at' => 'tanggal tutup',
            'announcement_date' => 'tanggal pengumuman', 're_registration_deadline' => 'batas daftar ulang', 'classes_start_date' => 'mulai belajar', 'quota' => 'kuota',
        ];
    }
}
