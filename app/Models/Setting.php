<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'setting';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Valores por defecto de configuración de la tienda.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'site_title' => 'SiuCommerce',
            'phone' => '555-0100',
            'address' => 'Av. Principal #123, Centro',
            'facebook_url' => '',
            'instagram_url' => '',
            'twitter_url' => '',
            'hero_title' => 'Bienvenido a SiuCommerce',
            'hero_description' => 'Encuentra tecnología, accesorios y artículos para tu espacio de trabajo.',
            'hero_link_a_text' => 'Ver catálogo',
            'hero_link_a_url' => '#catalogo',
            'hero_link_b_text' => 'Crear cuenta',
            'hero_link_b_url' => '/register',
        ];
    }

    /**
     * Devuelve todas las configuraciones combinadas con sus valores por defecto.
     *
     * @return array<string, string>
     */
    public static function allMap(): array
    {
        $stored = static::query()->pluck('value', 'key')->toArray();

        return array_merge(static::defaults(), array_map(fn ($v) => (string) ($v ?? ''), $stored));
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value ?? '']
        );
    }
}
