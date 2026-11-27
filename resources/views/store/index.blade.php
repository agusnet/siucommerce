@extends('layouts.store')

@section('title', ($siteSettings['site_title'] ?? 'SiuCommerce') . ' - Tienda')

@section('content')
@if ($search === '' && !$categorySlug)
    <!-- Hero -->
    <section class="card shop-card bg-primary text-white border-0 mb-5 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            <div class="col-lg-8">
                <h1 class="display-6 fw-bold mb-3">{{ $siteSettings['hero_title'] }}</h1>
                @if (!empty($siteSettings['hero_description']))
                    <p class="lead opacity-75 mb-4">{{ $siteSettings['hero_description'] }}</p>
                @endif
                <div class="d-flex flex-wrap gap-2">
                    @if (!empty($siteSettings['hero_link_a_text']) && !empty($siteSettings['hero_link_a_url']))
                        <a href="{{ $siteSettings['hero_link_a_url'] }}" class="btn btn-light text-primary fw-semibold px-4">
                            {{ $siteSettings['hero_link_a_text'] }}
                        </a>
                    @endif
                    @if (!empty($siteSettings['hero_link_b_text']) && !empty($siteSettings['hero_link_b_url']))
                        <a href="{{ $siteSettings['hero_link_b_url'] }}" class="btn btn-outline-light fw-semibold px-4">
                            {{ $siteSettings['hero_link_b_text'] }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Productos destacados -->
    @if ($featuredProducts->isNotEmpty())
        <section class="mb-5">
            <h2 class="h4 fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-star-fill text-warning"></i>
                <span>Productos destacados</span>
            </h2>
            <div class="row g-4">
                @foreach ($featuredProducts as $product)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card shop-card bg-white h-100 d-flex flex-column">
                            <a href="{{ route('store.product', $product->slug) }}" class="product-img-box text-decoration-none position-relative">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <i class="bi bi-box-seam text-secondary fs-1"></i>
                                @endif
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                                    <i class="bi bi-star-fill"></i>
                                </span>
                            </a>

                            <div class="card-body d-flex flex-column">
                                <div class="small text-muted mb-1">{{ $product->category->name }}</div>
                                <h3 class="h6 fw-bold mb-2">
                                    <a href="{{ route('store.product', $product->slug) }}" class="text-dark text-decoration-none">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <div class="mt-auto">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="h5 fw-bold text-primary mb-0">${{ number_format((float) $product->price, 2) }}</span>
                                        <span class="badge {{ $product->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                            {{ $product->stock > 0 ? "Stock: {$product->stock}" : 'Agotado' }}
                                        </span>
                                    </div>

                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm w-100" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                            <i class="bi bi-cart-plus me-1"></i>Agregar al carrito
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endif

<div id="catalogo" class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('store.home', $search ? ['q' => $search] : []) }}"
           class="btn btn-sm {{ !$categorySlug ? 'btn-primary' : 'btn-outline-secondary' }}">
            Todas
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('store.home', array_filter(['category' => $category->slug, 'q' => $search])) }}"
               class="btn btn-sm {{ $categorySlug === $category->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if ($search !== '' || $categorySlug)
        <a href="{{ route('store.home') }}" class="btn btn-link btn-sm text-decoration-none">Limpiar filtros</a>
    @endif
</div>

@if ($products->isEmpty())
    <div class="card shop-card bg-white p-5 text-center text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        <p class="mb-0">No se encontraron productos.</p>
    </div>
@else
    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card shop-card bg-white h-100 d-flex flex-column">
                    <a href="{{ route('store.product', $product->slug) }}" class="product-img-box text-decoration-none">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <i class="bi bi-box-seam text-secondary fs-1"></i>
                        @endif
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted mb-1">{{ $product->category->name }}</div>
                        <h2 class="h6 fw-bold mb-2">
                            <a href="{{ route('store.product', $product->slug) }}" class="text-dark text-decoration-none">
                                {{ $product->name }}
                            </a>
                        </h2>
                        <div class="mt-auto">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="h5 fw-bold text-primary mb-0">${{ number_format((float) $product->price, 2) }}</span>
                                <span class="badge {{ $product->stock > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $product->stock > 0 ? "Stock: {$product->stock}" : 'Agotado' }}
                                </span>
                            </div>

                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm w-100" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                    <i class="bi bi-cart-plus me-1"></i>Agregar al carrito
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endif
@endsection
