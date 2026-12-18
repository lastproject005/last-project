<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/** Login admin (PRD 10) — email + password, hanya akun aktif. */
class LoginController extends Controller
{
    public function show()
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $cred = $request->only('email', 'password') + ['is_active' => true];
        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah, atau akun dinonaktifkan.']);
        }
        $request->session()->regenerate();
        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->save();
        activity('auth')->causedBy($user)->withProperties(['ip' => $request->ip()])->log('Login ke panel admin');

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        activity('auth')->causedBy($request->user())->log('Logout dari panel admin');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Anda telah keluar.');
    }
}
