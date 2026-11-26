<?php
declare(strict_types=1);

$pageTitle = 'FarmaSalud - Tu Farmacia de Confianza y Bienestar';
$pageDescription = 'Medicamentos, vitaminas, cuidado personal y atención 24/7 con delivery inmediato.';
$baseDir = './';
$activePage = 'home';

require_once __DIR__ . '/shared/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5 bg-gradient text-white">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="bi bi-clock-fill me-1"></i> Abiertos 24/7 con entrega a domicilio
                </span>
                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Tu salud y bienestar, <br><span class="text-info">al alcance de un clic.</span>
                </h1>
                <p class="lead mb-4 text-white-50">
                    Encuentra tus medicamentos de receta, suplementos, dermocosmética y artículos de cuidado personal. Con atención profesional farmacéutica garantizada.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="products/" class="btn btn-light btn-lg px-4 rounded-pill fw-semibold text-primary shadow">
                        <i class="bi bi-bag-check me-2"></i> Ver Catálogo
                    </a>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-success btn-lg px-4 rounded-pill fw-semibold shadow">
                        <i class="bi bi-whatsapp me-2"></i> Pedir por WhatsApp
                    </a>
                </div>
                <div class="d-flex align-items-center gap-4 text-white-50 small">
                    <div><i class="bi bi-check-circle-fill text-info me-1"></i> Medicamentos 100% Originales</div>
                    <div><i class="bi bi-truck text-info me-1"></i> Delivery en 30 minutos</div>
                </div>
            </div>
            <div class="col-lg-5">
                <!-- Tarjeta interactiva de cotización rápida -->
                <div class="card border-0 shadow-lg rounded-4 text-dark p-4 bg-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-primary-subtle text-primary p-2 rounded-circle">
                                <i class="bi bi-file-earmark-medical fs-5"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0">¿Tienes una Receta?</h5>
                                <small class="text-muted">Cotiza tus medicamentos al instante</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">
                            Envíanos una foto de tu receta médica o el nombre del medicamento y un farmacéutico te responderá con disponibilidad y precio.
                        </p>
                        <form id="form-quick-quote" data-api="api/contact.php">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nombre del medicamento o consulta</label>
                                <input type="text" name="message" class="form-control rounded-3" placeholder="Ej. Paracetamol 500mg, Omeprazol..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tu Teléfono / WhatsApp</label>
                                <input type="tel" name="phone" class="form-control rounded-3" placeholder="Ej. 70000000" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                                <i class="bi bi-send me-1"></i> Solicitar Disponibilidad
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Beneficios Rápidos -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-truck fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Envíos Rápidos</h6>
                    <p class="small text-muted mb-0">Entrega rápida en toda la ciudad</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-shield-check fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Calidad Garantizada</h6>
                    <p class="small text-muted mb-0">Laboratorios certificados</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-clock-history fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Atención 24/7</h6>
                    <p class="small text-muted mb-0">Farmacia de turno permanente</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-heart-pulse fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Asesoría Profesional</h6>
                    <p class="small text-muted mb-0">Farmacéuticos titulados</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categorías Destacadas -->
<section class="py-5">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-primary fw-semibold text-uppercase small">Explora por categorías</span>
                <h2 class="fw-bold mb-0">Todo para tu Salud</h2>
            </div>
            <a href="products/" class="btn btn-outline-primary btn-sm rounded-pill px-3">Ver Todas <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-lift">
                    <div class="category-icon mx-auto bg-primary-subtle text-primary rounded-circle mb-3">
                        <i class="bi bi-capsule-pill fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Medicamentos</h5>
                    <p class="small text-muted mb-3">Analgesia, antibióticos, salud digestiva y más.</p>
                    <a href="products/?category=medicamentos" class="stretched-link text-decoration-none fw-semibold small">Explorar categoría &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-lift">
                    <div class="category-icon mx-auto bg-success-subtle text-success rounded-circle mb-3">
                        <i class="bi bi-flower1 fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Dermocosmética</h5>
                    <p class="small text-muted mb-3">Cuidado facial, protectores solares y lociones.</p>
                    <a href="products/?category=dermocosmetica" class="stretched-link text-decoration-none fw-semibold small">Explorar categoría &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-lift">
                    <div class="category-icon mx-auto bg-warning-subtle text-warning-emphasis rounded-circle mb-3">
                        <i class="bi bi-lightning-charge fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Vitaminas & Suplementos</h5>
                    <p class="small text-muted mb-3">Energía, defensas, colágeno y vitalidad diaria.</p>
                    <a href="products/?category=suplementos" class="stretched-link text-decoration-none fw-semibold small">Explorar categoría &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-lift">
                    <div class="category-icon mx-auto bg-info-subtle text-info-emphasis rounded-circle mb-3">
                        <i class="bi bi-bandaid fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Primeros Auxilios</h5>
                    <p class="small text-muted mb-3">Gasas, antisépticos, apósitos y tensiómetros.</p>
                    <a href="products/?category=primeros-auxilios" class="stretched-link text-decoration-none fw-semibold small">Explorar categoría &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Banner Promocional -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2">Descuentos especiales todos los martes y jueves</h3>
                <p class="lead mb-0 text-white-50">Hasta 25% de descuento en medicamentos seleccionados y suplementos vitamínicos.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="offers/" class="btn btn-warning btn-lg px-4 rounded-pill fw-bold text-dark shadow">
                    <i class="bi bi-tag-fill me-1"></i> Ver Ofertas del Día
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/shared/footer.php'; ?>
