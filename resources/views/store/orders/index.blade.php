@extends('layouts.store')

@section('title', 'Mis pedidos - SiuCommerce')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="bi bi-receipt text-primary me-2"></i>Mis pedidos</h1>
    <a href="{{ route('store.home') }}" class="btn btn-outline-primary btn-sm">Ir a la tienda</a>
</div>

<div class="card shop-card bg-white p-4">
    @if ($orders->isEmpty())
        <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p class="mb-0">Aún no has realizado pedidos.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="small text-muted text-uppercase">
                    <tr>
                        <th>Pedido</th>
                        <th>Fecha</th>
                        <th>Artículos</th>
                        <th>Estado</th>
                        <th class="text-end">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="fw-bold">{{ $order->order_number }}</td>
                            <td class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="small">{{ $order->items_count }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">
                                    {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="text-end fw-bold">${{ number_format((float) $order->total, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">Ver detalle</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
