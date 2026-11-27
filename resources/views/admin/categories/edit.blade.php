@extends('layouts.admin')

@section('title', 'Editar categoría - SiuCommerce Admin')
@section('page_title', 'Editar categoría')

@section('content')
<div class="ms-card p-4">
    <h1 class="h4 fw-bold mb-3">Editar categoría</h1>
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label small fw-semibold">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </div>
    </form>
</div>
@endsection
