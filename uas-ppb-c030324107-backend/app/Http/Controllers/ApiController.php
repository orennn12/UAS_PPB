<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    // ═══════════════════════════════════════════════
    //  HELPER — Format Response Konsisten
    // ═══════════════════════════════════════════════

    protected function successResponse($data = null, string $message = 'Berhasil', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function errorResponse(string $message = 'Gagal', int $code = 400, $data = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    // ═══════════════════════════════════════════════
    //  1. POST /api/login
    // ═══════════════════════════════════════════════

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->errorResponse('Email atau password salah.', 401);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'user'  => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'role'   => $user->role,
                'member' => $user->member,
            ],
        ], 'Login berhasil.');
    }

    // ═══════════════════════════════════════════════
    //  2. POST /api/register
    // ═══════════════════════════════════════════════

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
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
            'email.unique'          => 'Email sudah terdaftar.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'member',
        ]);

        $user->member()->create([
            'nama'    => $request->nama,
            'alamat'  => $request->alamat,
            'kota'    => $request->kota,
            'kodepos' => $request->kodepos,
            'email'   => $request->email,
            'hp'      => $request->hp,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->successResponse([
            'token' => $token,
            'user'  => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'role'   => $user->role,
                'member' => $user->member,
            ],
        ], 'Registrasi berhasil.', 201);
    }

    // ═══════════════════════════════════════════════
    //  3. POST /api/logout
    // ═══════════════════════════════════════════════

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Logout berhasil.');
    }

    // ═══════════════════════════════════════════════
    //  4. GET /api/members
    // ═══════════════════════════════════════════════

    public function index(Request $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return $this->errorResponse('Hanya admin yang dapat melihat daftar member.', 403);
        }

        $members = Member::orderBy('id_member')->get();

        return $this->successResponse($members, 'Data member berhasil diambil.');
    }

    // ═══════════════════════════════════════════════
    //  5. GET /api/members/{id}
    // ═══════════════════════════════════════════════

    public function show(Request $request, $id): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return $this->errorResponse('Hanya admin yang dapat melihat detail member.', 403);
        }

        $member = Member::find($id);

        if (!$member) {
            return $this->errorResponse('Member tidak ditemukan.', 404);
        }

        return $this->successResponse($member, 'Detail member berhasil diambil.');
    }

    // ═══════════════════════════════════════════════
    //  6. PUT /api/members/{id}
    // ═══════════════════════════════════════════════

    public function updateMember(Request $request, $id): JsonResponse
    {
        $member = Member::find($id);

        if (!$member) {
            return $this->errorResponse('Member tidak ditemukan.', 404);
        }

        $user = $request->user();
        if (!$user->isAdmin() && $user->id !== $member->user_id) {
            return $this->errorResponse('Tidak memiliki akses.', 403);
        }

        $validator = Validator::make($request->all(), [
            'nama'    => 'required|string|max:100',
            'alamat'  => 'nullable|string|max:255',
            'kota'    => 'nullable|string|max:50',
            'kodepos' => 'nullable|string|max:10',
            'hp'      => 'nullable|string|max:15',
        ], [
            'nama.required' => 'Nama wajib diisi.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        $member->update($request->only('nama', 'alamat', 'kota', 'kodepos', 'hp'));
        $member->user->update(['name' => $request->nama]);

        return $this->successResponse($member->fresh(), 'Member berhasil diperbarui.');
    }

    // ═══════════════════════════════════════════════
    //  7. DELETE /api/members/{id} — ADMIN ONLY
    // ═══════════════════════════════════════════════

    public function destroy(Request $request, $id): JsonResponse
    {
        $member = Member::find($id);

        if (!$member) {
            return $this->errorResponse('Member tidak ditemukan.', 404);
        }

        if (!$request->user()->isAdmin()) {
            return $this->errorResponse('Hanya admin yang dapat menghapus member.', 403);
        }

        $nama = $member->nama;
        $member->user->delete();

        return $this->successResponse(null, "Member {$nama} berhasil dihapus.");
    }

    // ═══════════════════════════════════════════════
    //  8. GET /api/profile
    // ═══════════════════════════════════════════════

    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return $this->errorResponse('Data member tidak ditemukan.', 404);
        }

        return $this->successResponse([
            'id'     => $user->id,
            'name'   => $user->name,
            'email'  => $user->email,
            'role'   => $user->role,
            'member' => $member,
        ], 'Profil berhasil diambil.');
    }

    // ═══════════════════════════════════════════════
    //  9. PUT /api/profile
    // ═══════════════════════════════════════════════

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return $this->errorResponse('Data member tidak ditemukan.', 404);
        }

        $validator = Validator::make($request->all(), [
            'nama'    => 'required|string|max:100',
            'alamat'  => 'nullable|string|max:255',
            'kota'    => 'nullable|string|max:50',
            'kodepos' => 'nullable|string|max:10',
            'hp'      => 'nullable|string|max:15',
        ], [
            'nama.required' => 'Nama wajib diisi.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        $member->update($request->only('nama', 'alamat', 'kota', 'kodepos', 'hp'));
        $user->update(['name' => $request->nama]);

        return $this->successResponse($member->fresh(), 'Profil berhasil diperbarui.');
    }
}
