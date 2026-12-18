<?php

namespace App\Http\Requests\Pendaftaran;

use Illuminate\Foundation\Http\FormRequest;

/** FR-U02: JPG, PNG atau PDF. Foto maks. 20 MB (dikompres otomatis), PDF maks. 4 MB. */
class UnggahDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:20480', function (string $attribute, $file, \Closure $fail) {
                // Foto boleh besar karena dikecilkan otomatis; PDF tidak bisa dikecilkan, jadi dibatasi 4 MB.
                if ($file instanceof \Illuminate\Http\UploadedFile && $file->getClientOriginalExtension() !== '' && strtolower($file->getClientOriginalExtension()) === 'pdf' && $file->getSize() > 4 * 1024 * 1024) {
                    $fail('Ukuran PDF maksimal 4 MB. Foto (JPG/PNG) boleh lebih besar karena dikecilkan otomatis.');
                }
            }]];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Pilih file terlebih dahulu.',
            'file.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
            'file.uploaded' => 'File gagal diunggah. Pastikan ukurannya tidak lebih dari 20 MB.',
        ];
    }
}
