<?php
declare(strict_types=1);

$pageTitle = 'Catálogo de Productos - FarmaSalud';
$pageDescription = 'Medicamentos, dermocosmética y suplementos con búsqueda instantánea y asesoría farmacéutica.';
$baseDir = '../';
$activePage = 'products';

require_once __DIR__ . '/../shared/header.php';
?>

<div class="py-4 border-bottom" style="background-color: var(--color-primary-subtle);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="badge badge-blush rounded-pill px-3 py-1 mb-1">Catálogo Activo</span>
                <h1 class="h3 fw-bold mb-1 text-dark">Encuentra tus Medicamentos</h1>
                <p class="text-muted small mb-0">Precios transparentes y asesoría farmacéutica inmediata</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-md-end mb-0 small">
                        <li class="breadcrumb-item"><a href="../" class="text-primary text-decoration-none">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Catálogo</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- Píldoras de Búsqueda Rápida de Síntomas -->
    <div class="mb-4">
        <small class="text-muted fw-semibold d-block mb-2">Búsqueda rápida por síntoma o necesidad:</small>
        <div class="d-flex flex-wrap gap-2">
            <span class="quick-tag" data-query="Paracetamol"><i class="bi bi-capsule text-danger"></i> Dolor de cabeza</span>
            <span class="quick-tag" data-query="Ibuprofeno"><i class="bi bi-heart-pulse text-danger"></i> Fiebre e inflamación</span>
            <span class="quick-tag" data-query="Vitamina C"><i class="bi bi-lightning text-danger"></i> Gripe y defensas</span>
            <span class="quick-tag" data-query="Protector Solar"><i class="bi bi-sun text-danger"></i> Cuidado solar</span>
            <span class="quick-tag" data-query="Tensiómetro"><i class="bi bi-speedometer2 text-danger"></i> Presión arterial</span>
        </div>
    </div>

    <!-- Barra de Búsqueda y Filtros AJAX -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-lg-5 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="productSearchInput" class="form-control bg-light border-start-0 py-2" placeholder="Buscar por medicamento, principio activo o laboratorio...">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <select id="productCategorySelect" class="form-select bg-light py-2">
                    <option value="">Todas las categorías</option>
                    <option value="medicamentos">Medicamentos</option>
                    <option value="dermocosmetica">Dermocosmética</option>
                    <option value="suplementos">Vitaminas y Suplementos</option>
                    <option value="primeros-auxilios">Primeros Auxilios</option>
                </select>
            </div>
            <div class="col-lg-3 text-lg-end text-muted small">
                Mostrando <span id="productCount" class="fw-bold text-dark">0</span> productos
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="productsLoading" class="text-center py-5 d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando productos...</span>
        </div>
        <p class="text-muted mt-2 small">Actualizando catálogo...</p>
    </div>

    <!-- Grid de Productos Poblado Dinámicamente con AJAX -->
    <div id="productsGrid" class="row g-4" data-api="../api/products.php">
        <!-- Inyectado por assets/js/main.js -->
    </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
