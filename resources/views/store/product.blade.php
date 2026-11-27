@extends('layouts.store')

@section('title', $product->name . ' - SiuCommerce')

@section('content')
<div class="mb-3">
    <a href="{{ route('store.home') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Volver al catálogo
    </a>
</div>

<div class="card shop-card bg-white p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 340px;">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                @else
                    <i class="bi bi-box-seam text-secondary" style="font-size: 4rem;"></i>
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <span class="badge bg-secondary-subtle text-secondary mb-2">{{ $product->category->name }}</span>
            <h1 class="h3 fw-bold mb-2">{{ $product->name }}</h1>
            <div class="h3 fw-bold text-primary mb-3">${{ number_format((float) $product->price, 2) }}</div>

            <p class="text-muted mb-4">{{ $product->description ?: 'Sin descripción.' }}</p>

            <div class="mb-4">
                <span class="badge {{ $product->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                    {{ $product->stock > 0 ? "Disponible ({$product->stock} en stock)" : 'Agotado' }}
                </span>
            </div>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-2 align-items-center" style="max-width: 320px;">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" class="form-control" style="width: 90px;" {{ $product->stock < 1 ? 'disabled' : '' }}>
                <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold" {{ $product->stock < 1 ? 'disabled' : '' }}>
                    <i class="bi bi-cart-plus me-2"></i>Agregar al carrito
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
