<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;

/** UC04 — Blog: daftar, cari, filter kategori, detail. */
class BlogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = PostCategory::withCount(['posts' => fn ($p) => $p->published()])->orderBy('sort_order')->get();
        $aktif = $kategori->firstWhere('slug', $request->query('kategori'));
        $filtered = $q !== '' || $aktif;

        // FR-B01: grid unggulan hanya di halaman pertama tanpa filter
        $featured = ($filtered || $request->integer('page', 1) > 1) ? collect() : Post::published()->with('category')
            ->orderByDesc('is_featured')->latest('published_at')->take(6)->get();

        $posts = Post::published()->with('category')
            ->when($aktif, fn ($p) => $p->where('post_category_id', $aktif->id))
            ->when($q !== '', fn ($p) => $p->where(fn ($w) => $w->where('title', 'like', "%$q%")->orWhere('excerpt', 'like', "%$q%")))
            ->latest('published_at')
            ->paginate(6)->withQueryString();

        return view('public.blog.index', [
            'featured' => $featured,
            'posts' => $posts,
            'kategori' => $kategori,
            'aktif' => $aktif,
            'q' => $q,
            'total' => Post::published()->count(),
            'terbaru' => Post::published()->with('category')->latest('published_at')->take(3)->get(),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' && $post->published_at && $post->published_at->lte(now()), 404);
        $post->increment('view_count');
        $post->load('category');

        $lainnya = $this->terdekat($post, 2);
        $bacaJuga = Post::published()->with('category')->where('id', '!=', $post->id)
            ->where('post_category_id', $post->post_category_id)->latest('published_at')->take(2)->get();
        if ($bacaJuga->count() < 2) {
            $bacaJuga = $bacaJuga->merge($this->terdekat($post, 2 - $bacaJuga->count(), $bacaJuga->pluck('id')->all()));
        }

        return view('public.blog.show', compact('post', 'lainnya', 'bacaJuga'));
    }

    /** Artikel di sekitar artikel ini: yang terbit sebelumnya lebih dulu, lalu yang lebih baru. */
    private function terdekat(Post $post, int $jumlah, array $kecuali = [])
    {
        $dasar = fn () => Post::published()->with('category')->where('id', '!=', $post->id)->whereNotIn('id', $kecuali);
        $sebelum = $dasar()->where('published_at', '<=', $post->published_at)->latest('published_at')->take($jumlah)->get();

        return $sebelum->concat($dasar()->where('published_at', '>', $post->published_at)
            ->oldest('published_at')->take($jumlah - $sebelum->count())->get());
    }
}
