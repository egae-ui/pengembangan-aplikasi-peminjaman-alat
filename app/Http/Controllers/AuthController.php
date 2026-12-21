<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Isi username Anda.',
            'password.required' => 'Isi kata sandi Anda.',
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Username atau kata sandi salah. Periksa lagi, lalu coba masuk kembali.',
            ])->redirectTo(route('login'));
        }

        if ($user->status !== 'aktif') {
            throw ValidationException::withMessages([
                'login' => 'Akun ini nonaktif. Hubungi admin untuk mengaktifkannya.',
            ])->redirectTo(route('login'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        LogAktivitas::create([
            'id_user'    => $user->id_user,
            'aktivitas'  => 'Login ke sistem',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($user = Auth::user()) {
            LogAktivitas::create([
                'id_user'    => $user->id_user,
                'aktivitas'  => 'Logout dari sistem',
                'ip_address' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
