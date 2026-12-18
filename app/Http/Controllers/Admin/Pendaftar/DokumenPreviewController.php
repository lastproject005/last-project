<?php

namespace App\Http\Controllers\Admin\Pendaftar;

use App\Http\Controllers\Controller;
use App\Models\RegistrationDocument;

/** Pratinjau dokumen privat pendaftar untuk admin (FR-A03). */
class DokumenPreviewController extends Controller
{
    public function __invoke(RegistrationDocument $document)
    {
        return \App\Support\BerkasPribadi::tampilkan($document);
    }
}
