<?php

namespace App\Http\Controllers\Admin\Spmb;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramRequest;
use App\Models\Program;
use App\Services\Shared\GambarService;

/** FR-A07 — ubah isi Program Paket. */
class ProgramController extends Controller
{
    public function index()
    {
        return view('admin.spmb.program.index', ['programs' => Program::orderBy('sort_order')->withCount(['registrations' => fn ($q) => $q->submitted()])->get()]);
    }

    public function edit(Program $program)
    {
        return view('admin.spmb.program.form', ['program' => $program]);
    }

    public function update(ProgramRequest $request, Program $program, GambarService $gambar)
    {
        $data = $request->safe()->except('image');
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            $gambar->hapus($program->image);
            $data['image'] = $gambar->simpanKonten($request->file('image'), 'program');
        }
        $program->update($data);

        return redirect()->route('admin.spmb.program.index')->with('sukses', "{$program->name} diperbarui.");
    }
}
