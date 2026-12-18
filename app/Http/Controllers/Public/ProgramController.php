<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Program;
use App\Models\RegistrationWave;

/** UC02 — Program Paket + kuis rekomendasi. */
class ProgramController extends Controller
{
    public function index()
    {
        return view('public.program', [
            'programs' => Program::where('is_active', true)->orderBy('sort_order')->get(),
            'tahun' => AcademicYear::active(),
            'waveOpen' => RegistrationWave::current(),
        ]);
    }
}
