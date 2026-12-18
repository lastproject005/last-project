<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Enums\RegistrationStatus as S;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Services\Pendaftaran\DrafService;
use Illuminate\Http\Request;

/**
 * Daftar di Gelombang Berikutnya (PRD 14): pendaftar yang ditolak membuka formulir baru
 * yang terisi dari data lama. Nomor/NIK bisa diketahui orang lain, jadi tanggal lahir
 * dicocokkan dulu sebelum data pribadi lama ditampilkan.
 */
class DaftarKembaliController extends Controller
{
    public function show(string $nomor)
    {
        $r = $this->cari($nomor);

        return view('pendaftaran.daftar-kembali', [
            'r' => $r,
            'wave' => RegistrationWave::current(),
            'next' => RegistrationWave::next(),
        ]);
    }

    public function store(Request $request, string $nomor, DrafService $draf)
    {
        $r = $this->cari($nomor);
        $request->validate(['birth_date' => ['required', 'date_format:Y-m-d']], [], ['birth_date' => 'tanggal lahir']);

        if ($r->birth_date?->toDateString() !== $request->input('birth_date')) {
            return back()->withErrors(['birth_date' => 'Tanggal lahir tidak cocok dengan data pendaftaran sebelumnya.']);
        }
        // Draf yang sedang diisi di perangkat ini tidak ditimpa.
        if ($draf->cari($request, $r->program)) {
            return redirect()->route('pendaftaran.formulir', $r->program)
                ->with('peringatan', 'Anda masih memiliki draf '.$r->program->name.' di perangkat ini. Lanjutkan pengisian draf tersebut.');
        }
        $draf->salinDari($request, $r);

        return redirect()->route('pendaftaran.formulir', $r->program)
            ->with('draf', 'Formulir sudah terisi dari data pendaftaran sebelumnya. Periksa kembali, lalu lengkapi pernyataan dan dokumen.');
    }

    private function cari(string $nomor): Registration
    {
        return Registration::where('registration_number', $nomor)->where('status', S::Rejected->value)
            ->with(['program', 'school', 'parents'])->firstOrFail();
    }
}
