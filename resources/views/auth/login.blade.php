<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lawang Medika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            max-width: 420px;
            width: 100%;
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h1 {
            font-size: 2.5rem;
            color: white;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .login-header p {
            color: #e7f1ff;
            font-size: 1.1rem;
        }
        .login-card {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        .login-card-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            padding: 25px;
            border: none;
        }
        .login-card-header h2 {
            color: white;
            font-weight: bold;
            margin: 0;
            font-size: 1.8rem;
        }
        .login-card-body {
            padding: 30px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control {
            border: 2px solid #e0e0e0;
            padding: 10px 15px;
            font-size: 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        .form-check-input {
            border: 2px solid #e0e0e0;
        }
        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-login {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border: none;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #0a58ca 0%, #0845b8 100%);
            transform: scale(1.02);
            color: white;
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }
        .divider span {
            padding: 0 10px;
            color: #999;
            font-size: 0.9rem;
        }
        .login-footer {
            text-align: center;
            margin-top: 25px;
        }
        .login-footer p {
            color: #666;
            font-size: 0.95rem;
        }
        .login-footer a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
        }
        .footer-text {
            text-align: center;
            color: white;
            margin-top: 30px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="login-container">
    <!-- Logo/Header -->
    <div class="login-header">
        <h1>Lawang Medika</h1>
        <p>Sistem Manajemen Apotek</p>
    </div>

    <!-- Login Card -->
    <div class="card login-card">
        <div class="card-header login-card-header">
            <h2 class="text-center">Masuk</h2>
        </div>

        <div class="card-body login-card-body">
            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <!-- Email Field -->
                <div class="mb-4">
                    <label for="email" class="form-label">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Masukkan email Anda"
                        required
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="mb-4">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password Anda"
                        required
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-4 form-check">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="form-check-input"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label for="remember" class="form-check-label">
                        Ingat saya
                    </label>
                </div>

                <!-- Login Button -->
                <button type="submit" class="btn btn-login w-100">
                    Masuk
                </button>

                <!-- Divider -->
                <div class="divider">
                    <span>atau</span>
                </div>

                <!-- Register Link -->
                <div class="login-footer">
                    <p>
                        Belum punya akun?
                        <a href="">
                            Daftar di sini
                        </a>
                    </p>
                </div>

                <!-- Forgot Password Link -->
                <div class="text-center mt-3">
                    @if (Route::has('password.request'))
                        <a href="" class="text-muted text-decoration-none" style="font-size: 0.9rem;">
                            Lupa password?
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-text">
        <p>© 2026 Lawang Medika. Semua hak cipta dilindungi.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
