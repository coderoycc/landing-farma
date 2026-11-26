<?php
declare(strict_types=1);

$pageTitle = 'Sucursales y Horarios - FarmaSalud';
$pageDescription = 'Encuentra tu sucursal FarmaSalud más cercana, horarios de atención y teléfonos de contacto.';
$baseDir = '../';
$activePage = 'branches';

require_once __DIR__ . '/../shared/header.php';
?>

<div class="bg-primary-subtle py-4 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 fw-bold mb-1 text-primary">Nuestras Sucursales</h1>
                <p class="text-muted small mb-0">Ubicaciones convenientes y atención 24 horas cerca de ti</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-md-end mb-0 small">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sucursales</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- Sucursal 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-primary text-white p-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-geo-alt-fill me-1"></i> Sucursal Central</span>
                    <span class="badge bg-warning text-dark">Turno 24/7</span>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-2"><i class="bi bi-pin-map text-primary me-2"></i> Av. Principal #123, Zona Centro</p>
                    <p class="text-muted small mb-2"><i class="bi bi-telephone text-primary me-2"></i> (+591) 2 244-1000</p>
                    <p class="text-muted small mb-3"><i class="bi bi-clock text-primary me-2"></i> Abierto las 24 horas, todos los días</p>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="https://maps.google.com" target="_blank" class="btn btn-outline-primary btn-sm flex-fill rounded-pill">
                            <i class="bi bi-map me-1"></i> Ver Mapa
                        </a>
                        <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-success btn-sm flex-fill rounded-pill">
                            <i class="bi bi-whatsapp me-1"></i> Contactar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sucursal 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-primary text-white p-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-geo-alt-fill me-1"></i> Sucursal Norte</span>
                    <span class="badge bg-light text-primary">07:00 - 23:00</span>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-2"><i class="bi bi-pin-map text-primary me-2"></i> Calle Los Sauces esq. Av. América #450</p>
                    <p class="text-muted small mb-2"><i class="bi bi-telephone text-primary me-2"></i> (+591) 2 244-2000</p>
                    <p class="text-muted small mb-3"><i class="bi bi-clock text-primary me-2"></i> Lunes a Sábado: 07:00 a 23:00 | Dom: 08:00 a 20:00</p>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="https://maps.google.com" target="_blank" class="btn btn-outline-primary btn-sm flex-fill rounded-pill">
                            <i class="bi bi-map me-1"></i> Ver Mapa
                        </a>
                        <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-success btn-sm flex-fill rounded-pill">
                            <i class="bi bi-whatsapp me-1"></i> Contactar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sucursal 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-primary text-white p-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="bi bi-geo-alt-fill me-1"></i> Sucursal Sur</span>
                    <span class="badge bg-warning text-dark">Turno 24/7</span>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-2"><i class="bi bi-pin-map text-primary me-2"></i> Av. Ballivián e/ Calles 14 y 15</p>
                    <p class="text-muted small mb-2"><i class="bi bi-telephone text-primary me-2"></i> (+591) 2 244-3000</p>
                    <p class="text-muted small mb-3"><i class="bi bi-clock text-primary me-2"></i> Abierto las 24 horas, todos los días</p>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="https://maps.google.com" target="_blank" class="btn btn-outline-primary btn-sm flex-fill rounded-pill">
                            <i class="bi bi-map me-1"></i> Ver Mapa
                        </a>
                        <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-success btn-sm flex-fill rounded-pill">
                            <i class="bi bi-whatsapp me-1"></i> Contactar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
