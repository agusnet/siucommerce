@extends('layouts.admin')

@section('title', 'Pedidos - SiuCommerce Admin')
@section('page_title', 'Pedidos')

@section('content')
<h1 class="h3 fw-bold mb-4">Pedidos</h1>

<div class="ms-card p-3 mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Buscar por # pedido, cliente o correo...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">Todos los estados</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filtrar</button>
            @if ($search || $status)
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
            @endif
        </div>
    </form>
</div>

<div class="ms-card p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-muted text-uppercase">
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Pago</th>
                    <th>Envío</th>
                    <th>Estado</th>
                    <th class="text-end">Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_number }}</td>
                        <td>
                            <div class="fw-medium">{{ $order->customer_name }}</div>
                            <div class="small text-muted">{{ $order->customer_email }}</div>
                        </td>
                        <td class="small">{{ $order->paymentMethod->name }}</td>
                        <td class="small">{{ $order->shippingMethod->name }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</span></td>
                        <td class="text-end fw-bold">${{ number_format((float) $order->total, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary btn-sm">Detalle</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No hay pedidos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
