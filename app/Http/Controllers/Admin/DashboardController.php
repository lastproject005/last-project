<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Registration;
use App\Models\RegistrationWave;
use Illuminate\Support\Carbon;

/** FR-A01 — ringkasan pendaftar per status, per paket, grafik harian, terbaru, gelombang aktif. */
class DashboardController extends Controller
{
    public function index()
    {
        $perStatus = Registration::submitted()->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $perPaket = Program::orderBy('sort_order')->withCount(['registrations' => fn ($q) => $q->submitted()])->get();

        $mulai = now()->subDays(29)->startOfDay();
        $harian = Registration::submitted()->where('submitted_at', '>=', $mulai)
            ->selectRaw('DATE(submitted_at) as d, count(*) as n')->groupBy('d')->pluck('n', 'd');
        $grafik = collect(range(0, 29))->map(function ($i) use ($mulai, $harian) {
            $d = $mulai->copy()->addDays($i);

            return ['tanggal' => $d, 'n' => (int) ($harian[$d->toDateString()] ?? 0)];
        });

        return view('admin.dashboard', [
            'perStatus' => $perStatus,
            'total' => $perStatus->sum(),
            'perPaket' => $perPaket,
            'grafik' => $grafik,
            'terbaru' => Registration::submitted()->with('program')->latest('submitted_at')->take(10)->get(),
            'gelombang' => RegistrationWave::with('academicYear')->where('is_active', true)->orderBy('opens_at')->get(),
            'perluTindakan' => ($perStatus[RegistrationStatus::Submitted->value] ?? 0) + ($perStatus[RegistrationStatus::Verifying->value] ?? 0),
            'drafAktif' => Registration::where('status', 'draft')->where('updated_at', '>=', Carbon::now()->subDays(30))->count(),
        ]);
    }
}
