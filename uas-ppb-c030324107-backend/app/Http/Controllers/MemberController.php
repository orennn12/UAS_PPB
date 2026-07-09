<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MemberController extends Controller
{
    // ─────────────────────────────────────────────
    //  INDEX — Daftar semua member
    // ─────────────────────────────────────────────
    public function index(): View
    {
        $members = Member::with('user')->orderBy('id_member')->get();
        return view('admin.members.index', compact('members'));
    }

    // ─────────────────────────────────────────────
    //  CREATE — Form tambah member
    // ─────────────────────────────────────────────
    public function create(): View
    {
        return view('admin.members.create');
    }

    // ─────────────────────────────────────────────
    //  STORE — Simpan member baru
    // ─────────────────────────────────────────────
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'alamat'   => 'nullable|string|max:255',
            'kota'     => 'nullable|string|max:50',
            'kodepos'  => 'nullable|string|max:10',
            'email'    => 'required|email|unique:users,email',
            'hp'       => 'nullable|string|max:15',
            'password' => 'required|min:6',
        ], [
            'nama.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        // Buat user
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'member',
        ]);

        // Buat member (id_member auto-generate via boot())
        $user->member()->create([
            'nama'    => $request->nama,
            'alamat'  => $request->alamat,
            'kota'    => $request->kota,
            'kodepos' => $request->kodepos,
            'email'   => $request->email,
            'hp'      => $request->hp,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', "Member {$request->nama} berhasil ditambahkan.");
    }

    // ─────────────────────────────────────────────
    //  SHOW — Detail satu member
    // ─────────────────────────────────────────────
    public function show(Member $member): View
    {
        return view('admin.members.show', compact('member'));
    }

    // ─────────────────────────────────────────────
    //  EDIT — Form edit member
    // ─────────────────────────────────────────────
    public function edit(Member $member): View
    {
        return view('admin.members.edit', compact('member'));
    }

    // ─────────────────────────────────────────────
    //  UPDATE — Simpan perubahan member
    // ─────────────────────────────────────────────
    public function update(Request $request, Member $member): RedirectResponse
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'alamat'  => 'nullable|string|max:255',
            'kota'    => 'nullable|string|max:50',
            'kodepos' => 'nullable|string|max:10',
            'email'   => 'required|email|unique:users,email,' . $member->user_id,
            'hp'      => 'nullable|string|max:15',
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah digunakan member lain.',
        ]);

        // Update tabel members
        $member->update([
            'nama'    => $request->nama,
            'alamat'  => $request->alamat,
            'kota'    => $request->kota,
            'kodepos' => $request->kodepos,
            'email'   => $request->email,
            'hp'      => $request->hp,
        ]);

        // Sync nama & email ke tabel users
        $member->user->update([
            'name'  => $request->nama,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.members.index')
            ->with('success', "Data member {$member->nama} berhasil diperbarui.");
    }

    // ─────────────────────────────────────────────
    //  DESTROY — Hapus member
    // ─────────────────────────────────────────────
    public function destroy(Member $member): RedirectResponse
    {
        $nama = $member->nama;

        // Cascade delete: hapus user → otomatis hapus member (FK cascade)
        $member->user->delete();

        return redirect()->route('admin.members.index')
            ->with('success', "Member {$nama} berhasil dihapus.");
    }
}
