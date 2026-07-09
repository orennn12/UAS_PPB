@extends('layouts.app')

@section('title', 'Edit Member — ByteCamp')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0"><i class="bi bi-pencil-square me-2" style="color:#4f46e5"></i>Edit Member</h1>
    <span class="badge ms-1" style="background:#4f46e5;font-size:.9rem">{{ $member->id_member }}</span>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-pencil me-2" style="color:#4f46e5"></i>Form Edit Data Member
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.members.update', $member) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- â”€â”€â”€ Data Diri â”€â”€â”€ --}}
                    <p class="fw-semibold text-primary mb-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.08em">
                        <i class="bi bi-person me-1"></i>Data Diri
                    </p>

                    {{-- ID Member (readonly) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ID Member</label>
                        <input type="text" value="{{ $member->id_member }}"
                               class="form-control bg-light" readonly>
                        <div class="form-text">ID Member tidak dapat diubah.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $member->nama) }}"
                               class="form-control @error('nama') is-invalid @enderror"
                               placeholder="Nama lengkap member">
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" rows="2"
                                  class="form-control @error('alamat') is-invalid @enderror"
                                  placeholder="Alamat lengkap">{{ old('alamat', $member->alamat) }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Kota</label>
                            <input type="text" name="kota" value="{{ old('kota', $member->kota) }}"
                                   class="form-control @error('kota') is-invalid @enderror"
                                   placeholder="Nama kota">
                            @error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Kode Pos</label>
                            <input type="text" name="kodepos" value="{{ old('kodepos', $member->kodepos) }}"
                                   class="form-control @error('kodepos') is-invalid @enderror"
                                   placeholder="12345" maxlength="10">
                            @error('kodepos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="hp" value="{{ old('hp', $member->hp) }}"
                                   class="form-control @error('hp') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx" maxlength="15">
                        </div>
                        @error('hp')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <hr class="my-4">

                    {{-- â”€â”€â”€ Akun â”€â”€â”€ --}}
                    <p class="fw-semibold text-primary mb-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.08em">
                        <i class="bi bi-shield-lock me-1"></i>Akun Login
                    </p>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email', $member->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="contoh@email.com">
                        </div>
                        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-outline-info ms-auto">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
