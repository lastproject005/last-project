<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlasanRequest;
use App\Models\Reason;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** FR-A11 — CRUD 6 alasan "Kenapa PKBM MESRA" dengan urutan seret-lepas. */
class AlasanController extends Controller
{
    public function index()
    {
        return view('admin.konten.alasan.index', ['reasons' => Reason::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.konten.alasan.form', ['reason' => new Reason]);
    }

    public function store(AlasanRequest $request)
    {
        $n = (int) Reason::max('sort_order') + 1;
        Reason::create($request->validated() + ['sort_order' => $n, 'number' => $n]);

        return redirect()->route('admin.konten.alasan.index')->with('sukses', 'Alasan ditambahkan.');
    }

    public function edit(Reason $reason)
    {
        return view('admin.konten.alasan.form', compact('reason'));
    }

    public function update(AlasanRequest $request, Reason $reason)
    {
        $reason->update($request->validated());

        return redirect()->route('admin.konten.alasan.index')->with('sukses', 'Alasan diperbarui.');
    }

    public function destroy(Reason $reason)
    {
        $reason->delete();
        $this->renumber(Reason::orderBy('sort_order')->pluck('id')->all());

        return back()->with('sukses', 'Alasan dihapus.');
    }

    public function reorder(Request $request)
    {
        $this->renumber($request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids']);

        return response()->json(['ok' => true]);
    }

    private function renumber(array $ids): void
    {
        DB::transaction(fn () => collect($ids)->each(fn ($id, $i) => Reason::whereKey($id)->update(['sort_order' => $i + 1, 'number' => $i + 1])));
        cache()->forget('beranda.data');
    }
}
