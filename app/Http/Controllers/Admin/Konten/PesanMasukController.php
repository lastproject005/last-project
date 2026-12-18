<?php

namespace App\Http\Controllers\Admin\Konten;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

/** FR-A12 — pesan dari form Hubungi Kami. */
class PesanMasukController extends Controller
{
    public function index(Request $request)
    {
        $messages = ContactMessage::query()
            ->when($request->query('status') === 'baru', fn ($q) => $q->where('is_handled', false))
            ->when($request->query('status') === 'dibalas', fn ($q) => $q->where('is_handled', true))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.konten.pesan', compact('messages'));
    }

    public function update(ContactMessage $message)
    {
        $message->update(['is_handled' => ! $message->is_handled]);

        return back()->with('sukses', $message->is_handled ? 'Pesan ditandai sudah dibalas.' : 'Pesan ditandai belum dibalas.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return back()->with('sukses', 'Pesan dihapus.');
    }
}
