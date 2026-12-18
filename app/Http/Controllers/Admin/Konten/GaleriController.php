<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GaleriRequest;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Services\Shared\GambarService;
use Illuminate\Http\Request;

/** FR-A09 — CRUD foto galeri. */
class GaleriController extends Controller
{
    public function __construct(private GambarService $gambar) {}

    public function index(Request $request)
    {
        return view('admin.konten.galeri.index', [
            'items' => GalleryItem::with('category')
                ->when($request->query('kategori'), fn ($q, $k) => $q->where('gallery_category_id', $k))
                ->orderBy('sort_order')->latest('taken_at')->paginate(24)->withQueryString(),
            'categories' => GalleryCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.konten.galeri.form', ['item' => new GalleryItem(['taken_at' => now()]), 'categories' => GalleryCategory::orderBy('sort_order')->get()]);
    }

    public function store(GaleriRequest $request)
    {
        $this->simpan(new GalleryItem, $request);

        return redirect()->route('admin.konten.galeri.index')->with('sukses', 'Foto ditambahkan.');
    }

    public function edit(GalleryItem $item)
    {
        return view('admin.konten.galeri.form', ['item' => $item, 'categories' => GalleryCategory::orderBy('sort_order')->get()]);
    }

    public function update(GaleriRequest $request, GalleryItem $item)
    {
        $this->simpan($item, $request);

        return redirect()->route('admin.konten.galeri.index')->with('sukses', 'Foto diperbarui.');
    }

    public function destroy(GalleryItem $item)
    {
        $this->gambar->hapus($item->image);
        $this->gambar->hapus($item->thumbnail);
        $item->delete();

        return back()->with('sukses', 'Foto dihapus.');
    }

    private function simpan(GalleryItem $item, GaleriRequest $request): void
    {
        $data = $request->safe()->except('image');
        $data['show_on_home'] = $request->boolean('show_on_home');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($request->hasFile('image')) {
            $this->gambar->hapus($item->image);
            $this->gambar->hapus($item->thumbnail);
            $data['image'] = $this->gambar->simpanKonten($request->file('image'), 'galeri');
            $data['thumbnail'] = GambarService::thumbnail($data['image']);
        }
        $item->fill($data)->save();
    }
}
