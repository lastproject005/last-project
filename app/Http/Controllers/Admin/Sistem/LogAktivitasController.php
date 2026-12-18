<?php

namespace App\Http\Controllers\Admin\Sistem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

/** FR-A15 — log aktivitas (spatie/laravel-activitylog). */
class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $logs = Activity::with('causer')
            ->when($request->query('jenis'), fn ($q, $j) => $q->where('log_name', $j))
            ->latest()->paginate(30)->withQueryString();

        return view('admin.sistem.log', [
            'logs' => $logs,
            'jenis' => Activity::query()->distinct()->orderBy('log_name')->pluck('log_name'),
        ]);
    }
}
