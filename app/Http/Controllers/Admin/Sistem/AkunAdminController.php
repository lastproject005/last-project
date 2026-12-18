<?php

namespace App\Http\Controllers\Admin\Sistem;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AkunAdminRequest;
use App\Models\User;
use Illuminate\Http\Request;

/** FR-A14 — akun admin. Admin tidak bisa menonaktifkan / menghapus akunnya sendiri. */
class AkunAdminController extends Controller
{
    public function index()
    {
        return view('admin.sistem.akun.index', ['users' => User::orderByDesc('is_active')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.sistem.akun.form', ['user' => new User(['is_active' => true])]);
    }

    public function store(AkunAdminRequest $request)
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']) + ['is_active' => $request->boolean('is_active')]);
        activity('akun')->causedBy($request->user())->performedOn($user)->log("Menambah akun admin {$user->email}");

        return redirect()->route('admin.sistem.akun.index')->with('sukses', 'Akun admin ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.sistem.akun.form', compact('user'));
    }

    public function update(AkunAdminRequest $request, User $user)
    {
        $data = $request->safe()->only(['name', 'email']);
        $aktif = $request->boolean('is_active');
        if ($user->is($request->user()) && ! $aktif) {
            return back()->withInput()->with('gagal', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }
        $data['is_active'] = $aktif;
        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }
        $user->update($data);
        activity('akun')->causedBy($request->user())->performedOn($user)->log("Memperbarui akun admin {$user->email}");

        return redirect()->route('admin.sistem.akun.index')->with('sukses', 'Akun admin diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun sendiri.');
        }
        if (User::where('is_active', true)->whereKeyNot($user->id)->doesntExist()) {
            return back()->with('gagal', 'Minimal harus ada satu admin aktif.');
        }
        activity('akun')->causedBy($request->user())->log("Menghapus akun admin {$user->email}");
        $user->delete();

        return back()->with('sukses', 'Akun admin dihapus.');
    }
}
