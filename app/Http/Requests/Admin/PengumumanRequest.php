<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['uuid'],
            'aksi' => ['required', 'in:terima,tolak'],
            'tanggal' => ['nullable', 'date'],
            'alasan' => ['nullable', 'required_if:aksi,tolak', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return ['ids.required' => 'Pilih minimal satu pendaftar.', 'alasan.required_if' => 'Alasan wajib diisi untuk penolakan.'];
    }
}
