<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK ELECTRE</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f9fd;
            /* Pola Polkadot Simbol Matematika & Aritmatika menggunakan SVG Seamless */
            background-image: url("data:image/svg+xml,%3Csvg width='120' height='120' viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%236c9bcf' fill-opacity='0.16' font-family='monospace' font-weight='bold' font-size='16'%3E%3Ctext x='15' y='28'%3E%2B%3C/text%3E%3Ctext x='75' y='25'%3E%E2%88%91%3C/text%3E%3Ctext x='45' y='58'%3E%C3%97%3C/text%3E%3Ctext x='100' y='62'%3E%C3%B7%3C/text%3E%3Ctext x='18' y='92'%3E%E2%88%9A%3C/text%3E%3Ctext x='72' y='96'%3E%3D%3C/text%3E%3Ccircle cx='48' cy='20' r='2'/%3E%3Ccircle cx='105' cy='95' r='2'/%3E%3Ccircle cx='15' cy='60' r='2'/%3E%3C/g%3E%3C/svg%3E");
            color: #445566;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Efek Cahaya Lembut di Sudut Layar */
        body::before, body::after {
            content: '';
            position: fixed;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(151, 215, 255, 0.28) 0%, rgba(244, 249, 253, 0) 70%);
            z-index: -1;
            pointer-events: none;
        }
        body::before {
            top: -100px;
            left: -100px;
        }
        body::after {
            bottom: -100px;
            right: -100px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid #e3f2fd;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(108, 155, 207, 0.16);
            width: 100%;
            max-width: 430px;
            padding: 40px 36px;
            transition: transform 0.3s ease;
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #6c9bcf 0%, #97D7FF 100%);
            color: #ffffff;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 8px 20px rgba(108, 155, 207, 0.3);
            margin-bottom: 18px;
        }

        .form-label {
            font-size: 0.88rem;
            font-weight: 600;
            color: #445566;
            margin-bottom: 6px;
        }

        .input-group-custom {
            background-color: #f4f9fd;
            border: 1.5px solid #e3f2fd;
            border-radius: 12px;
            transition: all 0.2s ease-in-out;
            overflow: hidden;
        }

        .input-group-custom:focus-within {
            background-color: #ffffff;
            border-color: #6c9bcf;
            box-shadow: 0 0 0 4px rgba(108, 155, 207, 0.12);
        }

        .input-group-custom .input-group-text {
            background: transparent;
            border: none;
            color: #6c9bcf;
            padding-left: 16px;
            padding-right: 10px;
        }

        .input-group-custom .form-control {
            background: transparent;
            border: none;
            color: #445566;
            font-size: 0.95rem;
            padding: 12px 14px 12px 4px;
            box-shadow: none !important;
        }

        .input-group-custom .form-control::placeholder {
            color: #94a3b8;
        }

        .btn-toggle-pass {
            background: transparent;
            border: none;
            color: #94a3b8;
            padding-right: 16px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .btn-toggle-pass:hover {
            color: #6c9bcf;
        }

        .btn-login {
            background: linear-gradient(135deg, #6c9bcf 0%, #5889c2 100%);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-weight: 600;
            font-size: 1rem;
            padding: 13px;
            box-shadow: 0 6px 18px rgba(108, 155, 207, 0.35);
            transition: all 0.25s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(108, 155, 207, 0.45);
            background: linear-gradient(135deg, #5d8ec4 0%, #4a7bb5 100%);
            color: #ffffff;
        }

        .btn-login:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Header Brand -->
        <div class="text-center mb-4">
            <div class="brand-icon">
                <i class="bi bi-calculator-fill"></i>
            </div>
            <h4 class="fw-bold mb-1" style="color: #445566;">SPK <span style="color: #6c9bcf;">ELECTRE</span></h4>
            <p class="text-muted small mb-0">Silakan masuk ke akun Anda untuk melanjutkan</p>
        </div>

        <!-- Pesan Error Validasi / Login Gagal -->
        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small mb-3 shadow-sm" style="background-color: #fff2f2; color: #dc3545;">
                <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small mb-3 shadow-sm" style="background-color: #fff2f2; color: #dc3545;">
                <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ url('/login') }}" method="POST" id="loginForm">
            @csrf

            <!-- Input Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <div class="input-group input-group-custom">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email"
                           class="form-control"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           required
                           autofocus>
                </div>
            </div>

            <!-- Input Password + Tombol Intip -->
            <div class="mb-4">
                <label for="password" class="form-label">Kata Sandi</label>
                <div class="input-group input-group-custom">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           placeholder="Masukkan kata sandi"
                           required>
                    <button type="button" class="btn-toggle-pass" id="togglePassword" title="Lihat/Sembunyikan Sandi">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-login w-100 d-flex align-items-center justify-content-center gap-2" id="btnSubmit">
                <span>Masuk Sekarang</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <!-- Footer Card -->
        <div class="text-center mt-4 pt-3 border-top" style="border-color: #f0f6fc !important;">
            <small class="text-muted" style="font-size: 0.78rem;">
                Sistem Pendukung Keputusan &bull; Metode ELECTRE
            </small>
        </div>
    </div>

    <script>
        // Fitur Show/Hide Password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });

        // Efek Loading pada Tombol saat Submit
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('btnSubmit');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
        });
    </script>
</body>
</html>