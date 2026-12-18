<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Shared\GambarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Foto talent yang tampil di Beranda (hero) dan di bagian "Kenapa Harus PKBM MESRA?". */
class TalentController extends Controller
{
    /** kunci pengaturan => [judul, keterangan, foto bawaan] */
    public const SLOT = [
        'talent_hero' => ['Talent Beranda (atas)', 'Tampil besar di bagian paling atas Beranda, di samping judul.', 'images/talent.webp'],
        'talent_berpikir' => ['Talent "Kenapa Harus PKBM MESRA?"', 'Tampil di kotak biru dengan tanda tanya beranimasi. Paling cocok foto berpose berpikir.', 'images/talent-berpikir.webp'],
    ];

    public function edit()
    {
        return view('admin.konten.talent.edit', ['slot' => self::SLOT]);
    }

    public function update(Request $request, GambarService $gambar)
    {
        $request->validate([
            'talent_hero' => ['nullable', 'image', 'mimes:png,webp,jpg,jpeg', 'max:20480'],
            'talent_berpikir' => ['nullable', 'image', 'mimes:png,webp,jpg,jpeg', 'max:20480'],
        ], [], ['talent_hero' => 'foto talent beranda', 'talent_berpikir' => 'foto talent berpikir']);

        foreach (array_keys(self::SLOT) as $key) {
            $reset = $request->boolean("{$key}_bawaan");
            if (! $reset && ! $request->hasFile($key)) {
                continue;
            }
            $gambar->hapus(setting("{$key}_path"));
            // Disimpan sebagai WebP (latar transparan PNG tetap terjaga) dan dikecilkan otomatis.
            Setting::put("{$key}_path", $reset ? null : $gambar->simpanKonten($request->file($key), 'talent'), 'tampilan');
        }
        Cache::forget('settings.all');
        Cache::forget('beranda.data');
        activity('pengaturan')->causedBy($request->user())->log('Memperbarui foto talent');

        return back()->with('sukses', 'Foto talent disimpan.');
    }
}
