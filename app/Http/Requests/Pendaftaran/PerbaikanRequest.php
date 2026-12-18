<?php

namespace App\Http\Requests\Pendaftaran;

use Illuminate\Foundation\Http\FormRequest;

/** UC11: unggah ulang dokumen yang ditandai perlu perbaikan. */
class PerbaikanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dokumen' => ['required', 'array', 'min:1'],
            'dokumen.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:20480', function (string $attribute, $file, \Closure $fail) {
                // Foto boleh besar karena dikecilkan otomatis; PDF tidak bisa dikecilkan, jadi dibatasi 4 MB.
                if ($file instanceof \Illuminate\Http\UploadedFile && $file->getClientOriginalExtension() !== '' && strtolower($file->getClientOriginalExtension()) === 'pdf' && $file->getSize() > 4 * 1024 * 1024) {
                    $fail('Ukuran PDF maksimal 4 MB. Foto (JPG/PNG) boleh lebih besar karena dikecilkan otomatis.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'dokumen.required' => 'Unggah dokumen perbaikan terlebih dahulu.',
            'dokumen.*.mimes' => 'Format file harus JPG, PNG, atau PDF.',
            'dokumen.*.max' => 'Ukuran file maksimal 20 MB.',
        ];
    }
}
