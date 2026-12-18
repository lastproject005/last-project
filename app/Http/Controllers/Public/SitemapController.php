<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;

/** sitemap.xml (PRD 15 SEO). */
class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = collect(['public.beranda', 'public.program', 'public.galeri', 'public.blog.index', 'public.kontak'])
            ->map(fn ($r) => ['loc' => route($r), 'lastmod' => now()->toAtomString()]);
        foreach (Post::published()->latest('published_at')->get(['slug', 'updated_at']) as $p) {
            $urls->push(['loc' => route('public.blog.show', $p), 'lastmod' => $p->updated_at->toAtomString()]);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u['loc']).'</loc><lastmod>'.$u['lastmod'].'</lastmod></url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    /** Dibuat lewat route agar alamat sitemap mengikuti domain (APP_URL). */
    public function robots()
    {
        $isi = "User-agent: *\nDisallow: /admin\nDisallow: /daftar/\nDisallow: /pendaftaran/\n\nSitemap: ".route('public.sitemap')."\n";

        return response($isi, 200, ['Content-Type' => 'text/plain']);
    }
}
