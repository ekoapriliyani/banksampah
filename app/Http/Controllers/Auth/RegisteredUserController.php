<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Nasabah; // 🔥 tambah ini
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman register
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses register user
     */
    public function store(Request $request): RedirectResponse
    {
        // VALIDASI
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 🔥 SIMPAN USER
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // 🔥 AUTO BUAT NASABAH
        Nasabah::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'alamat' => '-', // bisa diupdate nanti
            'no_hp' => null,
        ]);

        // EVENT
        event(new Registered($user));

        // 🔥 REDIRECT KE LOGIN
        return redirect()->route('login')
            ->with('success', 'Akun berhasil dibuat, silakan login!');
    }
}