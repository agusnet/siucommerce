@extends('layouts.admin')

@section('title', 'Editar método de pago - SiuCommerce Admin')
@section('page_title', 'Editar método de pago')

@section('content')
<div class="ms-card p-4">
    <h1 class="h4 fw-bold mb-3">Editar método de pago</h1>
    <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label small fw-semibold">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Descripción</label>
            <textarea name="description" rows="2" class="form-control">{{ old('description', $paymentMethod->description) }}</textarea>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }}>
            <label class="form-check-label small" for="is_active">Activo</label>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </div>
    </form>
</div>
@endsection
