@extends('layouts.app')

@section('title', 'Detail Member — ByteCamp')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0"><i class="bi bi-person-badge me-2" style="color:#4f46e5"></i>Detail Member</h1>
</div>

<div class="row g-4">
    {{-- â”€â”€â”€ Kartu Profil â”€â”€â”€ --}}
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            {{-- Avatar dengan inisial nama --}}
            <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                 style="width:90px;height:90px;background:linear-gradient(135deg,#4f46e5,#7c3aed);font-size:2.2rem;color:#fff;font-weight:700">
                {{ strtoupper(substr($member->nama, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $member->nama }}</h5>
            <span class="badge mb-2" style="background:#4f46e5;font-size:.9rem">{{ $member->id_member }}</span>
            <p class="text-muted small mb-1"><i class="bi bi-envelope me-1"></i>{{ $member->email }}</p>
            <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $member->kota ?? 'Kota belum diisi' }}</p>

            <hr class="my-3">

            <div class="d-grid gap-2">
                <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit Member
                </a>
                <form action="{{ route('admin.members.destroy', $member) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus member {{ $member->nama }}? Aksi ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-trash me-1"></i>Hapus Member
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- â”€â”€â”€ Detail Data â”€â”€â”€ --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-info-circle me-2" style="color:#4f46e5"></i>Informasi Lengkap
            </div>
            <div class="card-body">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        <tr>
                            <td width="35%" class="text-muted fw-semibold">
                                <i class="bi bi-hash me-2"></i>ID Member
                            </td>
                            <td>
                                <span class="badge" style="background:#4f46e5;font-size:.9rem">{{ $member->id_member }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-person me-2"></i>Nama Lengkap
                            </td>
                            <td class="fw-semibold">{{ $member->nama }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-house me-2"></i>Alamat
                            </td>
                            <td>{{ $member->alamat ?? '<span class="text-muted fst-italic">Belum diisi</span>' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-geo-alt me-2"></i>Kota
                            </td>
                            <td>{{ $member->kota ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-mailbox me-2"></i>Kode Pos
                            </td>
                            <td>{{ $member->kodepos ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-envelope me-2"></i>Email
                            </td>
                            <td>
                                <a href="mailto:{{ $member->email }}" class="text-decoration-none">{{ $member->email }}</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-telephone me-2"></i>No. HP
                            </td>
                            <td>{{ $member->hp ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-calendar-plus me-2"></i>Terdaftar
                            </td>
                            <td>{{ $member->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">
                                <i class="bi bi-calendar-check me-2"></i>Diperbarui
                            </td>
                            <td>{{ $member->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
