<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SiuCommerce</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login-card {
            max-width: 420px;
            width: 100%;
            border-radius: 1rem;
        }
    </style>
</head>
<body class="p-3">
    <div class="card admin-login-card border-0 shadow-lg bg-white">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 mb-3" style="width: 52px; height: 52px;">
                    <i class="bi bi-shield-lock-fill fs-3"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">SiuCommerce Admin</h1>
                <p class="text-muted small mb-0">Acceso exclusivo para administradores</p>
            </div>

            <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@SiuCommerce.com" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Contraseña</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Mantener sesión</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Entrar al panel
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('store.home') }}" class="small text-muted text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Ir a la tienda pública
                </a>
            </div>
        </div>
    </div>
</body>
</html>
