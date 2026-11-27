@extends('layouts.admin')

@section('title', 'Reportes de ventas - SiuCommerce Admin')
@section('page_title', 'Reportes')

@section('content')
<h1 class="h3 fw-bold mb-4">Reporte de ventas</h1>

<div class="ms-card p-3 mb-4">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Fecha inicio</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Fecha fin</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Estado</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Todos</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                <i class="bi bi-funnel me-1"></i>Generar
            </button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
        </div>
    </form>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Total vendido (sin cancelados)</div>
            <div class="h3 fw-bold text-primary mb-0">${{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Pedidos válidos</div>
            <div class="h3 fw-bold text-dark mb-0">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Ticket promedio</div>
            <div class="h3 fw-bold text-success mb-0">${{ number_format($averageTicket, 2) }}</div>
        </div>
    </div>
</div>

<div class="ms-card p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-muted text-uppercase">
                <tr>
                    <th>Fecha</th>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Pago</th>
                    <th>Envío</th>
                    <th>Estado</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="small text-muted text-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-bold">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none">{{ $order->order_number }}</a>
                        </td>
                        <td>{{ $order->customer_name }}</td>
                        <td class="small">{{ $order->paymentMethod->name }}</td>
                        <td class="small">{{ $order->shippingMethod->name }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</span></td>
                        <td class="text-end fw-bold">${{ number_format((float) $order->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No hay ventas en el rango seleccionado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
