<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->format('Y-m-d'));
        $status = $request->query('status');

        $query = Order::with(['paymentMethod', 'shippingMethod'])
            ->withCount('items')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($status && array_key_exists($status, Order::STATUSES)) {
            $query->where('status', $status);
        }

        $orders = $query->latest('id')->get();

        $validOrders = $orders->where('status', '!=', 'cancelled');
        $totalRevenue = (float) $validOrders->sum('total');
        $totalOrders = $validOrders->count();
        $averageTicket = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0.0;

        return view('admin.reports.index', compact(
            'orders',
            'startDate',
            'endDate',
            'status',
            'totalRevenue',
            'totalOrders',
            'averageTicket'
        ));
    }
}
