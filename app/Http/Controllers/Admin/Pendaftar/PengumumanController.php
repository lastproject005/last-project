<?php

namespace App\Http\Controllers\Admin\Pendaftar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Services\Admin\PengumumanService;

/** FR-A05 — pengumuman massal untuk pendaftar terverifikasi. */
class PengumumanController extends Controller
{
    public function store(PengumumanRequest $request, PengumumanService $service)
    {
        [$ok, $skip] = $service->umumkan(
            $request->validated('ids'), $request->validated('aksi'), $request->user(),
            $request->date('tanggal'), $request->validated('alasan')
        );
        $label = $request->validated('aksi') === 'terima' ? 'diterima' : 'ditolak';
        $pesan = "$ok pendaftar $label.".($skip ? " $skip dilewati karena belum berstatus Berkas Terverifikasi." : '');

        return back()->with($ok ? 'sukses' : 'gagal', $pesan);
    }
}
