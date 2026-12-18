<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $lines = fn ($k) => collect(preg_split('/\r?\n/', (string) $this->input($k)))->map(fn ($l) => trim($l))->filter()->values()->all();
        $this->merge(['facilities' => $lines('facilities_text'), 'requirements' => $lines('requirements_text')]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'level_label' => ['required', 'string', 'max:50'],
            'short_description' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'study_duration' => ['required', 'string', 'max:150'],
            'method' => ['required', 'string', 'max:150'],
            'facilities' => ['array', 'max:10'], 'facilities.*' => ['string', 'max:150'],
            'requirements' => ['array', 'max:20'], 'requirements.*' => ['string', 'max:255'],
            'required_documents' => ['required', 'array', 'min:1'], 'required_documents.*' => ['in:akta,kk,foto,ijazah'],
            'photo_background' => ['required', 'in:merah,biru'],
            'image' => ['nullable', 'image', 'max:20480'],
            'whatsapp_group_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama paket', 'level_label' => 'label jenjang', 'description' => 'deskripsi', 'study_duration' => 'lama belajar', 'method' => 'metode', 'required_documents' => 'dokumen wajib', 'image' => 'foto kartu'];
    }
}
