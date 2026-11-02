<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Skillo Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #312e81 0%, #1e1b4b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card { border-radius: 16px; overflow: hidden; }
        .login-header { background: #4f46e5; }
        .btn-login { background: #4f46e5; border: none; }
        .btn-login:hover { background: #4338ca; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 .25rem rgba(79,70,229,.2); }
        .akun-info { background: #f8fafc; border-radius: 8px; border-left: 4px solid #4f46e5; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-9 col-md-7 col-lg-5">
            <div class="card shadow-lg login-card border-0">
                <!-- Header -->
                <div class="login-header p-5 text-center text-white">
                    <i class="bi bi-mortarboard-fill" style="font-size: 2.5rem;"></i>
                    <h4 class="fw-extrabold mt-2 mb-0">SKILLO ACADEMY</h4>
                    <p class="text-indigo-100 mt-1 mb-0 opacity-75 small">Portal Staff — Sistem Informasi Akademik</p>
                </div>

                <!-- Body -->
                <div class="card-body p-4 p-md-5">
                    @if($errors->any())
                        <div class="alert alert-danger d-flex align-items-center mb-4 py-2" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>{{ $errors->first() }}</div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center mb-4 py-2">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email" class="form-control border-start-0 bg-light"
                                       value="{{ old('email') }}" required autofocus placeholder="nama@skillo.id">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" id="passwordInput"
                                       class="form-control border-start-0 border-end-0 bg-light"
                                       required placeholder="••••••••">
                                <button class="input-group-text bg-light border-start-0" type="button"
                                        onclick="togglePassword()">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login btn-primary w-100 fw-semibold py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                        </button>
                    </form>

                    <!-- Info akun default -->
                    <div class="akun-info p-3 mt-4">
                        <p class="fw-bold mb-1 small">Akun Demo:</p>
                        <p class="mb-1 small"><strong>Admin:</strong> admin@skillo.id</p>
                        <p class="mb-1 small"><strong>Guru:</strong> guru@skillo.id</p>
                        <p class="mb-0 small text-muted">Password: <code>password123</code></p>
                    </div>
                </div>
            </div>

            <p class="text-center text-white opacity-50 small mt-4">
                &copy; {{ date('Y') }} PT Skillo Logic Indonesia. All rights reserved.
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
</script>
</body>
</html>
