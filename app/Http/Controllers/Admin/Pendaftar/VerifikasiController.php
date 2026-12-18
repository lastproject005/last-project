<?php

namespace App\Http\Controllers\Admin\Pendaftar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PerbaikanBerkasRequest;
use App\Http\Requests\Admin\TolakRequest;
use App\Models\Registration;
use App\Services\Shared\StatusPendaftaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** FR-A04 — aksi verifikasi. Semua perubahan status lewat StatusPendaftaranService. */
class VerifikasiController extends Controller
{
    public function __construct(private StatusPendaftaranService $status) {}

    public function mulai(Request $request, Registration $registration)
    {
        $this->status->mulaiVerifikasi($registration, $request->user());

        return back()->with('sukses', 'Verifikasi dimulai. Status: Menunggu Verifikasi.');
    }

    public function perbaikan(PerbaikanBerkasRequest $request, Registration $registration)
    {
        $registration->load('documents');
        $this->status->tandaiPerbaikan($registration, $request->dokumen(), Carbon::parse($request->validated('batas')), $request->validated('catatan'), $request->user());

        return back()->with('sukses', 'Pendaftar ditandai perlu perbaikan berkas.');
    }

    public function verifikasi(Request $request, Registration $registration)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);
        $this->status->verifikasi($registration, $request->user(), $request->input('catatan'));

        return back()->with('sukses', 'Berkas dinyatakan terverifikasi.');
    }

    public function terima(Request $request, Registration $registration)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:500'], 'tanggal' => ['nullable', 'date']]);
        $this->status->terima($registration, $request->user(), $request->input('catatan'), $request->date('tanggal'));

        return back()->with('sukses', 'Pendaftar dinyatakan diterima.');
    }

    public function tolak(TolakRequest $request, Registration $registration)
    {
        $this->status->tolak($registration, $request->user(), $request->validated('alasan'), $request->date('tanggal'));

        return back()->with('sukses', 'Pendaftar dinyatakan belum dapat diterima.');
    }

    public function daftarUlang(Request $request, Registration $registration)
    {
        $this->status->daftarUlang($registration, $request->user());

        return back()->with('sukses', 'Pendaftar ditandai sudah daftar ulang.');
    }
}
