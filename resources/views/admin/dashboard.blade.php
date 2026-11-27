@extends('layouts.admin')

@section('title', 'Inicio - SiuCommerce Admin')
@section('page_title', 'Inicio')

@section('content')
<h1 class="h3 fw-bold mb-4">Resumen de la tienda</h1>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Ventas totales</div>
            <div class="h3 fw-bold text-primary mb-0">${{ number_format($totalSales, 2) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Pedidos pendientes</div>
            <div class="h3 fw-bold text-warning mb-0">{{ $pendingOrders }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Productos registrados</div>
            <div class="h3 fw-bold text-dark mb-0">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ms-card p-4">
            <div class="text-muted small fw-semibold mb-1">Stock bajo (&le; 5)</div>
            <div class="h3 fw-bold text-danger mb-0">{{ $lowStockProducts }}</div>
        </div>
    </div>
</div>

<!-- Gráfica de ventas últimos 30 días -->
<div class="ms-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Ventas de los últimos 30 días</h2>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">Ver reporte</a>
    </div>
    <div style="height: 280px;">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<div class="ms-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-bold mb-0">Pedidos recientes</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">Ver todos</a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-muted text-uppercase">
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th class="text-end">Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</span></td>
                        <td class="small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end fw-bold">${{ number_format((float) $order->total, 2) }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary btn-sm">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No hay pedidos aún.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Ventas ($)',
                data: @json($chartData),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointRadius: 2.5,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => '$' + Number(context.parsed.y).toFixed(2)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => '$' + value
                    },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush
