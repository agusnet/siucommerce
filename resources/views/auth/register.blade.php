@extends('layouts.store')

@section('title', 'Crear cuenta - SiuCommerce')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-6">
        <div class="card shop-card bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-primary fs-1"></i>
                    <h1 class="h4 fw-bold mt-2 mb-1">Crear cuenta</h1>
                    <p class="text-muted small mb-0">Regístrate para realizar compras y consultar tus pedidos</p>
                </div>

                <form action="{{ route('register') }}" method="POST" novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label small fw-semibold">Nombre completo</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Correo electrónico</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Teléfono (opcional)</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-control">
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label small fw-semibold">Dirección de envío (opcional)</label>
                            <input type="text" name="address" id="address" value="{{ old('address') }}" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-semibold">Contraseña</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold mt-4">Registrarse</button>
                </form>

                <hr class="my-4">

                <p class="text-center small text-muted mb-0">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Inicia sesión</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
