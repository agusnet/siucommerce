<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiuCommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('SiuCommerce');
    }

    public function test_customer_can_register_checkout_and_view_own_order(): void
    {
        $category = Category::create(['name' => 'Tech', 'slug' => 'tech']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Teclado USB',
            'slug' => 'teclado-usb',
            'price' => 500.00,
            'stock' => 10,
            'is_active' => true,
        ]);
        $payment = PaymentMethod::create(['name' => 'Efectivo', 'is_active' => true]);
        $shipping = ShippingMethod::create(['name' => 'Estándar', 'cost' => 100.00, 'is_active' => true]);

        $this->post('/register', [
            'name' => 'Carlos Ruiz',
            'email' => 'carlos@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('store.home'));

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();

        $this->post(route('checkout.store'), [
            'customer_name' => 'Carlos Ruiz',
            'customer_email' => 'carlos@example.com',
            'customer_phone' => '555-1234',
            'shipping_address' => 'Calle 10 #45',
            'payment_method_id' => $payment->id,
            'shipping_method_id' => $shipping->id,
        ])->assertRedirect();

        $this->assertSame(8, $product->fresh()->stock);

        $order = Order::firstOrFail();
        $this->assertSame('1000.00', $order->subtotal);
        $this->assertSame('100.00', $order->shipping_cost);
        $this->assertSame('1100.00', $order->total);

        $this->get(route('orders.show', $order))->assertOk()->assertSee($order->order_number);

        // Otro cliente no puede ver el pedido ni entrar a admin
        $otherCustomer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($otherCustomer)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($otherCustomer)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_manage_catalog_and_update_order_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $payment = PaymentMethod::create(['name' => 'Tarjeta', 'is_active' => true]);
        $shipping = ShippingMethod::create(['name' => 'Express', 'cost' => 150.00, 'is_active' => true]);

        $order = Order::create([
            'user_id' => $customer->id,
            'payment_method_id' => $payment->id,
            'shipping_method_id' => $shipping->id,
            'order_number' => 'MS-TEST0001',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '555-0000',
            'shipping_address' => 'Av. Central 1',
            'subtotal' => 200.00,
            'shipping_cost' => 150.00,
            'total' => 350.00,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('MS-TEST0001');

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'shipped'])
            ->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);
    }

    public function test_admin_has_own_login_and_can_use_reports_settings_and_featured_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'admin123']);
        $customer = User::factory()->create(['role' => 'customer', 'password' => 'cust123']);

        $this->get('/admin')->assertOk()->assertSee('SiuCommerce Admin');

        // Un cliente no puede iniciar sesión en /admin
        $this->post('/admin/login', [
            'email' => $customer->email,
            'password' => 'cust123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // El admin inicia sesión en /admin
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        // Producto destacado aparece en portada
        $category = Category::create(['name' => 'Gadgets', 'slug' => 'gadgets']);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Smartwatch Ultra',
            'slug' => 'smartwatch-ultra',
            'price' => 1999.00,
            'stock' => 5,
            'is_active' => true,
            'is_featured' => true,
        ]);

        // Configuración de tienda + Hero
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'site_title' => 'TechNova',
            'phone' => '555-9999',
            'address' => 'Blvd. Tech 500',
            'facebook_url' => 'https://facebook.com/technova',
            'hero_title' => 'Ofertas de Temporada',
            'hero_description' => 'Descuentos en tecnología',
            'hero_link_a_text' => 'Explorar',
            'hero_link_a_url' => '#catalogo',
            'hero_link_b_text' => 'Ofertas',
            'hero_link_b_url' => '/?category=gadgets',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->get('/')
            ->assertOk()
            ->assertSee('TechNova')
            ->assertSee('555-9999')
            ->assertSee('Blvd. Tech 500')
            ->assertSee('Ofertas de Temporada')
            ->assertSee('Explorar')
            ->assertSee('Productos destacados')
            ->assertSee('Smartwatch Ultra');

        // Reporte de ventas por rango de fechas
        $payment = PaymentMethod::create(['name' => 'Tarjeta', 'is_active' => true]);
        $shipping = ShippingMethod::create(['name' => 'Estándar', 'cost' => 50.00, 'is_active' => true]);
        Order::create([
            'user_id' => $customer->id,
            'payment_method_id' => $payment->id,
            'shipping_method_id' => $shipping->id,
            'order_number' => 'MS-REP001',
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '555-0000',
            'shipping_address' => 'Calle 1',
            'subtotal' => 450.00,
            'shipping_cost' => 50.00,
            'total' => 500.00,
            'status' => 'paid',
        ]);

        $today = now()->format('Y-m-d');
        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['start_date' => $today, 'end_date' => $today]))
            ->assertOk()
            ->assertSee('MS-REP001')
            ->assertSee('500.00');
    }
}
