<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — ByteCamp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1e2e 0%, #2d2d44 50%, #1a1a2e 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 30px 16px;
        }

        .auth-card {
            width: 100%; max-width: 520px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .brand-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: #fff;
            margin: 0 auto 16px;
            box-shadow: 0 8px 20px rgba(79,70,229,0.4);
        }

        .auth-title { color: #fff; font-weight: 700; font-size: 1.4rem; }
        .auth-subtitle { color: #a0aec0; font-size: .88rem; }
        .section-label { color: #818cf8; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; margin-bottom: 12px; }
        .form-label { color: #cbd5e0; font-size: .83rem; font-weight: 500; margin-bottom: 4px; }

        .form-control {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            color: #fff;
            padding: 11px 14px;
            font-size: .9rem;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.1);
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.2);
            color: #fff;
        }
        .form-control::placeholder { color: #718096; }
        .form-control.is-invalid { border-color: #fc8181; }
        .invalid-feedback { color: #fc8181; font-size: .8rem; }

        .input-group-text {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-right: none;
            color: #a0aec0;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }

        .section-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin: 20px 0 16px;
        }

        .btn-register {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none; border-radius: 10px;
            padding: 13px; font-weight: 600;
            font-size: 1rem; color: #fff; width: 100%;
            transition: all .2s;
            box-shadow: 0 4px 15px rgba(79,70,229,0.35);
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(79,70,229,0.5); color: #fff; }

        .login-link { color: #a0aec0; font-size: .88rem; }
        .login-link a { color: #818cf8; text-decoration: none; font-weight: 600; }
        .login-link a:hover { color: #a5b4fc; }

        .toggle-pw { cursor: pointer; background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12); border-left: none; color: #a0aec0; border-radius: 0 10px 10px 0; }
        .toggle-pw:hover { color: #fff; }
    </style>
</head>
<body>
<div class="auth-card">

    {{-- Brand --}}
    <div class="text-center mb-4">
        <div class="brand-icon"><i class="bi bi-person-plus"></i></div>
        <h1 class="auth-title">Daftar Member</h1>
        <p class="auth-subtitle">ByteCamp</p>
    </div>

    {{-- Form Register --}}
    <form action="{{ route('register') }}" method="POST" novalidate>
        @csrf

        {{-- â”€â”€ Data Diri â”€â”€ --}}
        <p class="section-label"><i class="bi bi-person me-1"></i>Data Diri</p>

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                   class="form-control @error('nama') is-invalid @enderror"
                   placeholder="Nama lengkap Anda" autofocus>
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="2"
                      class="form-control @error('alamat') is-invalid @enderror"
                      placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Kota & Kodepos --}}
        <div class="row g-2 mb-3">
            <div class="col-7">
                <label class="form-label">Kota</label>
                <input type="text" name="kota" value="{{ old('kota') }}"
                       class="form-control @error('kota') is-invalid @enderror"
                       placeholder="Nama kota">
                @error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-5">
                <label class="form-label">Kode Pos</label>
                <input type="text" name="kodepos" value="{{ old('kodepos') }}"
                       class="form-control @error('kodepos') is-invalid @enderror"
                       placeholder="12345" maxlength="10">
                @error('kodepos')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- No. HP --}}
        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <input type="text" name="hp" value="{{ old('hp') }}"
                       class="form-control @error('hp') is-invalid @enderror"
                       placeholder="08xxxxxxxxxx">
            </div>
            @error('hp')<div class="invalid-feedback d-block mt-1">{{ $message }}</div>@enderror
        </div>

        <hr class="section-divider">

        {{-- â”€â”€ Akun â”€â”€ --}}
        <p class="section-label"><i class="bi bi-shield-lock me-1"></i>Akun</p>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="contoh@email.com">
            </div>
            @error('email')<div class="invalid-feedback d-block mt-1">{{ $message }}</div>@enderror
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label">Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 6 karakter">
                <button class="btn toggle-pw" type="button" onclick="togglePw('password','eye1')">
                    <i class="bi bi-eye" id="eye1"></i>
                </button>
            </div>
            @error('password')<div class="invalid-feedback d-block mt-1">{{ $message }}</div>@enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-4">
            <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password_confirmation" id="password2"
                       class="form-control"
                       placeholder="Ulangi password">
                <button class="btn toggle-pw" type="button" onclick="togglePw('password2','eye2')">
                    <i class="bi bi-eye" id="eye2"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-register">
            <i class="bi bi-person-check me-2"></i>Daftar Sekarang
        </button>
    </form>

    <hr style="border-color:rgba(255,255,255,.08)" class="my-4">
    <p class="login-link text-center mb-0">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePw(inputId, iconId) {
        const pw   = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (pw.type === 'password') {
            pw.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pw.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
</body>
</html>
