<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pendaftaran\UnggahDokumenRequest;
use App\Models\Program;
use App\Models\Registration;
use App\Services\Pendaftaran\DokumenUploadService;
use App\Services\Pendaftaran\DrafService;
use Illuminate\Http\Request;

/** UC07 — Langkah 2: Upload Dokumen (FR-U01–U05). Unggah per dokumen lewat AJAX. */
class DokumenController extends Controller
{
    public function __construct(private DrafService $draf, private DokumenUploadService $upload) {}

    public function index(Request $request, Program $program)
    {
        $r = $this->draf->cari($request, $program);
        if (! $r || $r->current_step < 2) {
            return redirect()->route('pendaftaran.formulir', $program)->with('peringatan', 'Lengkapi formulir terlebih dahulu sebelum mengunggah dokumen.');
        }

        return view('pendaftaran.dokumen', [
            'program' => $program,
            'r' => $r,
            'types' => $program->documentTypes(),
        ]);
    }

    public function draf(Request $request, Program $program)
    {
        return back()->with('draf', 'Draf tersimpan. Dokumen yang sudah diunggah tetap aman dan dapat dilanjutkan dalam 30 hari.');
    }

    public function store(UnggahDokumenRequest $request, Program $program, string $jenis)
    {
        [$r, $type] = $this->resolve($request, $program, $jenis);
        $doc = $this->upload->simpan($r, $type, $request->file('file'));

        return response()->json([
            'message' => 'Berhasil diunggah',
            'document' => $doc->toUploadArray() + ['url' => route('pendaftaran.dokumen.lihat', [$program, $jenis]).'?v='.$doc->updated_at->timestamp],
            'uploaded' => $r->fresh('documents')->setRelation('program', $program)->uploadedCount(),
        ]);
    }

    public function destroy(Request $request, Program $program, string $jenis)
    {
        [$r, $type] = $this->resolve($request, $program, $jenis);
        $this->upload->hapus($r, $type);

        return response()->json([
            'message' => 'Dokumen dihapus',
            'uploaded' => $r->fresh('documents')->setRelation('program', $program)->uploadedCount(),
        ]);
    }

    /** Pratinjau dokumen milik pendaftar sendiri (dicocokkan dengan cookie draf). */
    public function lihat(Request $request, Program $program, string $jenis)
    {
        [$r, $type] = $this->resolve($request, $program, $jenis);
        $doc = $r->documents()->where('type', $type->value)->firstOrFail();
        return \App\Support\BerkasPribadi::tampilkan($doc);
    }

    /** @return array{0: Registration, 1: DocumentType} */
    private function resolve(Request $request, Program $program, string $jenis): array
    {
        $r = $this->draf->cari($request, $program);
        abort_if(! $r, 404, 'Draf pendaftaran tidak ditemukan. Silakan isi formulir kembali.');
        $type = DocumentType::from($jenis);
        abort_unless(in_array($type, $program->documentTypes(), true), 404, 'Dokumen ini tidak diperlukan untuk paket ini.');

        return [$r, $type];
    }
}
