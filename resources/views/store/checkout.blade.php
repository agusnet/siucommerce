@extends('layouts.store')

@section('title', 'Finalizar compra - SiuCommerce')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="bi bi-bag-check text-primary me-2"></i>Finalizar compra</h1>

<form action="{{ route('checkout.store') }}" method="POST" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shop-card bg-white p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Datos de envío</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nombre completo</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" class="form-control @error('customer_name') is-invalid @enderror" required>
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Correo electrónico</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email', $user->email) }}" class="form-control @error('customer_email') is-invalid @enderror" required>
                        @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Teléfono</label>
                        <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" class="form-control @error('customer_phone') is-invalid @enderror" required>
                        @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Dirección de envío</label>
                        <input type="text" name="shipping_address" value="{{ old('shipping_address', $user->address) }}" class="form-control @error('shipping_address') is-invalid @enderror" required>
                        @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card shop-card bg-white p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Método de envío</h2>
                @error('shipping_method_id')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <div class="d-flex flex-column gap-2">
                    @foreach ($shippingMethods as $method)
                        <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center" style="cursor: pointer;">
                            <div class="form-check mb-0">
                                <input class="form-check-input shipping-radio" type="radio" name="shipping_method_id" value="{{ $method->id }}" data-cost="{{ (float) $method->cost }}" {{ old('shipping_method_id', $shippingMethods->first()?->id) == $method->id ? 'checked' : '' }}>
                                <span class="form-check-label fw-semibold">{{ $method->name }}</span>
                                @if ($method->description)
                                    <div class="small text-muted">{{ $method->description }}</div>
                                @endif
                            </div>
                            <span class="fw-bold">${{ number_format((float) $method->cost, 2) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card shop-card bg-white p-4">
                <h2 class="h5 fw-bold mb-3">Método de pago</h2>
                @error('payment_method_id')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <div class="d-flex flex-column gap-2">
                    @foreach ($paymentMethods as $method)
                        <label class="border rounded-3 p-3" style="cursor: pointer;">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="radio" name="payment_method_id" value="{{ $method->id }}" {{ old('payment_method_id', $paymentMethods->first()?->id) == $method->id ? 'checked' : '' }}>
                                <span class="form-check-label fw-semibold">{{ $method->name }}</span>
                                @if ($method->description)
                                    <div class="small text-muted">{{ $method->description }}</div>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shop-card bg-white p-4">
                <h2 class="h5 fw-bold mb-3">Resumen del pedido</h2>
                <ul class="list-group list-group-flush mb-3">
                    @foreach ($items as $item)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-medium">{{ $item['product']->name }}</div>
                                <small class="text-muted">Cantidad: {{ $item['quantity'] }}</small>
                            </div>
                            <span class="fw-semibold">${{ number_format($item['subtotal'], 2) }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-muted">Envío</span>
                    <span id="shippingDisplay">$0.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between h5 fw-bold mb-4">
                    <span>Total</span>
                    <span class="text-primary" id="totalDisplay">${{ number_format($subtotal, 2) }}</span>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    Confirmar pedido
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const subtotal = {{ json_encode($subtotal) }};
    const shippingDisplay = document.getElementById('shippingDisplay');
    const totalDisplay = document.getElementById('totalDisplay');

    function updateTotals() {
        const checked = document.querySelector('.shipping-radio:checked');
        const cost = checked ? parseFloat(checked.dataset.cost) : 0;
        shippingDisplay.textContent = '$' + cost.toFixed(2);
        totalDisplay.textContent = '$' + (subtotal + cost).toFixed(2);
    }

    document.querySelectorAll('.shipping-radio').forEach(r => r.addEventListener('change', updateTotals));
    updateTotals();
</script>
@endpush
