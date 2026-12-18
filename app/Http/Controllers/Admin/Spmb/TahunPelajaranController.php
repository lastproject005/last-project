<?php

namespace App\Http\Controllers\Admin\Spmb;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TahunPelajaranRequest;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;

/** FR-A06 — CRUD tahun pelajaran (gelombang dikelola di GelombangController). */
class TahunPelajaranController extends Controller
{
    public function index()
    {
        return view('admin.spmb.tahun.index', [
            'years' => AcademicYear::with(['waves' => fn ($q) => $q->withCount(['registrations' => fn ($r) => $r->submitted()])])->latest('start_date')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.spmb.tahun.form', ['year' => new AcademicYear(['is_active' => true])]);
    }

    public function store(TahunPelajaranRequest $request)
    {
        $this->simpan(new AcademicYear, $request);

        return redirect()->route('admin.spmb.tahun-pelajaran.index')->with('sukses', 'Tahun pelajaran ditambahkan.');
    }

    public function edit(AcademicYear $academicYear)
    {
        return view('admin.spmb.tahun.form', ['year' => $academicYear]);
    }

    public function update(TahunPelajaranRequest $request, AcademicYear $academicYear)
    {
        $this->simpan($academicYear, $request);

        return redirect()->route('admin.spmb.tahun-pelajaran.index')->with('sukses', 'Tahun pelajaran diperbarui.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        if ($academicYear->waves()->whereHas('registrations')->exists()) {
            return back()->with('gagal', 'Tahun pelajaran tidak bisa dihapus karena sudah memiliki pendaftar.');
        }
        $academicYear->waves()->delete();
        $academicYear->delete();

        return back()->with('sukses', 'Tahun pelajaran dihapus.');
    }

    private function simpan(AcademicYear $year, TahunPelajaranRequest $request): void
    {
        DB::transaction(function () use ($year, $request) {
            $year->fill($request->safe()->only(['name', 'start_date']));
            $year->is_active = $request->boolean('is_active');
            $year->save();
            if ($year->is_active) {
                AcademicYear::where('id', '!=', $year->id)->update(['is_active' => false]);
            }
        });
    }
}
