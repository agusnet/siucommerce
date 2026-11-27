@extends('layouts.admin')

@section('title', 'Productos - SiuCommerce Admin')
@section('page_title', 'Productos')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <h1 class="h3 fw-bold mb-0">Productos</h1>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#newProductModal">
        <i class="bi bi-plus-circle me-1"></i>Nuevo producto
    </button>
</div>

<div class="ms-card p-3 mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Buscar producto...">
        <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
    </form>
</div>

<div class="ms-card p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="small text-muted text-uppercase">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="fw-semibold">
                            {{ $product->name }}
                            @if ($product->is_featured)
                                <span class="badge bg-warning-subtle text-warning-emphasis ms-1"><i class="bi bi-star-fill me-1"></i>Destacado</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $product->category->name }}</td>
                        <td>${{ number_format((float) $product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar producto?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Sin productos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>

<div class="modal fade" id="newProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Nuevo producto</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nombre</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Categoría</label>
                            <select name="category_id" class="form-select" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Precio</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Stock</label>
                            <input type="number" min="0" name="stock" value="{{ old('stock', 10) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Imagen (opcional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Descripción</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-12 form-check ms-2">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label small" for="is_active">Producto activo en tienda</label>
                        </div>
                        <div class="col-12 form-check ms-2">
                            <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1">
                            <label class="form-check-label small" for="is_featured">Producto destacado</label>
                        </div>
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

@if ($errors->any())
@push('scripts')<script>new bootstrap.Modal(document.getElementById('newProductModal')).show();</script>@endpush
@endif
