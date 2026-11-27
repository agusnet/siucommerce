@extends('layouts.admin')

@section('title', 'Métodos de envío - SiuCommerce Admin')
@section('page_title', 'Métodos de envío')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Métodos de envío</h1>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#newShippingModal">
        <i class="bi bi-plus-circle me-1"></i>Nuevo método
    </button>
</div>

<div class="ms-card p-4">
    <table class="table align-middle mb-0">
        <thead class="small text-muted text-uppercase">
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Costo</th>
                <th>Estado</th>
                <th class="text-center">Pedidos</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($shippingMethods as $method)
                <tr>
                    <td class="fw-semibold">{{ $method->name }}</td>
                    <td class="small text-muted">{{ $method->description ?: '—' }}</td>
                    <td class="fw-semibold">${{ number_format((float) $method->cost, 2) }}</td>
                    <td><span class="badge {{ $method->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $method->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                    <td class="text-center small">{{ $method->orders_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.shipping-methods.edit', $method) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('admin.shipping-methods.destroy', $method) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar método de envío?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Sin métodos de envío.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="newShippingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Nuevo método de envío</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.shipping-methods.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nombre</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Costo</label>
                        <input type="number" step="0.01" min="0" name="cost" value="0.00" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Descripción (opcional)</label>
                        <textarea name="description" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="sm_active" name="is_active" value="1" checked>
                        <label class="form-check-label small" for="sm_active">Activo</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
