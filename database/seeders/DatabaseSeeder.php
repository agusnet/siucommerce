<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@SiuCommerce.com'],
            [
                'name' => 'Admin SiuCommerce',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'cliente@SiuCommerce.com'],
            [
                'name' => 'Cliente Demo',
                'password' => 'password',
                'role' => 'customer',
                'phone' => '555-0199',
                'address' => 'Av. Principal #123, Centro',
            ]
        );

        $categories = ['Electrónica', 'Accesorios', 'Hogar'];
        $categoryModels = [];
        foreach ($categories as $catName) {
            $categoryModels[$catName] = Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName]
            );
        }

        $products = [
            ['name' => 'Audífonos Inalámbricos Pro', 'category' => 'Electrónica', 'price' => 1299.00, 'stock' => 25, 'is_featured' => true, 'description' => 'Cancelación de ruido y hasta 30 horas de batería.'],
            ['name' => 'Teclado Mecánico Compacto', 'category' => 'Electrónica', 'price' => 1590.00, 'stock' => 15, 'is_featured' => true, 'description' => 'Switches táctiles silenciosos y retroiluminación blanca.'],
            ['name' => 'Mouse Ergonómico USB-C', 'category' => 'Accesorios', 'price' => 549.00, 'stock' => 40, 'is_featured' => false, 'description' => 'Sensor de alta precisión y diseño ligero.'],
            ['name' => 'Soporte Aluminio para Laptop', 'category' => 'Accesorios', 'price' => 420.00, 'stock' => 30, 'is_featured' => true, 'description' => 'Ajustable en 6 niveles, acabado anodizado.'],
            ['name' => 'Lámpara LED de Escritorio', 'category' => 'Hogar', 'price' => 680.00, 'stock' => 18, 'is_featured' => false, 'description' => 'Control táctil de intensidad y temperatura de color.'],
            ['name' => 'Organizador de Cables Magnético', 'category' => 'Hogar', 'price' => 230.00, 'stock' => 50, 'is_featured' => false, 'description' => 'Set de 3 clips magnéticos para escritorio limpio.'],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                [
                    'category_id' => $categoryModels[$p['category']]->id,
                    'name' => $p['name'],
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'stock' => $p['stock'],
                    'is_active' => true,
                    'is_featured' => $p['is_featured'],
                ]
            );
        }

        foreach (Setting::defaults() as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        PaymentMethod::firstOrCreate(
            ['name' => 'Transferencia bancaria'],
            ['description' => 'Realiza el depósito y envía tu comprobante.', 'is_active' => true]
        );
        PaymentMethod::firstOrCreate(
            ['name' => 'Efectivo contra entrega'],
            ['description' => 'Paga en efectivo al recibir tu paquete.', 'is_active' => true]
        );
        PaymentMethod::firstOrCreate(
            ['name' => 'Tarjeta de crédito / débito'],
            ['description' => 'Pago con tarjeta al confirmar tu pedido.', 'is_active' => true]
        );

        ShippingMethod::firstOrCreate(
            ['name' => 'Envío estándar'],
            ['description' => 'Entrega de 3 a 5 días hábiles.', 'cost' => 99.00, 'is_active' => true]
        );
        ShippingMethod::firstOrCreate(
            ['name' => 'Envío express'],
            ['description' => 'Entrega al día siguiente hábil.', 'cost' => 199.00, 'is_active' => true]
        );
        ShippingMethod::firstOrCreate(
            ['name' => 'Recoger en tienda'],
            ['description' => 'Sin costo adicional en sucursal.', 'cost' => 0.00, 'is_active' => true]
        );
    }
}
