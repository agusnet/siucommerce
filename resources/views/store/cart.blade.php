@extends('layouts.store')

@section('title', 'Carrito - SiuCommerce')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-cart3 text-primary me-2"></i>Tu carrito</h1>
    @if (!empty($items))
        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Vaciar carrito</button>
        </form>
    @endif
</div>

@if (empty($items))
    <div class="card shop-card bg-white p-5 text-center text-muted">
        <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
        <p class="mb-3">Tu carrito está vacío.</p>
        <div>
            <a href="{{ route('store.home') }}" class="btn btn-primary">Ver productos</a>
        </div>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shop-card bg-white p-3">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="small text-muted text-uppercase">
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th style="width: 150px;">Cantidad</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item['product']->name }}</td>
                                    <td>${{ number_format((float) $item['product']->price, 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" class="form-control form-control-sm">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-repeat"></i></button>
                                        </form>
                                    </td>
                                    <td class="text-end fw-bold">${{ number_format($item['subtotal'], 2) }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shop-card bg-white p-4">
                <h2 class="h5 fw-bold mb-3">Resumen</h2>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold h5 mb-0 text-primary">${{ number_format($subtotal, 2) }}</span>
                </div>
                <p class="small text-muted mb-4">El costo de envío se calcula en el siguiente paso.</p>

                @auth
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 fw-semibold">
                        Proceder al pago <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100 fw-semibold mb-2">
                        Inicia sesión para comprar
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 btn-sm">
                        Crear cuenta nueva
                    </a>
                @endauth
            </div>
        </div>
    </div>
@endif
@endsection
