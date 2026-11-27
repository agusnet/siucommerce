@extends('layouts.admin')

@section('title', 'Categorías - SiuCommerce Admin')
@section('page_title', 'Categorías')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Categorías</h1>
    <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#newCategoryModal">
        <i class="bi bi-plus-circle me-1"></i>Nueva categoría
    </button>
</div>

<div class="ms-card p-4">
    <table class="table align-middle mb-0">
        <thead class="small text-muted text-uppercase">
            <tr>
                <th>Nombre</th>
                <th>Slug</th>
                <th class="text-center">Productos</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td class="fw-semibold">{{ $category->name }}</td>
                    <td class="small text-muted">{{ $category->slug }}</td>
                    <td class="text-center small">{{ $category->products_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar categoría?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">Sin categorías.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="newCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 fw-bold">Nueva categoría</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <label class="form-label small fw-semibold">Nombre</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
@push('scripts')<script>new bootstrap.Modal(document.getElementById('newCategoryModal')).show();</script>@endpush
@endif
