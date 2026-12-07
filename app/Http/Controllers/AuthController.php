<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email akun pengelola wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withInput($request->only('email'))
                    ->with('error', 'Akun Anda berstatus nonaktif. Silakan hubungi Ketua KADIN Kota Batu.');
            }

            $request->session()->regenerate();

            AuditLog::record(
                $user->id,
                'LOGIN',
                'User',
                $user->id,
                "{$user->name} ({$user->roleLabel()}) masuk ke Portal Pengelola Keuangan.",
                $request->ip()
            );

            return redirect()->intended(route('portal.dashboard'))
                ->with('success', "Sugeng Rawuh, {$user->name}! Anda login sebagai {$user->roleLabel()}.");
        }

        return back()->withInput($request->only('email'))
            ->with('error', 'Email atau kata sandi tidak sesuai dengan data pengelola KADIN Kota Batu.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record(
                $user->id,
                'LOGOUT',
                'User',
                $user->id,
                "{$user->name} keluar dari Portal Pengelola Keuangan.",
                $request->ip()
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari Portal Pengelola KADIN Kota Batu.');
    }
}
