<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIAP-DPRD</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
            padding: 1rem;
        }
        .login-card {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
        }
        .login-header { text-align: center; margin-bottom: 2rem; }
        .login-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem; font-weight: 900; color: white;
        }
        .login-header h1 { font-size: 1.5rem; font-weight: 800; color: #1e293b; }
        .login-header p { color: #64748b; font-size: 0.85rem; margin-top: 0.35rem; }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; }
        .form-input {
            width: 100%; padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb; border-radius: 12px;
            font-size: 0.95rem; font-family: inherit;
            transition: all 0.2s;
        }
        .form-input:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .remember { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem; }
        .remember input { accent-color: #2563eb; }
        .remember label { font-size: 0.85rem; color: #64748b; }
        .btn-login {
            width: 100%; padding: 0.85rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white; border: none; border-radius: 12px;
            font-size: 1rem; font-weight: 700; cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(37,99,235,0.4); }
        .back-link {
            display: block; text-align: center; margin-top: 1.5rem;
            color: #64748b; text-decoration: none; font-size: 0.85rem;
        }
        .back-link:hover { color: #2563eb; }
        .alert {
            padding: 0.85rem 1rem; border-radius: 10px; font-size: 0.85rem;
            margin-bottom: 1.25rem; background: #fee2e2; color: #991b1b;
            border: 1px solid #fecaca;
        }
        .demo-box {
            margin-top: 1.5rem; padding: 1rem;
            background: #f8fafc; border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .demo-box h4 { font-size: 0.8rem; color: #64748b; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 1px; }
        .demo-item { font-size: 0.78rem; color: #475569; padding: 0.25rem 0; }
        .demo-item strong { color: #1e293b; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon">SIAP</div>
            <h1>Login SIAP-DPRD</h1>
            <p>Masuk ke portal Anda</p>
        </div>

        @if(session('error'))
            <div class="alert">❌ {{ session('error') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
            </div>
            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <a href="{{ route('beranda') }}" class="back-link">← Kembali ke Beranda</a>

        <!-- <div class="demo-box">
            <h4>Akun Demo</h4>
            <div class="demo-item"><strong>Admin:</strong> admin / admin123</div>
            <div class="demo-item"><strong>Staf:</strong> staf1 / staf123</div>
            <div class="demo-item"><strong>Anggota:</strong> (lihat di admin panel)</div>
        </div> -->
    </div>
</body>
</html>
