<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\LanggananPush;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

/** Halaman pengumuman, data lonceng notifikasi, dan langganan notifikasi perangkat. */
class NotifikasiController extends Controller
{
    public function index()
    {
        return view('public.pengumuman', ['items' => Pengumuman::terbit()->paginate(12)]);
    }

    public function terbaru()
    {
        return response()->json([
            'items' => Pengumuman::terbit()->limit(8)->get()->map->ringkas(),
            'vapid' => config('services.webpush.public_key'),
        ])->header('Cache-Control', 'no-cache');
    }

    public function langganan(Request $request)
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url', 'starts_with:https://', 'max:1000'],
            'keys.p256dh' => ['required', 'string', 'max:200'],
            'keys.auth' => ['required', 'string', 'max:100'],
        ]);
        LanggananPush::updateOrCreate(['endpoint_hash' => LanggananPush::hashEndpoint($data['endpoint'])], [
            'endpoint' => $data['endpoint'],
            'kunci_p256dh' => $data['keys']['p256dh'],
            'kunci_auth' => $data['keys']['auth'],
            'perangkat' => mb_substr($this->perangkat((string) $request->userAgent()), 0, 60),
        ]);

        return response()->json(['ok' => true]);
    }

    public function berhenti(Request $request)
    {
        $endpoint = (string) $request->input('endpoint');
        LanggananPush::where('endpoint_hash', LanggananPush::hashEndpoint($endpoint))->delete();

        return response()->json(['ok' => true]);
    }

    /** Hanya jenis perangkat & browser yang disimpan, bukan data pengenal pribadi. */
    private function perangkat(string $ua): string
    {
        $os = match (true) {
            str_contains($ua, 'Android') => 'Android', str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Windows') => 'Windows', str_contains($ua, 'Mac') => 'Mac', str_contains($ua, 'Linux') => 'Linux', default => 'Lainnya',
        };
        $br = match (true) {
            str_contains($ua, 'Edg/') => 'Edge', str_contains($ua, 'OPR/') => 'Opera', str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Chrome') => 'Chrome', str_contains($ua, 'Safari') => 'Safari', default => 'Browser',
        };

        return "$br · $os";
    }
}
