<?php
declare(strict_types=1);

/**
 * Configuración global del proyecto Farmacia Bernedo (Land-Far)
 */

define('APP_NAME', 'Farmacia Bernedo');
define('APP_TAGLINE', 'Cuidado farmacéutico profesional para ti y tu familia');
define('APP_PHONE', '6262462');
define('APP_MOBILE', '76160999');
define('APP_WHATSAPP', '59176160999');
define('APP_EMAIL', 'farmaciasbernedo@gmail.com');
define('APP_ADDRESS', 'Av. Arce esq. Pando');
define('APP_SCHEDULE', 'Atención Continua');

/**
 * Helper para resolver rutas relativas a la raíz del proyecto
 */
if (!function_exists('asset_url')) {
    function asset_url(string $path, string $base = ''): string {
        $prefix = !empty($base) ? rtrim($base, '/') . '/' : '';
        return $prefix . ltrim($path, '/');
    }
}

/**
 * Helper para generar enlaces directos a web.whatsapp.com con el número oficial
 */
if (!function_exists('whatsapp_url')) {
    function whatsapp_url(string $message = 'Hola Farmacia Bernedo, necesito consultar sobre un medicamento'): string {
        return 'https://web.whatsapp.com/send?phone=' . APP_WHATSAPP . '&text=' . rawurlencode($message);
    }
}
