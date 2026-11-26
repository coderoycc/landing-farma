<?php
declare(strict_types=1);

/**
 * Configuración global del proyecto Farmacia - Land-Far
 */

define('APP_NAME', 'FarmaSalud');
define('APP_TAGLINE', 'Cuidamos de ti y de tu familia todos los días');
define('APP_PHONE', '+591 700 00000');
define('APP_WHATSAPP', '59170000000');
define('APP_EMAIL', 'contacto@farmasalud.com');
define('APP_SCHEDULE', 'Lunes a Domingo: 24 Horas');

/**
 * Helper para resolver rutas relativas a la raíz del proyecto
 */
if (!function_exists('asset_url')) {
    function asset_url(string $path, string $base = ''): string {
        $prefix = !empty($base) ? rtrim($base, '/') . '/' : '';
        return $prefix . ltrim($path, '/');
    }
}
