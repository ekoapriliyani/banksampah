<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 🔥 login
        $request->authenticate();

        // 🔥 regenerate session
        $request->session()->regenerate();

        // 🔥 ambil user
        $user = Auth::user();

        // 🔥 redirect sesuai role (ANTI 403)
        if ($user->role === 'admin') {
            return redirect()->route('dashboard'); // admin
        }

        return redirect()->route('user.dashboard'); // user
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 🔥 balik ke home (BIAR LOGIN MUNCUL LAGI)
        return redirect()->route('home');
    }
}