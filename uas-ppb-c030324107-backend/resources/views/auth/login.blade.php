<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — ByteCamp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1e2e 0%, #2d2d44 50%, #1a1a2e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #fff;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(79,70,229,0.4);
        }

        .auth-title { color: #fff; font-weight: 700; font-size: 1.5rem; }
        .auth-subtitle { color: #a0aec0; font-size: .9rem; }

        .form-label { color: #cbd5e0; font-size: .85rem; font-weight: 500; }

        .form-control {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            color: #fff;
            padding: 12px 16px;
            transition: all .2s;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.1);
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.25);
            color: #fff;
        }
        .form-control::placeholder { color: #718096; }
        .form-control.is-invalid { border-color: #fc8181; }
        .invalid-feedback { color: #fc8181; }

        .input-group-text {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-right: none;
            color: #a0aec0;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }
        .input-group .form-control:focus + .input-group-text,
        .input-group-text + .form-control:focus { border-color: #4f46e5; }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            width: 100%;
            transition: all .2s;
            box-shadow: 0 4px 15px rgba(79,70,229,0.35);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79,70,229,0.5);
            color: #fff;
        }

        .divider { border-color: rgba(255,255,255,0.1); }
        .register-link { color: #a0aec0; font-size: .88rem; }
        .register-link a { color: #818cf8; text-decoration: none; font-weight: 600; }
        .register-link a:hover { color: #a5b4fc; }

        .toggle-pw { cursor: pointer; background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12); border-left: none; color: #a0aec0; border-radius: 0 10px 10px 0; }
        .toggle-pw:hover { color: #fff; }
    </style>
</head>
<body>
<div class="auth-card">

    {{-- Brand --}}
    <div class="text-center mb-4">
        <div class="brand-icon"><i class="bi bi-code-slash"></i></div>
        <h1 class="auth-title">ByteCamp</h1>
        <p class="auth-subtitle">Pemrograman Â· Masuk ke akun Anda</p>
    </div>

    {{-- Flash error --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 py-2 mb-3" style="background:rgba(16,185,129,.15);color:#6ee7b7;font-size:.85rem;">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Form Login --}}
    <form action="{{ route('login') }}" method="POST" novalidate>
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="contoh@email.com" autocomplete="email" autofocus>
            </div>
            @error('email')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password">
                <button class="btn toggle-pw" type="button" onclick="togglePw()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="mb-4 form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember" style="background:transparent;border-color:rgba(255,255,255,.2)">
            <label class="form-check-label" style="color:#a0aec0;font-size:.85rem;" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <hr class="divider my-4">

    <p class="register-link text-center mb-0">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePw() {
        const pw = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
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
