<?php

namespace App\Http\Requests\Pendaftaran;

use Illuminate\Foundation\Http\FormRequest;

/** FR-K05: ringkasan pernyataan + checkbox "Saya sudah memeriksa..." wajib. */
class KirimPendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'signed_place' => ['required', 'string', 'max:100'],
            'signed_date' => ['required', 'date'],
            'signer_name' => ['required', 'string', 'max:150'],
            'confirm' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return ['confirm.accepted' => 'Centang pernyataan bahwa data sudah diperiksa.'];
    }

    public function attributes(): array
    {
        return ['signed_place' => 'tempat', 'signed_date' => 'tanggal', 'signer_name' => 'nama orang tua/wali'];
    }
}
