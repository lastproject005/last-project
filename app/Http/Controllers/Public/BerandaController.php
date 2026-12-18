<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\Program;
use App\Models\Reason;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;

/** UC01 — Beranda. Data dicache 10 menit; cache dihapus saat konten diubah admin. */
class BerandaController extends Controller
{
    public function index()
    {
        $data = Cache::remember('beranda.data', 600, fn () => [
            'tahun' => AcademicYear::active()?->load('waves'),
            'programs' => Program::where('is_active', true)->orderBy('sort_order')->get(),
            'reasons' => Reason::orderBy('sort_order')->orderBy('number')->take(6)->get(),
            'testimonials' => Testimonial::with('program')->where('is_featured', true)->orderBy('sort_order')->get(),
            'posts' => Post::published()->with('category')->latest('published_at')->take(3)->get(),
            'galeri' => GalleryItem::with('category')->where('show_on_home', true)->orderBy('sort_order')->latest('taken_at')->take(5)->get(),
            'faqs' => Faq::where('is_active', true)->orderBy('sort_order')->get(),
        ]);

        return view('public.beranda', $data);
    }
}
