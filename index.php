<?php
declare(strict_types=1);

$pageTitle = 'FarmaSalud - Tu Farmacia de Confianza y Bienestar';
$pageDescription = 'Medicamentos originales, dermocosmética, delivery express en 30 minutos y atención farmacéutica 24/7.';
$baseDir = './';
$activePage = 'home';

require_once __DIR__ . '/shared/header.php';
?>

<!-- Hero Editorial (Sin fórmulas de IA: Color insignia #de0055, contraste #ffdef2 y tipografía contundente) -->
<section class="hero-editorial text-white py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge badge-blush px-3 py-2 rounded-pill mb-3 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-shield-check text-danger"></i> Atención Farmacéutica Certificada 24/7
                </span>
                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Tu salud no espera: <br>
                    <span style="color: var(--color-primary-subtle);">medicamentos y recetas en tu puerta en 30 min.</span>
                </h1>
                <p class="lead mb-4 text-white-50">
                    Olvida las filas y la incertidumbre de stock. Cotiza tu receta al instante por WhatsApp o explora nuestro catálogo con precios claros y entrega en cadena de frío.
                </p>

                <!-- Píldoras de Búsqueda Rápida de Necesidad Inmediata -->
                <div class="mb-4">
                    <small class="text-white-50 d-block mb-2 fw-semibold">Búsquedas frecuentes de alivio rápido:</small>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="quick-tag" data-query="Paracetamol"><i class="bi bi-capsule text-danger"></i> Dolor de cabeza</span>
                        <span class="quick-tag" data-query="Ibuprofeno"><i class="bi bi-heart-pulse text-danger"></i> Fiebre / Dolor</span>
                        <span class="quick-tag" data-query="Vitamina C"><i class="bi bi-lightning text-danger"></i> Defensas / Gripe</span>
                        <span class="quick-tag" data-query="Protector Solar"><i class="bi bi-sun text-danger"></i> Protector Solar</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="products/" class="btn btn-light btn-lg px-4 rounded-pill fw-bold text-dark shadow-sm">
                        <i class="bi bi-bag-check me-2 text-danger"></i> Explorar Catálogo
                    </a>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>?text=Hola,%20deseo%20cotizar%20una%20receta" target="_blank" class="btn btn-success btn-lg px-4 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-whatsapp me-2"></i> Enviar Foto de Receta
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Tarjeta de Cotización Directa (Orientada al 100% en la Experiencia del Paciente) -->
                <div class="card border-0 shadow-lg rounded-4 text-dark p-4 bg-white">
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="category-icon-wrapper">
                                <i class="bi bi-file-earmark-medical fs-4"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0">Cotización Rápida</h5>
                                <small class="text-muted">Respuesta en menos de 10 minutos</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-3">
                            ¿Tienes el nombre de tu medicamento o una receta? Escríbelo aquí y verificamos stock y precio de inmediato.
                        </p>
                        <form id="form-quick-quote" data-api="api/contact.php">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Medicamento o Consulta</label>
                                <input type="text" name="message" class="form-control rounded-3 py-2" placeholder="Ej. Paracetamol 500mg, Omeprazol..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tu Teléfono / WhatsApp</label>
                                <input type="tel" name="phone" class="form-control rounded-3 py-2" placeholder="Ej. 70000000" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                                <i class="bi bi-send me-1"></i> Consultar Disponibilidad
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Beneficios Clínicos -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-truck fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Delivery en 30 min</h6>
                    <p class="small text-muted mb-0">Cadena de frío controlada</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-shield-check fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">100% Originales</h6>
                    <p class="small text-muted mb-0">Laboratorios certificados</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-clock-history fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Turno 24/7</h6>
                    <p class="small text-muted mb-0">Siempre abiertos para ti</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3">
                    <i class="bi bi-chat-heart fs-1 text-primary mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">Asesoría Gratuita</h6>
                    <p class="small text-muted mb-0">Farmacéuticos titulados</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categorías Destacadas -->
<section class="py-5" style="background-color: var(--color-surface-bg);">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-primary fw-bold text-uppercase small">Cuidado Especializado</span>
                <h2 class="fw-bold mb-0 text-dark">Categorías Esenciales</h2>
            </div>
            <a href="products/" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                Ver Catálogo Completo <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="card card-clinical h-100 p-4 text-center hover-lift">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <i class="bi bi-capsule-pill fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Medicamentos</h5>
                    <p class="small text-muted mb-3">Dolor, antibióticos, digestivos y tratamientos continuos.</p>
                    <a href="products/?category=medicamentos" class="stretched-link text-decoration-none fw-semibold small text-primary">Ver productos &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card card-clinical h-100 p-4 text-center hover-lift">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <i class="bi bi-flower1 fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Dermocosmética</h5>
                    <p class="small text-muted mb-3">Protectores solares, hidratantes y cuidado facial.</p>
                    <a href="products/?category=dermocosmetica" class="stretched-link text-decoration-none fw-semibold small text-primary">Ver productos &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card card-clinical h-100 p-4 text-center hover-lift">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <i class="bi bi-lightning-charge fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Vitaminas & Defensas</h5>
                    <p class="small text-muted mb-3">Colágeno, suplementos, energía y vitalidad.</p>
                    <a href="products/?category=suplementos" class="stretched-link text-decoration-none fw-semibold small text-primary">Ver productos &rarr;</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card card-clinical h-100 p-4 text-center hover-lift">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <i class="bi bi-bandaid fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Primeros Auxilios</h5>
                    <p class="small text-muted mb-3">Tensiómetros, apósitos, gasas y botiquines.</p>
                    <a href="products/?category=primeros-auxilios" class="stretched-link text-decoration-none fw-semibold small text-primary">Ver productos &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Banner Promocional -->
<section class="py-5" style="background-color: var(--color-primary-subtle); border-top: 1px solid var(--color-border-subtle); border-bottom: 1px solid var(--color-border-subtle);">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-danger rounded-pill px-3 py-1 mb-2">Descuento de Turno</span>
                <h3 class="fw-bold mb-1 text-dark">¿Tienes que tomar medicación recurrente?</h3>
                <p class="mb-0 text-muted">Pregunta por nuestro plan de suscripción mensual con hasta 20% de descuento en medicamentos para hipertensión y diabetes.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="offers/" class="btn btn-primary btn-lg px-4 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-tag-fill me-1"></i> Ver Promociones
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/shared/footer.php'; ?>
