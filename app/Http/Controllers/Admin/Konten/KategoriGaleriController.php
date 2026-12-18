<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriGaleriRequest;
use App\Models\GalleryCategory;

/** FR-A09 — CRUD kategori galeri. */
class KategoriGaleriController extends Controller
{
    public function index()
    {
        return view('admin.konten.kategori-galeri', ['categories' => GalleryCategory::withCount('items')->orderBy('sort_order')->get()]);
    }

    public function store(KategoriGaleriRequest $request)
    {
        GalleryCategory::create($request->validated() + ['sort_order' => 0]);

        return back()->with('sukses', 'Kategori galeri ditambahkan.');
    }

    public function update(KategoriGaleriRequest $request, GalleryCategory $category)
    {
        $category->update($request->validated());

        return back()->with('sukses', 'Kategori galeri diperbarui.');
    }

    public function destroy(GalleryCategory $category)
    {
        if ($category->items()->exists()) {
            return back()->with('gagal', 'Kategori masih berisi foto.');
        }
        $category->delete();

        return back()->with('sukses', 'Kategori galeri dihapus.');
    }
}
