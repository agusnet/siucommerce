@extends('layouts.admin')

@section('title', 'Pedido ' . $order->order_number . ' - SiuCommerce Admin')
@section('page_title', 'Detalle de pedido')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Pedido {{ $order->order_number }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="ms-card p-4">
            <h2 class="h5 fw-bold mb-3">Productos</h2>
            <table class="table align-middle mb-0">
                <thead class="small text-muted text-uppercase">
                    <tr>
                        <th>Producto</th>
                        <th>Precio unitario</th>
                        <th>Cantidad</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="fw-medium">{{ $item->product_name }}</td>
                            <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end fw-bold">${{ number_format((float) $item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ms-card p-4 mb-4">
            <h2 class="h5 fw-bold mb-3">Estado del pedido</h2>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" class="form-select mb-3">
                    @foreach (\App\Models\Order::STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">Actualizar estado</button>
            </form>
        </div>

        <div class="ms-card p-4">
            <h2 class="h5 fw-bold mb-3">Cliente y resumen</h2>
            <p class="small mb-1"><strong>Nombre:</strong> {{ $order->customer_name }}</p>
            <p class="small mb-1"><strong>Correo:</strong> {{ $order->customer_email }}</p>
            <p class="small mb-1"><strong>Teléfono:</strong> {{ $order->customer_phone }}</p>
            <p class="small mb-2"><strong>Dirección:</strong> {{ $order->shipping_address }}</p>
            <p class="small mb-1"><strong>Pago:</strong> {{ $order->paymentMethod->name }}</p>
            <p class="small mb-3"><strong>Envío:</strong> {{ $order->shippingMethod->name }}</p>
            <hr>
            <div class="d-flex justify-content-between small mb-1">
                <span>Subtotal</span>
                <span>${{ number_format((float) $order->subtotal, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span>Envío</span>
                <span>${{ number_format((float) $order->shipping_cost, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between h5 fw-bold mb-0">
                <span>Total</span>
                <span class="text-primary">${{ number_format((float) $order->total, 2) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
