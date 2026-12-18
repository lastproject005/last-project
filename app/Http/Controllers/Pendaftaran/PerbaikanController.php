<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Enums\DocumentType;
use App\Enums\RegistrationStatus as S;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pendaftaran\PerbaikanRequest;
use App\Models\Registration;
use App\Services\Pendaftaran\DokumenUploadService;
use App\Services\Shared\StatusPendaftaranService;
use Illuminate\Support\Facades\DB;

/** UC11 — Unggah ulang dokumen perbaikan (URL bertanda tangan dari Cek Status). */
class PerbaikanController extends Controller
{
    public function edit(string $nomor)
    {
        $r = $this->cari($nomor);
        if ($r->status !== S::NeedsRevision) {
            return redirect()->route('pendaftaran.cek-status', ['q' => $nomor]);
        }
        if ($r->batasPerbaikanLewat()) {
            return $this->terlambat($nomor);
        }

        return view('pendaftaran.perbaikan', ['r' => $r, 'docs' => $r->revisionDocuments()]);
    }

    public function update(PerbaikanRequest $request, string $nomor, DokumenUploadService $upload, StatusPendaftaranService $status)
    {
        $r = $this->cari($nomor);
        abort_unless($r->status === S::NeedsRevision, 403, 'Pendaftaran ini tidak sedang menunggu perbaikan.');
        if ($r->batasPerbaikanLewat()) {
            return $this->terlambat($nomor);
        }

        $perlu = $r->revisionDocuments()->map(fn ($d) => $d->type->value)->values()->all();
        $files = $request->file('dokumen', []);
        $kurang = array_diff($perlu, array_keys($files));
        if ($kurang) {
            return back()->withErrors(collect($kurang)->mapWithKeys(fn ($k) => ["dokumen.$k" => 'Dokumen ini wajib diunggah ulang.'])->all());
        }

        DB::transaction(function () use ($r, $files, $perlu, $upload, $status) {
            foreach ($perlu as $jenis) {
                $upload->simpan($r, DocumentType::from($jenis), $files[$jenis]);
            }
            $status->unggahUlangSelesai($r->fresh());
        });

        return redirect()->route('pendaftaran.cek-status', ['q' => $nomor])
            ->with('sukses', 'Dokumen perbaikan berhasil dikirim. Panitia akan memeriksanya kembali.');
    }

    private function terlambat(string $nomor)
    {
        return redirect()->route('pendaftaran.cek-status', ['q' => $nomor])
            ->with('gagal', 'Batas waktu unggah ulang dokumen sudah lewat. Silakan hubungi panitia SPMB.');
    }

    private function cari(string $nomor): Registration
    {
        return Registration::submitted()->where('registration_number', $nomor)->with(['program', 'documents'])->firstOrFail();
    }
}
