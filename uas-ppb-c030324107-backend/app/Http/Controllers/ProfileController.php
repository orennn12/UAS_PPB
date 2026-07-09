<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil member yang sedang login.
     */
    public function show(): View|RedirectResponse
    {
        $member = Auth::user()->member;

        // Jika user tidak memiliki data member (misalnya admin), redirect ke dashboard
        if (!$member) {
            return redirect()->route('admin.members.index')
                ->with('error', 'Admin tidak memiliki halaman profil member.');
        }

        return view('profile.index', compact('member'));
    }

    /**
     * Proses update profil member yang sedang login.
     * Email tidak bisa diubah dari sini.
     */
    public function update(Request $request): RedirectResponse
    {
        $member = Auth::user()->member;

        $request->validate([
            'nama'    => 'required|string|max:100',
            'alamat'  => 'nullable|string|max:255',
            'kota'    => 'nullable|string|max:50',
            'kodepos' => 'nullable|digits_between:4,10|nullable',
            'hp'      => 'nullable|string|max:15',
        ], [
            'nama.required'       => 'Nama wajib diisi.',
            'nama.max'            => 'Nama maksimal 100 karakter.',
            'kodepos.digits_between' => 'Kode pos harus berupa angka 4–10 digit.',
            'hp.max'              => 'Nomor HP maksimal 15 karakter.',
        ]);

        // Update tabel members
        $member->update([
            'nama'    => $request->nama,
            'alamat'  => $request->alamat,
            'kota'    => $request->kota,
            'kodepos' => $request->kodepos,
            'hp'      => $request->hp,
        ]);

        // Sync nama ke tabel users
        Auth::user()->update(['name' => $request->nama]);

        return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
