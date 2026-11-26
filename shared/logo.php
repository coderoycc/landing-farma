<?php
declare(strict_types=1);

/**
 * Renderiza el logo oficial exacto de Farmacia Bernedo (fiel al original)
 * Variantes: 'red' (para fondos blancos) | 'white' (para fondos rojos #de0055 u oscuros #190a13)
 * Contextos: 'nav' | 'hero' | 'footer'
 */
if (!function_exists('render_brand_logo')) {
    function render_brand_logo(string $variant = 'red', string $context = 'nav', string $baseDir = './'): string {
        $file = ($variant === 'white')
            ? 'assets/images/logo/logo-bernedo-white.png'
            : 'assets/images/logo/logo-bernedo-red.png';

        $src = htmlspecialchars(asset_url($file, $baseDir));
        $ctxClass = 'brand-logo-img--' . $context;
        $loadingAttr = ($context === 'footer') ? ' loading="lazy"' : '';

        return '<img src="' . $src . '" alt="' . htmlspecialchars(APP_NAME) . '" class="brand-logo-img ' . $ctxClass . '"' . $loadingAttr . ' decoding="async">';
    }
}
