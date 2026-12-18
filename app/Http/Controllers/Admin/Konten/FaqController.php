<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** FR-A11 — CRUD FAQ dengan urutan seret-lepas. */
class FaqController extends Controller
{
    public function index()
    {
        return view('admin.konten.faq.index', ['faqs' => Faq::orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.konten.faq.form', ['faq' => new Faq(['is_active' => true])]);
    }

    public function store(FaqRequest $request)
    {
        Faq::create($request->validated() + ['is_active' => $request->boolean('is_active'), 'sort_order' => (int) Faq::max('sort_order') + 1]);

        return redirect()->route('admin.konten.faq.index')->with('sukses', 'FAQ ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.konten.faq.form', compact('faq'));
    }

    public function update(FaqRequest $request, Faq $faq)
    {
        $faq->update(['is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('admin.konten.faq.index')->with('sukses', 'FAQ diperbarui.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('sukses', 'FAQ dihapus.');
    }

    public function reorder(Request $request)
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        DB::transaction(fn () => collect($ids)->each(fn ($id, $i) => Faq::whereKey($id)->update(['sort_order' => $i + 1])));
        cache()->forget('beranda.data');

        return response()->json(['ok' => true]);
    }
}
