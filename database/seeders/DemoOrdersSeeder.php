<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first()
            ?? User::firstOrFail();

        $products = Product::where('is_active', true)->get();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        $shippingMethods = ShippingMethod::where('is_active', true)->get();

        if ($products->isEmpty() || $paymentMethods->isEmpty() || $shippingMethods->isEmpty()) {
            return;
        }

        $statuses = ['paid', 'shipped', 'delivered', 'delivered', 'pending'];
        $dayOffsets = [
            29, 28, 26, 25, 24, 23, 22, 20, 19,
            18, 17, 16, 14, 13, 12, 11, 10, 9,
            8, 7, 6, 5, 4, 3, 2, 1, 0,
        ];

        foreach ($dayOffsets as $index => $daysAgo) {
            $createdAt = now()
                ->subDays($daysAgo)
                ->setTime(rand(9, 20), rand(0, 59));

            $payment = $paymentMethods->random();
            $shipping = $shippingMethods->random();
            $selectedProducts = $products->random(rand(1, min(3, $products->count())));

            $subtotal = 0.0;
            $itemsData = [];

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 3);
                $lineSubtotal = (float) $product->price * $qty;
                $subtotal += $lineSubtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $shippingCost = (float) $shipping->cost;

            $order = Order::create([
                'user_id' => $customer->id,
                'payment_method_id' => $payment->id,
                'shipping_method_id' => $shipping->id,
                'order_number' => 'MS-DEMO' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT) . Str::upper(Str::random(2)),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone ?? '555-0199',
                'shipping_address' => $customer->address ?? 'Av. Principal #123, Centro',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $subtotal + $shippingCost,
                'status' => $statuses[array_rand($statuses)],
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($itemsData as $item) {
                OrderItem::create($item + ['order_id' => $order->id]);
            }
        }
    }
}
