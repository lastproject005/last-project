<?php

namespace App\Support;

use App\Models\RegistrationDocument;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/** Menampilkan dokumen pendaftar: berkas didekripsi di memori, tidak pernah ditulis polos ke disk. */
class BerkasPribadi
{
    public static function tampilkan(RegistrationDocument $doc): Response
    {
        $disk = Storage::disk($doc->disk);
        abort_unless($disk->exists($doc->path), 404);
        $isi = Kripto::bukaBerkas($disk->get($doc->path));
        $nama = str_replace(['"', "\r", "\n"], '', $doc->original_name ?: basename($doc->path));

        return response($isi, 200, [
            'Content-Type' => $doc->mime ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$nama.'"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
