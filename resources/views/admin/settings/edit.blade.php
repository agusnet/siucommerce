@extends('layouts.admin')

@section('title', 'Configuración - SiuCommerce Admin')
@section('page_title', 'Configuración')

@section('content')
<h1 class="h3 fw-bold mb-4">Configuración de la tienda</h1>

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="ms-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Datos generales y redes sociales</h2>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Título de la tienda</label>
                    <input type="text" name="site_title" value="{{ old('site_title', $settings['site_title']) }}" class="form-control @error('site_title') is-invalid @enderror" required>
                    @error('site_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone', $settings['phone']) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Dirección</label>
                    <input type="text" name="address" value="{{ old('address', $settings['address']) }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Facebook (URL)</label>
                    <input type="text" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="form-control" placeholder="https://facebook.com/...">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Instagram (URL)</label>
                    <input type="text" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="form-control" placeholder="https://instagram.com/...">
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-semibold">X / Twitter (URL)</label>
                    <input type="text" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url']) }}" class="form-control" placeholder="https://x.com/...">
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="ms-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Hero de la página pública</h2>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Título del Hero</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" class="form-control @error('hero_title') is-invalid @enderror" required>
                    @error('hero_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Descripción</label>
                    <textarea name="hero_description" rows="3" class="form-control">{{ old('hero_description', $settings['hero_description']) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Texto Link A</label>
                        <input type="text" name="hero_link_a_text" value="{{ old('hero_link_a_text', $settings['hero_link_a_text']) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL Link A</label>
                        <input type="text" name="hero_link_a_url" value="{{ old('hero_link_a_url', $settings['hero_link_a_url']) }}" class="form-control">
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Texto Link B</label>
                        <input type="text" name="hero_link_b_text" value="{{ old('hero_link_b_text', $settings['hero_link_b_text']) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">URL Link B</label>
                        <input type="text" name="hero_link_b_url" value="{{ old('hero_link_b_url', $settings['hero_link_b_url']) }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary fw-semibold px-4">
            <i class="bi bi-save me-2"></i>Guardar configuración
        </button>
    </div>
</form>
@endsection
