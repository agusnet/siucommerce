@extends('layouts.store')

@section('title', 'Iniciar sesión - SiuCommerce')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card shop-card bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-person-lock text-primary fs-1"></i>
                    <h1 class="h4 fw-bold mt-2 mb-1">Iniciar sesión</h1>
                    <p class="text-muted small mb-0">Accede a tu cuenta de SiuCommerce</p>
                </div>

                <form action="{{ route('login') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Recuérdame</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Entrar</button>
                </form>

                <hr class="my-4">

                <p class="text-center small text-muted mb-0">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Regístrate aquí</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
