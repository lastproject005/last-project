<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimoniRequest;
use App\Models\Program;
use App\Models\Testimonial;
use App\Services\Shared\GambarService;

/** FR-A10 — CRUD testimoni & video cerita. */
class TestimoniController extends Controller
{
    public function __construct(private GambarService $gambar) {}

    public function index()
    {
        return view('admin.konten.testimoni.index', ['items' => Testimonial::with('program')->orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.konten.testimoni.form', ['t' => new Testimonial(['rating' => 5, 'platform' => 'youtube', 'is_featured' => true]), 'programs' => Program::orderBy('sort_order')->get()]);
    }

    public function store(TestimoniRequest $request)
    {
        $this->simpan(new Testimonial, $request);

        return redirect()->route('admin.konten.testimoni.index')->with('sukses', 'Testimoni ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.konten.testimoni.form', ['t' => $testimonial, 'programs' => Program::orderBy('sort_order')->get()]);
    }

    public function update(TestimoniRequest $request, Testimonial $testimonial)
    {
        $this->simpan($testimonial, $request);

        return redirect()->route('admin.konten.testimoni.index')->with('sukses', 'Testimoni diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $this->gambar->hapus($testimonial->thumbnail);
        $testimonial->delete();

        return back()->with('sukses', 'Testimoni dihapus.');
    }

    private function simpan(Testimonial $t, TestimoniRequest $request): void
    {
        $data = $request->safe()->except('thumbnail');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['view_count'] = $data['view_count'] ?? 0;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($request->hasFile('thumbnail')) {
            $this->gambar->hapus($t->thumbnail);
            $data['thumbnail'] = $this->gambar->simpanKonten($request->file('thumbnail'), 'testimoni');
        }
        $t->fill($data)->save();
    }
}
