<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // ─────────────────────────────────────────────
    //  LOGIN
    // ─────────────────────────────────────────────

    /** Tampilkan halaman login */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    /** Proses login */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    // ─────────────────────────────────────────────
    //  REGISTER
    // ─────────────────────────────────────────────

    /** Tampilkan halaman register */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.register');
    }

    /** Proses registrasi member baru */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'                  => 'required|string|max:100',
            'alamat'                => 'nullable|string|max:255',
            'kota'                  => 'nullable|string|max:50',
            'kodepos'               => 'nullable|string|max:10',
            'email'                 => 'required|email|unique:users,email',
            'hp'                    => 'nullable|string|max:15',
            'password'              => 'required|min:6|confirmed',
        ], [
            'nama.required'         => 'Nama wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah terdaftar.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        // Buat akun user
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'member',
        ]);

        // Buat data member (id_member auto-generate via Model boot)
        $user->member()->create([
            'nama'    => $request->nama,
            'alamat'  => $request->alamat,
            'kota'    => $request->kota,
            'kodepos' => $request->kodepos,
            'email'   => $request->email,
            'hp'      => $request->hp,
        ]);

        // Login otomatis setelah register
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('profile')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '.');
    }

    // ─────────────────────────────────────────────
    //  LOGOUT
    // ─────────────────────────────────────────────

    /** Proses logout */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    // ─────────────────────────────────────────────
    //  HELPER
    // ─────────────────────────────────────────────

    /** Redirect berdasarkan role user */
    private function redirectByRole(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.members.index')
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        return redirect()->route('profile')
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }
}
