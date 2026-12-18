<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** FR-A04: pilih dokumen bermasalah + alasan per dokumen + batas waktu. */
class PerbaikanBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $dok = collect($this->input('dokumen', []))->filter(fn ($d) => ! empty($d['pilih']))->all();
        $this->merge(['dokumen' => $dok]);
    }

    public function rules(): array
    {
        return [
            'dokumen' => ['required', 'array', 'min:1'],
            'dokumen.*.alasan' => ['required', 'string', 'max:255'],
            'batas' => ['required', 'date', 'after:today'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'dokumen.required' => 'Pilih minimal satu dokumen yang perlu diperbaiki.',
            'dokumen.*.alasan.required' => 'Tulis alasan untuk setiap dokumen yang dipilih.',
            'batas.after' => 'Batas waktu harus setelah hari ini.',
        ];
    }

    /** @return array<string,string> [jenis => alasan] */
    public function dokumen(): array
    {
        return collect($this->validated('dokumen'))->map(fn ($d) => $d['alasan'])->all();
    }
}
