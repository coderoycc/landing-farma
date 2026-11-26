<?php
declare(strict_types=1);

$pageTitle = 'Ofertas y Promociones - FarmaSalud';
$pageDescription = 'Descubre las mejores ofertas en medicamentos, suplementos y cuidado de la piel.';
$baseDir = '../';
$activePage = 'offers';

require_once __DIR__ . '/../shared/header.php';
?>

<div class="bg-danger-subtle py-4 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 fw-bold mb-1 text-danger"><i class="bi bi-tag-fill me-2"></i>Promociones y Ofertas</h1>
                <p class="text-muted small mb-0">Ahorra en productos seleccionados para el cuidado de tu salud</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-md-end mb-0 small">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ofertas</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="alert alert-warning border-0 rounded-4 shadow-sm p-4 mb-5">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-percent fs-1 text-warning-emphasis"></i>
            <div>
                <h5 class="fw-bold mb-1">Días de Descuento Especial: Martes y Jueves</h5>
                <p class="mb-0 small text-muted">Aprovecha hasta un 25% de rebaja en toda la línea de cuidado dermatológico y vitaminas para adultos mayores.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Oferta 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="badge bg-danger position-absolute top-0 end-0 m-3 fs-6 px-3 py-2 rounded-pill">-25% OFF</div>
                <div class="card-body p-4 text-center">
                    <div class="category-icon mx-auto bg-danger-subtle text-danger rounded-circle mb-3">
                        <i class="bi bi-capsule fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Combo Defensas Fuertes</h5>
                    <p class="text-muted small">Vitamina C 1000mg + Zinc + Propóleo en jarabe.</p>
                    <div class="my-3">
                        <span class="text-decoration-line-through text-muted me-2">Bs. 120.00</span>
                        <span class="fs-4 fw-bold text-danger">Bs. 90.00</span>
                    </div>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>?text=Hola,%20deseo%20el%20Combo%20Defensas%20Fuertes" target="_blank" class="btn btn-outline-danger w-100 rounded-pill">
                        <i class="bi bi-whatsapp me-1"></i> Pedir Oferta
                    </a>
                </div>
            </div>
        </div>

        <!-- Oferta 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="badge bg-danger position-absolute top-0 end-0 m-3 fs-6 px-3 py-2 rounded-pill">-30% OFF</div>
                <div class="card-body p-4 text-center">
                    <div class="category-icon mx-auto bg-info-subtle text-info rounded-circle mb-3">
                        <i class="bi bi-sun fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Pack Protección Solar</h5>
                    <p class="text-muted small">Bloqueador FPS 50+ toque seco + Gel hidratante post-solar.</p>
                    <div class="my-3">
                        <span class="text-decoration-line-through text-muted me-2">Bs. 180.00</span>
                        <span class="fs-4 fw-bold text-danger">Bs. 126.00</span>
                    </div>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>?text=Hola,%20deseo%20el%20Pack%20Protección%20Solar" target="_blank" class="btn btn-outline-danger w-100 rounded-pill">
                        <i class="bi bi-whatsapp me-1"></i> Pedir Oferta
                    </a>
                </div>
            </div>
        </div>

        <!-- Oferta 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="badge bg-success position-absolute top-0 end-0 m-3 fs-6 px-3 py-2 rounded-pill">2x1</div>
                <div class="card-body p-4 text-center">
                    <div class="category-icon mx-auto bg-success-subtle text-success rounded-circle mb-3">
                        <i class="bi bi-heart-pulse fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Omega 3 Ultra Puro</h5>
                    <p class="text-muted small">Cápsulas de aceite de pescado destilado molecularmente.</p>
                    <div class="my-3">
                        <span class="fs-4 fw-bold text-success">Lleva 2 por Bs. 150.00</span>
                    </div>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>?text=Hola,%20deseo%20la%20oferta%202x1%20de%20Omega%203" target="_blank" class="btn btn-outline-success w-100 rounded-pill">
                        <i class="bi bi-whatsapp me-1"></i> Pedir Oferta
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
