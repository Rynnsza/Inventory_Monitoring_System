<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RIMS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="auth-wrapper">
    <div class="auth-container">
        <div class="glass-card auth-card">
            <div class="auth-header">
                <div class="brand-section">
                    <div class="brand-logo">R</div>
                    <span class="brand-name">RIMS</span>
                </div>
                <h2>Selamat Datang</h2>
                <p>Silakan masuk ke akun Anda untuk memantau inventaris.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p style="margin: 0;">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@gmail.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <div class="flex-between" style="margin-bottom: 0.5rem;">
                        <label for="password" class="form-label" style="margin-bottom: 0;">Kata Sandi</label>
                    </div>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group flex-align-center" style="margin-bottom: 1.5rem;">
                    <input type="checkbox" id="remember" name="remember" style="cursor: pointer; width: 16px; height: 16px; accent-color: var(--color-primary);">
                    <label for="remember" style="font-size: 0.85rem; color: var(--color-text-body); cursor: pointer; user-select: none;">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk Sekarang</button>
            </form>
        </div>
        
        <div class="auth-footer">
            Belum memiliki akun? <a href="{{ route('register') }}">Daftar Baru</a>
        </div>
    </div>
</body>
</html>
