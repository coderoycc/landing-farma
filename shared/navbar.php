<?php
declare(strict_types=1);
// Topbar minimalista + Navbar sticky alineado con logo amplio y sin CTA duplicado
?>
<!-- Topbar Minimalista -->
<div class="topbar-emergency text-white py-2">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-inline-flex align-items-center gap-2 small">
            <i class="bi bi-geo-alt-fill text-warning"></i>
            <span class="fw-medium"><?= APP_ADDRESS ?></span>
        </div>
        <a href="<?= htmlspecialchars(whatsapp_url('Hola Farmacia Bernedo, necesito consultar sobre un medicamento')) ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="topbar-wa-icon text-white text-decoration-none d-inline-flex align-items-center justify-content-center"
           aria-label="Escribir a Farmacia Bernedo por WhatsApp"
           title="WhatsApp <?= APP_MOBILE ?>">
            <i class="bi bi-whatsapp fs-5"></i>
        </a>
    </div>
</div>

<!-- Navbar Sticky Alineado -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom py-2 py-lg-3 navbar-clinical">
    <div class="container">
        <a class="navbar-brand py-0 m-0 d-inline-flex align-items-center" href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>">
            <?= render_brand_logo('red', 'nav', $baseDir) ?>
        </a>

        <button class="navbar-toggler border-0 shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto my-3 my-lg-0 gap-lg-2 fw-medium">
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($activePage === 'home') ? 'active text-primary fw-semibold' : 'text-dark' ?>" href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($activePage === 'products') ? 'active text-primary fw-semibold' : 'text-dark' ?>" href="<?= htmlspecialchars(asset_url('products/', $baseDir)) ?>">Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($activePage === 'services') ? 'active text-primary fw-semibold' : 'text-dark' ?>" href="<?= htmlspecialchars(asset_url('services/', $baseDir)) ?>">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($activePage === 'branches') ? 'active text-primary fw-semibold' : 'text-dark' ?>" href="<?= htmlspecialchars(asset_url('branches/', $baseDir)) ?>">Ubicación</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
