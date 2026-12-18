<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Shared\GambarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Foto latar (banner) di bagian paling atas Beranda, di belakang judul dan foto talent. */
class BannerController extends Controller
{
    public const BAWAAN = 'images/banner-gedung.webp';

    public function edit()
    {
        return view('admin.konten.banner.edit', [
            'sekarang' => banner_url(),
            'opasitas' => (int) setting('hero_banner_opasitas', 42),
            'posisi' => (int) setting('hero_banner_posisi', 60),
            'tampil' => setting('hero_banner_tampil', '1') === '1',
            'diganti' => (bool) setting('hero_banner_path'),
        ]);
    }

    public function update(Request $request, GambarService $gambar)
    {
        $data = $request->validate([
            'banner' => ['nullable', 'image', 'mimes:png,webp,jpg,jpeg', 'max:20480'],
            'opasitas' => ['required', 'integer', 'between:5,100'],
            'posisi' => ['required', 'integer', 'between:0,100'],
        ], [], ['banner' => 'foto banner', 'opasitas' => 'kejelasan foto', 'posisi' => 'posisi foto']);

        if ($request->boolean('bawaan') || $request->hasFile('banner')) {
            $gambar->hapus(setting('hero_banner_path'));
            Setting::put('hero_banner_path', $request->boolean('bawaan') ? null : $gambar->simpanKonten($request->file('banner'), 'banner'), 'tampilan');
        }
        Setting::put('hero_banner_opasitas', (string) $data['opasitas'], 'tampilan');
        Setting::put('hero_banner_posisi', (string) $data['posisi'], 'tampilan');
        Setting::put('hero_banner_tampil', $request->boolean('tampil') ? '1' : '0', 'tampilan');

        Cache::forget('settings.all');
        Cache::forget('beranda.data');
        activity('pengaturan')->causedBy($request->user())->log('Memperbarui banner beranda');

        return back()->with('sukses', 'Banner beranda disimpan.');
    }
}
