# SiuCommerce

Tienda en línea y panel administrativo con **Laravel 12**, **MySQL**, **Bootstrap 5** y **Chart.js**.

## Requisitos

* PHP 8.2+
* Composer
* MySQL / MariaDB

## Instalación

```bash
cd myshop
composer install
```

Configura `.env` (base de datos `myshop`):

```env
APP_NAME=SiuCommerce

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myshop
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_TABLE=session
```

Ejecuta migraciones, seeders y enlace de almacenamiento:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

*(Opcional) Cargar 27 ventas demo de los últimos 30 días:*

```bash
php artisan db:seed --class=DemoOrdersSeeder
```

Iniciar servidor local:

```bash
php artisan serve
```

## Accesos iniciales

* **Administrador (`/admin`):** `admin@siucommerce.com` / `password`
* **Cliente (`/login`):** `cliente@siucommerce.com` / `password`

## Rutas principales

### Tienda pública
* `/` — Hero editable, productos destacados, categorías y buscador.
* `/product/{slug}` — Detalle de producto.
* `/cart` — Carrito en sesión.
* `/checkout` — Confirmación de pedido con método de pago y envío.
* `/my-orders` — Historial de pedidos del cliente.

### Panel administrativo
* `/admin` — Login de administradores.
* `/admin/dashboard` — KPIs, gráfica de ventas (últimos 30 días) y pedidos recientes.
* `/admin/orders` — Listado, detalle y cambio de estado de pedidos.
* `/admin/products` — CRUD de productos con imagen y flag `is_featured`.
* `/admin/categories` — CRUD de categorías.
* `/admin/payment-methods` — CRUD de métodos de pago.
* `/admin/shipping-methods` — CRUD de métodos de envío y costo.
* `/admin/reports` — Reporte de ventas por rango de fechas.
* `/admin/settings` — Título de tienda, teléfono, dirección, redes sociales y Hero.

## Tablas (MySQL)

`user`, `category`, `product`, `payment_method`, `shipping_method`, `order`, `order_item`, `setting`, `session`, `password_reset_token`.

## Pruebas

```bash
php artisan test
```
