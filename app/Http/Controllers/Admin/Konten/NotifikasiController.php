<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Models\LanggananPush;
use App\Models\Pengumuman;
use App\Services\Shared\PushService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola pengumuman & kirim notifikasi ke semua perangkat. */
class NotifikasiController extends Controller
{
    public function index(PushService $push)
    {
        return view('admin.konten.notifikasi.index', [
            'items' => Pengumuman::latest('id')->paginate(15),
            'perangkat' => LanggananPush::count(),
            'siap' => $push->siap(),
        ]);
    }

    public function create()
    {
        return view('admin.konten.notifikasi.form', ['item' => new Pengumuman(['terbit' => true, 'kategori' => 'kegiatan'])]);
    }

    public function store(Request $request, PushService $push)
    {
        $item = Pengumuman::create($this->data($request));

        return $this->selesai($request, $item, $push, 'Pengumuman dibuat.');
    }

    public function edit(Pengumuman $notifikasi)
    {
        return view('admin.konten.notifikasi.form', ['item' => $notifikasi]);
    }

    public function update(Request $request, Pengumuman $notifikasi, PushService $push)
    {
        $notifikasi->update($this->data($request));

        return $this->selesai($request, $notifikasi, $push, 'Pengumuman diperbarui.');
    }

    public function destroy(Pengumuman $notifikasi)
    {
        $notifikasi->delete();

        return back()->with('sukses', 'Pengumuman dihapus.');
    }

    public function kirim(Pengumuman $notifikasi, PushService $push)
    {
        $h = $push->kirim($notifikasi);
        activity('notifikasi')->causedBy(request()->user())->log("Mengirim notifikasi: {$notifikasi->judul}");

        return back()->with('sukses', "Notifikasi dikirim ke {$h['terkirim']} perangkat".($h['gagal'] ? " ({$h['gagal']} gagal)." : '.'));
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'isi' => ['required', 'string', 'max:2000'],
            'kategori' => ['required', Rule::in(array_keys(Pengumuman::KATEGORI))],
            'tautan' => ['nullable', 'url', 'max:255'],
        ]);

        return $d + ['terbit' => $request->boolean('terbit')];
    }

    private function selesai(Request $request, Pengumuman $item, PushService $push, string $pesan)
    {
        if ($item->terbit && $request->boolean('kirim_push')) {
            $h = $push->kirim($item);
            $pesan .= " Notifikasi dikirim ke {$h['terkirim']} perangkat.";
            activity('notifikasi')->causedBy($request->user())->log("Mengirim notifikasi: {$item->judul}");
        }

        return redirect()->route('admin.konten.notifikasi.index')->with('sukses', $pesan);
    }
}
