<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    public function index(): View
    {
        $shippingMethods = ShippingMethod::withCount('orders')->orderBy('cost')->get();

        return view('admin.shipping-methods.index', compact('shippingMethods'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'cost' => ['required', 'numeric', 'min:0'],
        ]);

        ShippingMethod::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'cost' => $data['cost'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.shipping-methods.index')->with('success', 'Método de envío creado.');
    }

    public function edit(ShippingMethod $shippingMethod): View
    {
        return view('admin.shipping-methods.edit', compact('shippingMethod'));
    }

    public function update(Request $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'cost' => ['required', 'numeric', 'min:0'],
        ]);

        $shippingMethod->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'cost' => $data['cost'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.shipping-methods.index')->with('success', 'Método de envío actualizado.');
    }

    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        if ($shippingMethod->orders()->exists()) {
            return back()->with('error', 'No se puede eliminar un método de envío con pedidos.');
        }

        $shippingMethod->delete();

        return redirect()->route('admin.shipping-methods.index')->with('success', 'Método de envío eliminado.');
    }
}
