<?php

namespace App\Services\Admin;

use App\Exports\PendaftarExport;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/** Ekspor data pendaftar ke Excel sesuai filter; setiap ekspor dicatat di log (PRD 15 privasi). */
class EksporPendaftarService
{
    public function unduh(Request $request, User $user)
    {
        $query = PendaftarFilter::query($request);

        activity('ekspor')->causedBy($user)
            ->withProperties(['filter' => $request->only(['paket', 'gelombang', 'status', 'dari', 'sampai', 'q']), 'jumlah' => (clone $query)->count()])
            ->log('Ekspor data pendaftar ke Excel');

        return Excel::download(new PendaftarExport($query), 'pendaftar-spmb-'.now()->format('Ymd-His').'.xlsx');
    }
}
