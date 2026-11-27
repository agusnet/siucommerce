@extends('layouts.store')

@section('title', 'Pedido ' . $order->order_number . ' - SiuCommerce')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 fw-bold mb-0">Pedido {{ $order->order_number }}</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Volver a mis pedidos</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shop-card bg-white p-4">
            <h2 class="h5 fw-bold mb-3">Productos</h2>
            <table class="table align-middle mb-0">
                <thead class="small text-muted text-uppercase">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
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
        <div class="card shop-card bg-white p-4">
            <h2 class="h5 fw-bold mb-3">Detalles</h2>
            <p class="small mb-2"><strong>Estado:</strong> {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</p>
            <p class="small mb-2"><strong>Envío:</strong> {{ $order->shippingMethod->name }} (${{ number_format((float) $order->shipping_cost, 2) }})</p>
            <p class="small mb-2"><strong>Pago:</strong> {{ $order->paymentMethod->name }}</p>
            <p class="small mb-3"><strong>Dirección:</strong> {{ $order->shipping_address }}</p>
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
