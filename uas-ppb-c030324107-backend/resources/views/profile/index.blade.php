@extends('layouts.app')

@section('title', 'Profil Saya — ByteCamp')

@section('content')

<h1 class="page-title mb-4">
    <i class="bi bi-person-circle me-2" style="color:#4f46e5"></i>Profil Saya
</h1>

<div class="row g-4">

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         Kolom Kiri — Kartu Identitas
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    <div class="col-lg-4">

        {{-- Kartu Profil --}}
        <div class="card text-center p-4 mb-4">
            {{-- Avatar —inisial nama-- --}}
            <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                 style="width:96px;height:96px;
                        background:linear-gradient(135deg,#4f46e5,#7c3aed);
                        font-size:2.4rem;color:#fff;font-weight:700;
                        box-shadow:0 8px 20px rgba(79,70,229,.35)">
                {{ strtoupper(substr($member->nama, 0, 1)) }}
            </div>

            <h5 class="fw-bold mb-1">{{ $member->nama }}</h5>

            <span class="badge mb-2" style="background:#4f46e5;font-size:.85rem;letter-spacing:.04em">
                {{ $member->id_member }}
            </span>

            <p class="text-muted small mb-1">
                <i class="bi bi-envelope me-1"></i>{{ $member->email }}
            </p>
            <p class="text-muted small mb-0">
                <i class="bi bi-geo-alt me-1"></i>
                {{ $member->kota ?? 'Kota belum diisi' }}
                @if($member->kodepos)
                    Â· {{ $member->kodepos }}
                @endif
            </p>

            <hr class="my-3">

            <p class="text-muted" style="font-size:.75rem">
                <i class="bi bi-calendar-plus me-1"></i>
                Bergabung {{ $member->created_at->translatedFormat('d F Y') }}
            </p>
        </div>

        {{-- Info Singkat --}}
        <div class="card p-3">
            <p class="fw-semibold text-muted mb-2" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.08em">
                <i class="bi bi-info-circle me-1"></i>Ringkasan
            </p>
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-2 d-flex align-items-center justify-content-center"
                     style="width:32px;height:32px;background:#ede9fe">
                    <i class="bi bi-telephone" style="color:#4f46e5;font-size:.85rem"></i>
                </div>
                <div>
                    <div style="font-size:.7rem;color:#9ca3af">No. HP</div>
                    <div class="fw-semibold small">{{ $member->hp ?? '—' }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-2 d-flex align-items-center justify-content-center"
                     style="width:32px;height:32px;background:#dcfce7">
                    <i class="bi bi-house" style="color:#16a34a;font-size:.85rem"></i>
                </div>
                <div>
                    <div style="font-size:.7rem;color:#9ca3af">Alamat</div>
                    <div class="fw-semibold small">{{ $member->alamat ?? '—' }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-2 d-flex align-items-center justify-content-center"
                     style="width:32px;height:32px;background:#fef3c7">
                    <i class="bi bi-mailbox" style="color:#d97706;font-size:.85rem"></i>
                </div>
                <div>
                    <div style="font-size:.7rem;color:#9ca3af">Kode Pos</div>
                    <div class="fw-semibold small">{{ $member->kodepos ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         Kolom Kanan — Detail + Form Edit
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    <div class="col-lg-8">

        {{-- Flash Success --}}
        @if(session('success'))
            <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-4"
                 style="background:#f0fdf4;color:#166534">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Tab navigasi --}}
        <ul class="nav nav-tabs mb-0" id="profileTab" role="tablist" style="border-bottom:none">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold" id="detail-tab"
                        data-bs-toggle="tab" data-bs-target="#detailPane"
                        type="button" role="tab">
                    <i class="bi bi-card-list me-1"></i>Data Lengkap
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold @if($errors->any()) active @endif" id="edit-tab"
                        data-bs-toggle="tab" data-bs-target="#editPane"
                        type="button" role="tab">
                    <i class="bi bi-pencil me-1"></i>Edit Profil
                </button>
            </li>
        </ul>

        <div class="tab-content">

            {{-- â”€â”€â”€ TAB 1: Detail â”€â”€â”€ --}}
            <div class="tab-pane fade show @if(!$errors->any()) active @endif" id="detailPane" role="tabpanel">
                <div class="card" style="border-radius:0 12px 12px 12px">
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <tbody>
                                @php
                                    $fields = [
                                        ['icon'=>'bi-hash',      'label'=>'ID Member', 'value'=> null,              'badge'=> $member->id_member],
                                        ['icon'=>'bi-person',    'label'=>'Nama',      'value'=> $member->nama],
                                        ['icon'=>'bi-house',     'label'=>'Alamat',    'value'=> $member->alamat    ?? '—'],
                                        ['icon'=>'bi-geo-alt',   'label'=>'Kota',      'value'=> $member->kota      ?? '—'],
                                        ['icon'=>'bi-mailbox',   'label'=>'Kode Pos',  'value'=> $member->kodepos   ?? '—'],
                                        ['icon'=>'bi-envelope',  'label'=>'Email',     'value'=> $member->email],
                                        ['icon'=>'bi-telephone', 'label'=>'No. HP',    'value'=> $member->hp        ?? '—'],
                                    ];
                                @endphp

                                @foreach($fields as $f)
                                <tr>
                                    <td class="ps-4 py-3" width="35%">
                                        <span class="text-muted fw-semibold d-flex align-items-center gap-2">
                                            <i class="bi {{ $f['icon'] }}" style="color:#4f46e5"></i>
                                            {{ $f['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @if(isset($f['badge']))
                                            <span class="badge" style="background:#4f46e5;font-size:.85rem">{{ $f['badge'] }}</span>
                                        @else
                                            <span class="{{ $f['label'] === 'Nama' ? 'fw-semibold' : '' }}">{{ $f['value'] }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach

                                <tr>
                                    <td class="ps-4 py-3 text-muted fw-semibold">
                                        <i class="bi bi-calendar-plus me-2" style="color:#4f46e5"></i>Bergabung
                                    </td>
                                    <td class="py-3">{{ $member->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white py-3 px-4">
                        <button class="btn btn-primary btn-sm" id="goEditBtn">
                            <i class="bi bi-pencil me-1"></i>Edit Profil Saya
                        </button>
                    </div>
                </div>
            </div>

            {{-- â”€â”€â”€ TAB 2: Form Edit â”€â”€â”€ --}}
            <div class="tab-pane fade @if($errors->any()) show active @endif" id="editPane" role="tabpanel">
                <div class="card" style="border-radius:0 12px 12px 12px">
                    <div class="card-body p-4">

                        <form action="{{ route('profile.update') }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')

                            {{-- Nama --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama"
                                       value="{{ old('nama', $member->nama) }}"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Nama lengkap Anda">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Alamat --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Alamat</label>
                                <textarea name="alamat" rows="2"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          placeholder="Alamat lengkap Anda">{{ old('alamat', $member->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kota & Kodepos --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold">Kota</label>
                                    <input type="text" name="kota"
                                           value="{{ old('kota', $member->kota) }}"
                                           class="form-control @error('kota') is-invalid @enderror"
                                           placeholder="Nama kota">
                                    @error('kota')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">Kode Pos</label>
                                    <input type="text" name="kodepos"
                                           value="{{ old('kodepos', $member->kodepos) }}"
                                           class="form-control @error('kodepos') is-invalid @enderror"
                                           placeholder="12345" maxlength="10">
                                    @error('kodepos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- HP --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. HP</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="hp"
                                           value="{{ old('hp', $member->hp) }}"
                                           class="form-control @error('hp') is-invalid @enderror"
                                           placeholder="08xxxxxxxxxx" maxlength="15">
                                </div>
                                @error('hp')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email (readonly) --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" value="{{ $member->email }}"
                                           class="form-control bg-light" disabled>
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-lock-fill text-muted" title="Email tidak dapat diubah"></i>
                                    </span>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>Email tidak dapat diubah.
                                    Hubungi admin untuk mengubah email.
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                                </button>
                                <button type="button" class="btn btn-outline-secondary px-4"
                                        id="cancelEditBtn">
                                    Batal
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>{{-- end tab edit --}}

        </div>{{-- end tab-content --}}
    </div>{{-- end col kanan --}}

</div>{{-- end row --}}
@endsection

@push('scripts')
<script>
    // Tombol "Edit Profil Saya" di tab detail â†’ pindah ke tab edit
    document.getElementById('goEditBtn')?.addEventListener('click', function () {
        bootstrap.Tab.getOrCreateInstance(document.getElementById('edit-tab')).show();
    });

    // Tombol "Batal" di tab edit â†’ kembali ke tab detail
    document.getElementById('cancelEditBtn')?.addEventListener('click', function () {
        bootstrap.Tab.getOrCreateInstance(document.getElementById('detail-tab')).show();
    });
</script>
@endpush
