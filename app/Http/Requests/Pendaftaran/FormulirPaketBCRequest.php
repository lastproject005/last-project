<?php

namespace App\Http\Requests\Pendaftaran;

/** Formulir Paket B & C — 10 bagian, 54 nomor isian (PRD 8.3). */
class FormulirPaketBCRequest extends FormulirPendaftaranRequest
{
    protected function formKey(): string
    {
        return 'bc';
    }
}
