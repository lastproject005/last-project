<?php

namespace App\Http\Controllers\Admin\Spmb;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GelombangRequest;
use App\Models\AcademicYear;
use App\Models\RegistrationWave;
use Illuminate\Http\Request;

/** FR-A06 — CRUD gelombang SPMB. */
class GelombangController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.spmb.tahun-pelajaran.index');
    }

    public function create(Request $request)
    {
        return view('admin.spmb.gelombang.form', [
            'wave' => new RegistrationWave(['academic_year_id' => $request->integer('tahun') ?: AcademicYear::active()?->id, 'is_active' => true]),
            'years' => AcademicYear::latest('start_date')->get(),
        ]);
    }

    public function store(GelombangRequest $request)
    {
        RegistrationWave::create($request->validated() + ['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.spmb.tahun-pelajaran.index')->with('sukses', 'Gelombang ditambahkan.');
    }

    public function edit(RegistrationWave $wave)
    {
        return view('admin.spmb.gelombang.form', ['wave' => $wave, 'years' => AcademicYear::latest('start_date')->get()]);
    }

    public function update(GelombangRequest $request, RegistrationWave $wave)
    {
        $wave->update($request->validated() + ['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.spmb.tahun-pelajaran.index')->with('sukses', 'Gelombang diperbarui.');
    }

    public function destroy(RegistrationWave $wave)
    {
        if ($wave->registrations()->exists()) {
            return back()->with('gagal', 'Gelombang tidak bisa dihapus karena sudah memiliki pendaftar. Nonaktifkan saja.');
        }
        $wave->delete();

        return back()->with('sukses', 'Gelombang dihapus.');
    }
}
