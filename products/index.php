<?php
declare(strict_types=1);

$pageTitle = 'Catálogo de Productos - FarmaSalud';
$pageDescription = 'Explora nuestro catálogo de medicamentos, cuidado personal y suplementos con búsqueda en tiempo real.';
$baseDir = '../';
$activePage = 'products';

require_once __DIR__ . '/../shared/header.php';
?>

<div class="bg-primary-subtle py-4 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 fw-bold mb-1 text-primary">Catálogo de Productos</h1>
                <p class="text-muted small mb-0">Encuentra medicamentos de confianza y artículos de farmacia</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-md-end mb-0 small">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Productos</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- Barra de Filtros y Búsqueda AJAX -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-lg-5 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="productSearchInput" class="form-control bg-light border-start-0" placeholder="Buscar medicamento o producto...">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <select id="productCategorySelect" class="form-select bg-light">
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

    <!-- Contenedor dinámico de Productos (poblado con AJAX) -->
    <div id="productsLoading" class="text-center py-5 d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando productos...</span>
        </div>
        <p class="text-muted mt-2 small">Cargando catálogo...</p>
    </div>

    <div id="productsGrid" class="row g-4" data-api="../api/products.php">
        <!-- Renderizado dinámicamente via JS/AJAX -->
    </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
