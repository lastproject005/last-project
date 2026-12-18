<?php

namespace App\Http\Controllers\Admin\Pendaftar;

use App\Http\Controllers\Controller;
use App\Services\Admin\EksporPendaftarService;
use Illuminate\Http\Request;

/** FR-A02 — ekspor Excel sesuai filter aktif. */
class EksporController extends Controller
{
    public function __invoke(Request $request, EksporPendaftarService $service)
    {
        return $service->unduh($request, $request->user());
    }
}
