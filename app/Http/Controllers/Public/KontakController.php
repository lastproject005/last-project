<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\KontakRequest;
use App\Models\ContactMessage;

/** UC05 — Hubungi Kami. Pesan disimpan lalu diteruskan ke WhatsApp (FR-K02). */
class KontakController extends Controller
{
    public function index()
    {
        return view('public.kontak');
    }

    public function store(KontakRequest $request)
    {
        $data = $request->validated();
        $pesan = ContactMessage::create($data + ['ip_address' => $request->ip()]);

        $teks = "Halo Admin PKBM MESRA, saya {$pesan->name}.\n\n{$pesan->message}";

        return redirect()->away(wa_link($teks));
    }
}
