<?php

namespace App\Services\Pendaftaran;

use App\Enums\DocumentType;
use App\Models\Registration;
use App\Models\RegistrationDocument;
use App\Services\Shared\GambarService;
use App\Support\Kripto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Dokumen pendaftar disimpan di disk privat "local" dengan nama UUID (PRD 15). */
class DokumenUploadService
{
    public function __construct(private GambarService $gambar) {}

    public function simpan(Registration $r, DocumentType $jenis, UploadedFile $file): RegistrationDocument
    {
        $lama = $r->documents()->where('type', $jenis->value)->first();

        $path = $this->gambar->simpan($file, 'pendaftaran/'.$r->uuid, 'local');
        // Isi berkas dienkripsi (AES-256 + HMAC): bila server atau cadangan bocor, dokumen tidak bisa dibuka.
        $isi = Storage::disk('local')->get($path);
        $size = (int) ceil(strlen($isi) / 1024);
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($isi) ?: $file->getMimeType();
        Storage::disk('local')->put($path, Kripto::kunciBerkas($isi));

        if ($lama) {
            // Setelah commit: bila transaksi batal, berkas lama masih ada.
            DB::afterCommit(fn () => Storage::disk('local')->delete($lama->path));
        }

        $doc = $r->documents()->updateOrCreate(['type' => $jenis->value], [
            'disk' => 'local',
            'path' => $path,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
            'mime' => $mime,
            'size_kb' => $size,
            'review_status' => 'pending',
            'revision_note' => $lama?->review_status === 'revision' ? $lama->revision_note : null,
            'uploaded_at' => now(),
        ]);
        $r->touch();

        return $doc;
    }

    public function hapus(Registration $r, DocumentType $jenis): void
    {
        $doc = $r->documents()->where('type', $jenis->value)->first();
        if ($doc) {
            Storage::disk('local')->delete($doc->path);
            $doc->delete();
        }
    }
}
