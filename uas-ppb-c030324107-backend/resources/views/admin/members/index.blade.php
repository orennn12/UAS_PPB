@extends('layouts.app')

@section('title', 'Data Member — ByteCamp')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title"><i class="bi bi-people me-2" style="color:#4f46e5"></i>Data Member</h1>
    <a href="{{ route('admin.members.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Tambah Member
    </a>
</div>

<div class="card">
    <div class="card-header py-3 d-flex align-items-center gap-2">
        <i class="bi bi-table" style="color:#4f46e5"></i>
        <span>Daftar Semua Member</span>
        <span class="badge bg-secondary ms-auto">{{ $members->count() }} member</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID Member</th>
                        <th>Nama</th>
                        <th>Kota</th>
                        <th>Email</th>
                        <th>HP</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    <tr>
                        <td class="ps-4">
                            <span class="badge" style="background:#4f46e5;font-size:.85rem">{{ $member->id_member }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $member->nama }}</div>
                            <div class="text-muted small">{{ $member->alamat ?? '-' }}</div>
                        </td>
                        <td>{{ $member->kota ?? '-' }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->hp ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm btn-outline-info me-1" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus member {{ $member->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada data member.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
