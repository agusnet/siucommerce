<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(): View
    {
        $orders = Auth::user()
            ->orders()
            ->withCount('items')
            ->latest('id')
            ->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load(['items', 'paymentMethod', 'shippingMethod']);

        return view('store.orders.show', compact('order'));
    }
}
