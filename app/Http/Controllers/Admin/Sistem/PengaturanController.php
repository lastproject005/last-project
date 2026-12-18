<?php

namespace App\Http\Controllers\Admin\Sistem;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengaturanRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/** FR-A13 — pengaturan situs (key-value). */
class PengaturanController extends Controller
{
    public function edit()
    {
        return view('admin.sistem.pengaturan', ['s' => Setting::allCached()]);
    }

    public function update(PengaturanRequest $request)
    {
        foreach ($request->safe()->except(['brosur', 'logo']) as $key => $value) {
            Setting::put($key, $value, in_array($key, ['hero_judul_1', 'hero_judul_2', 'hero_poin', 'footer_deskripsi', 'meta_description']) ? 'tampilan' : 'umum');
        }
        if ($request->hasFile('brosur')) {
            Storage::disk('public')->delete((string) setting('brosur_path'));
            Setting::put('brosur_path', $request->file('brosur')->storeAs('brosur', 'brosur-spmb-'.now()->format('Ymd').'.pdf', 'public'));
        }
        if ($request->hasFile('logo')) {
            Storage::disk('public')->delete((string) setting('logo_path'));
            Setting::put('logo_path', $request->file('logo')->store('logo', 'public'));
        }
        Cache::forget('settings.all');
        Cache::forget('beranda.data');
        activity('pengaturan')->causedBy($request->user())->log('Memperbarui pengaturan situs');

        return back()->with('sukses', 'Pengaturan disimpan.');
    }
}
