<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $productId => $qty) {
            if (! isset($products[$productId])) {
                continue;
            }
            $product = $products[$productId];
            $quantity = min((int) $qty, $product->stock);
            if ($quantity < 1) {
                continue;
            }
            $lineSubtotal = (float) $product->price * $quantity;
            $subtotal += $lineSubtotal;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $lineSubtotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'No hay productos disponibles en tu carrito.');
        }

        $paymentMethods = PaymentMethod::where('is_active', true)->orderBy('name')->get();
        $shippingMethods = ShippingMethod::where('is_active', true)->orderBy('cost')->get();
        $user = Auth::user();

        return view('store.checkout', compact('items', 'subtotal', 'paymentMethods', 'shippingMethods', 'user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'payment_method_id' => ['required', 'exists:payment_method,id'],
            'shipping_method_id' => ['required', 'exists:shipping_method,id'],
        ], [
            'customer_name.required' => 'El nombre es obligatorio.',
            'customer_email.required' => 'El correo es obligatorio.',
            'customer_phone.required' => 'El teléfono es obligatorio.',
            'shipping_address.required' => 'La dirección de envío es obligatoria.',
            'payment_method_id.required' => 'Selecciona un método de pago.',
            'shipping_method_id.required' => 'Selecciona un método de envío.',
        ]);

        $paymentMethod = PaymentMethod::where('id', $data['payment_method_id'])->where('is_active', true)->firstOrFail();
        $shippingMethod = ShippingMethod::where('id', $data['shipping_method_id'])->where('is_active', true)->firstOrFail();

        $order = DB::transaction(function () use ($cart, $data, $paymentMethod, $shippingMethod) {
            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $orderItems = [];

            foreach ($cart as $productId => $qty) {
                if (! isset($products[$productId])) {
                    continue;
                }
                $product = $products[$productId];
                $quantity = (int) $qty;

                if (! $product->is_active || $product->stock < $quantity || $quantity < 1) {
                    abort(422, "Stock insuficiente para {$product->name}.");
                }

                $lineSubtotal = (float) $product->price * $quantity;
                $subtotal += $lineSubtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];

                $product->decrement('stock', $quantity);
            }

            if (empty($orderItems)) {
                abort(422, 'No hay productos válidos para procesar el pedido.');
            }

            $shippingCost = (float) $shippingMethod->cost;
            $total = $subtotal + $shippingCost;

            $order = Order::create([
                'user_id' => Auth::id(),
                'payment_method_id' => $paymentMethod->id,
                'shipping_method_id' => $shippingMethod->id,
                'order_number' => 'MS-' . strtoupper(Str::random(8)),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($orderItems as $item) {
                OrderItem::create($item + ['order_id' => $order->id]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "¡Pedido {$order->order_number} registrado correctamente!");
    }
}
