<?php
declare(strict_types=1);
// Componente de Barra de Navegación
?>
<!-- Topbar de contacto rápido -->
<div class="topbar-emergency bg-primary text-white py-1 d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center small">
        <div>
            <i class="bi bi-clock-fill me-1 text-warning"></i> <?= APP_SCHEDULE ?>
            <span class="mx-2">|</span>
            <i class="bi bi-telephone-fill me-1"></i> Línea gratuita: <a href="tel:<?= APP_PHONE ?>" class="text-white text-decoration-none fw-semibold"><?= APP_PHONE ?></a>
        </div>
        <div>
            <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="text-white text-decoration-none me-3">
                <i class="bi bi-whatsapp me-1 text-success bg-white rounded-circle p-1"></i> WhatsApp Farmacéutico
            </a>
            <i class="bi bi-geo-alt-fill me-1"></i> Sucursales y Turnos
        </div>
    </div>
</div>

<!-- Navbar Principal -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>">
            <span class="brand-icon d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle shadow-sm">
                <i class="bi bi-capsule fs-4"></i>
            </span>
            <div>
                <span class="fw-bold fs-4 text-dark mb-0 d-block lh-1"><?= APP_NAME ?></span>
                <small class="text-muted fw-normal fs-6">Salud & Cuidado</small>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage === 'home') ? 'active fw-bold text-primary' : '' ?>" href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage === 'products') ? 'active fw-bold text-primary' : '' ?>" href="<?= htmlspecialchars(asset_url('products/', $baseDir)) ?>">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage === 'offers') ? 'active fw-bold text-primary' : '' ?>" href="<?= htmlspecialchars(asset_url('offers/', $baseDir)) ?>">
                        Ofertas <span class="badge bg-danger rounded-pill">Hot</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage === 'services') ? 'active fw-bold text-primary' : '' ?>" href="<?= htmlspecialchars(asset_url('services/', $baseDir)) ?>">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage === 'branches') ? 'active fw-bold text-primary' : '' ?>" href="<?= htmlspecialchars(asset_url('branches/', $baseDir)) ?>">Sucursales</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activePage === 'contact') ? 'active fw-bold text-primary' : '' ?>" href="<?= htmlspecialchars(asset_url('contact/', $baseDir)) ?>">Contacto</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="<?= htmlspecialchars(asset_url('products/', $baseDir)) ?>" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                    <i class="bi bi-search me-1"></i> Buscar
                </a>
                <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-success btn-sm px-3 rounded-pill shadow-sm">
                    <i class="bi bi-whatsapp me-1"></i> Pedir por WhatsApp
                </a>
            </div>
        </div>
    </div>
</nav>
