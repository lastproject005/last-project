<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtikelRequest;
use App\Models\Post;
use App\Models\PostCategory;
use App\Services\Shared\GambarService;
use Illuminate\Http\Request;

/** FR-A08 — CRUD artikel blog. */
class ArtikelController extends Controller
{
    public function __construct(private GambarService $gambar) {}

    public function index(Request $request)
    {
        $posts = Post::with('category')
            ->when($request->query('q'), fn ($q, $t) => $q->where('title', 'like', "%$t%"))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest('published_at')->latest('id')->paginate(15)->withQueryString();

        return view('admin.konten.artikel.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.konten.artikel.form', ['post' => new Post(['status' => 'draft', 'published_at' => now()]), 'categories' => PostCategory::orderBy('sort_order')->get()]);
    }

    public function store(ArtikelRequest $request)
    {
        $post = new Post(['user_id' => $request->user()->id]);
        $this->simpan($post, $request);

        return redirect()->route('admin.konten.artikel.index')->with('sukses', 'Artikel disimpan.');
    }

    public function edit(Post $post)
    {
        return view('admin.konten.artikel.form', ['post' => $post, 'categories' => PostCategory::orderBy('sort_order')->get()]);
    }

    public function update(ArtikelRequest $request, Post $post)
    {
        $this->simpan($post, $request);

        return redirect()->route('admin.konten.artikel.index')->with('sukses', 'Artikel diperbarui.');
    }

    public function destroy(Post $post)
    {
        $this->gambar->hapus($post->cover_image);
        $post->delete();

        return back()->with('sukses', 'Artikel dihapus.');
    }

    private function simpan(Post $post, ArtikelRequest $request): void
    {
        $data = $request->safe()->except('cover_image');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['excerpt'] = ($data['excerpt'] ?? null) ?: null;
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if ($request->hasFile('cover_image')) {
            $this->gambar->hapus($post->cover_image);
            $data['cover_image'] = $this->gambar->simpanKonten($request->file('cover_image'), 'artikel');
        }
        // Slug kosong: artikel baru dibuat otomatis dari judul, artikel lama tetap memakai slug lamanya
        $slug = $data['slug'] ?? null;
        unset($data['slug']);
        $post->fill($data);
        if ($slug) {
            $post->slug = $slug;
        }
        $post->save();
    }
}
