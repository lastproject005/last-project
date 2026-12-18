<?php

namespace App\Http\Requests\Pendaftaran;

use App\Services\Pendaftaran\NomorPendaftaranService;
use Illuminate\Foundation\Http\FormRequest;

/** FR-S01: nomor MESRA-YYYY-XXXX-XXXX atau NIK 16 digit; tidak peka huruf besar-kecil, spasi dibuang. */
class CekStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $q = $this->query('q');
        $this->merge(['q' => is_string($q) ? mb_strtoupper(preg_replace('/\s+/', '', $q)) : '']);
    }

    public function rules(): array
    {
        return ['q' => ['nullable', 'string', 'max:30', function ($attr, $nilai, $gagal) {
            if (! preg_match(NomorPendaftaranService::POLA, $nilai) && ! preg_match('/^\d{16}$/', $nilai)) {
                $gagal('Format tidak valid. Gunakan nomor pendaftaran (contoh: '.NomorPendaftaranService::CONTOH.') atau NIK 16 digit.');
            }
        }]];
    }

    /** Redirect validasi tetap ke halaman cek status tanpa query. */
    protected function getRedirectUrl(): string
    {
        return route('pendaftaran.cek-status');
    }
}
