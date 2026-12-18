<?php

namespace App\Http\Requests\Pendaftaran;

/** Formulir Paket A — 6 bagian, 21 nomor isian (PRD 8.2). */
class FormulirPaketARequest extends FormulirPendaftaranRequest
{
    protected function formKey(): string
    {
        return 'a';
    }
}
