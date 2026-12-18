<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriArtikelRequest;
use App\Models\PostCategory;

/** FR-A08 — CRUD kategori artikel (inline di satu halaman). */
class KategoriArtikelController extends Controller
{
    public function index()
    {
        return view('admin.konten.kategori-artikel', ['categories' => PostCategory::withCount('posts')->orderBy('sort_order')->get()]);
    }

    public function store(KategoriArtikelRequest $request)
    {
        PostCategory::create($request->validated() + ['sort_order' => 0]);

        return back()->with('sukses', 'Kategori ditambahkan.');
    }

    public function update(KategoriArtikelRequest $request, PostCategory $category)
    {
        $category->update($request->validated());

        return back()->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(PostCategory $category)
    {
        if ($category->posts()->exists()) {
            return back()->with('gagal', 'Kategori masih dipakai artikel. Pindahkan artikelnya dulu.');
        }
        $category->delete();

        return back()->with('sukses', 'Kategori dihapus.');
    }
}
