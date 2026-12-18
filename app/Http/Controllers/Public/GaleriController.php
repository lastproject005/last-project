<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

/** UC03 — Galeri Kegiatan, filter kategori via ?kategori=slug. */
class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = GalleryCategory::withCount('items')->orderBy('sort_order')->get();
        $aktif = $kategori->firstWhere('slug', $request->query('kategori'));

        $items = GalleryItem::with('category')
            ->when($aktif, fn ($q) => $q->where('gallery_category_id', $aktif->id))
            ->orderBy('sort_order')->latest('taken_at')->latest('id')
            ->paginate(12)->withQueryString();

        return view('public.galeri', [
            'kategori' => $kategori,
            'aktif' => $aktif,
            'items' => $items,
            'total' => GalleryItem::count(),
        ]);
    }
}
