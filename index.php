<?php
declare(strict_types=1);

$pageTitle = 'Farmacia Bernedo — Salud y Atención Farmacéutica';
$pageDescription = 'Farmacia Bernedo en Av. Arce esq. Pando. Envía tu receta por WhatsApp y recibe respuesta en minutos. Medicamentos originales y cadena de frío garantizada.';
$baseDir = './';
$activePage = 'home';

require_once __DIR__ . '/shared/header.php';
?>

<!-- =========================================================================
     1. HERO LIMPIO Y ENFOCADO (H1 protagonista, buscador y un único CTA)
     ========================================================================= -->
<section class="hero-editorial text-white py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4 g-lg-5">
            <!-- Columna Izquierda: Titular, Subtítulo simple, Buscador y CTA único -->
            <div class="col-lg-6">
                <h1 class="hero-headline mb-3">
                    Tu receta lista en minutos,<br>
                    <span class="hero-headline-soft">sin hacer filas.</span>
                </h1>

                <p class="hero-subtitle mb-4">
                    Medicamentos originales, dermocosmética y cadena de frío garantizada en <?= APP_ADDRESS ?>.
                </p>

                <!-- Buscador Limpio -->
                <form action="products/" method="get" class="hero-search-form mb-4" role="search" aria-label="Buscar medicamentos">
                    <div class="hero-search-box d-flex align-items-center bg-white rounded-pill">
                        <span class="ps-3 pe-2 text-primary d-inline-flex align-items-center">
                            <i class="bi bi-search fs-5"></i>
                        </span>
                        <input type="search"
                               name="q"
                               class="form-control border-0 shadow-none bg-transparent hero-search-input"
                               placeholder="Buscar medicamento o síntoma..."
                               aria-label="Buscar medicamento o síntoma">
                        <button type="submit" class="btn btn-primary rounded-pill hero-search-btn fw-semibold flex-shrink-0">
                            Buscar
                        </button>
                    </div>
                </form>

                <!-- Único CTA Principal: Blanco con texto e ícono magenta -->
                <div>
                    <a href="<?= htmlspecialchars(whatsapp_url('Hola Farmacia Bernedo, quiero enviar mi receta médica para cotizar')) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn rounded-pill btn-hero-rx d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-whatsapp fs-5"></i>
                        <span>Enviar receta</span>
                    </a>
                </div>
            </div>

            <!-- Columna Derecha: Fotografía Natural sin Tinte ni Overlay -->
            <div class="col-lg-6">
                <div class="hero-photo-stage">
                    <img src="<?= htmlspecialchars(asset_url('assets/images/hero-pharmacy.jpg', $baseDir)) ?>"
                         alt="Atención farmacéutica profesional en Farmacia Bernedo"
                         class="img-fluid w-100 hero-photo-clean"
                         fetchpriority="high"
                         decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Franja Discreta de 2 Garantías Debajo del Hero -->
<div class="bg-white border-bottom py-3" style="border-color: var(--color-border-subtle) !important;">
    <div class="container d-flex flex-wrap justify-content-center gap-4 gap-md-5 small text-muted">
        <span class="d-inline-flex align-items-center gap-2">
            <i class="bi bi-stopwatch text-primary"></i>
            <span>Respuesta en <strong class="text-dark">10 minutos</strong> por WhatsApp</span>
        </span>
        <span class="d-inline-flex align-items-center gap-2">
            <i class="bi bi-snow2 text-primary"></i>
            <span><strong class="text-dark">Cadena de frío</strong> y registro sanitario garantizados</span>
        </span>
    </div>
</div>

<!-- =========================================================================
     2. CATEGORÍAS ESENCIALES (Minimalista + Scroll Reveal)
     ========================================================================= -->
<section class="py-5 py-lg-6 bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5" data-reveal>
            <div>
                <p class="section-eyebrow mb-1">Categorías</p>
                <h2 class="section-title mb-0">¿Qué necesitas hoy?</h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="quick-tag" data-query="Paracetamol">Dolor de cabeza</button>
                <button type="button" class="quick-tag" data-query="Ibuprofeno">Gripe</button>
                <button type="button" class="quick-tag" data-query="Protector Solar">Piel</button>
                <button type="button" class="quick-tag" data-query="Vitamina C">Vitaminas</button>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-6 col-lg-3" data-reveal data-reveal-delay="0">
                <a href="products/?category=medicamentos" class="card card-clinical h-100 p-4 text-decoration-none hover-lift">
                    <div class="category-icon-wrapper mb-3">
                        <i class="bi bi-capsule-pill fs-4"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1">Medicamentos</h3>
                    <p class="small text-muted mb-0">Recetas y alivio rápido</p>
                </a>
            </div>
            <div class="col-6 col-lg-3" data-reveal data-reveal-delay="80">
                <a href="products/?category=dermocosmetica" class="card card-clinical h-100 p-4 text-decoration-none hover-lift">
                    <div class="category-icon-wrapper mb-3">
                        <i class="bi bi-droplet-half fs-4"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1">Dermocosmética</h3>
                    <p class="small text-muted mb-0">Cuidado facial y solar</p>
                </a>
            </div>
            <div class="col-6 col-lg-3" data-reveal data-reveal-delay="160">
                <a href="products/?category=suplementos" class="card card-clinical h-100 p-4 text-decoration-none hover-lift">
                    <div class="category-icon-wrapper mb-3">
                        <i class="bi bi-shield-plus fs-4"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1">Vitaminas</h3>
                    <p class="small text-muted mb-0">Defensas y energía</p>
                </a>
            </div>
            <div class="col-6 col-lg-3" data-reveal data-reveal-delay="240">
                <a href="products/?category=primeros-auxilios" class="card card-clinical h-100 p-4 text-decoration-none hover-lift">
                    <div class="category-icon-wrapper mb-3">
                        <i class="bi bi-bandaid fs-4"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-1">Primeros Auxilios</h3>
                    <p class="small text-muted mb-0">Botiquín y curaciones</p>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     3. RECETA EN 3 PASOS (Plano Contraste #ffdef2)
     ========================================================================= -->
<section class="py-5 py-lg-6 section-blush">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 520px;" data-reveal>
            <p class="section-eyebrow mb-1">Sin Formularios</p>
            <h2 class="section-title mb-0">Tu receta en 3 pasos</h2>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4" data-reveal data-reveal-delay="0">
                <div class="bg-white rounded-4 p-4 h-100 border" style="border-color: var(--color-border-subtle) !important;">
                    <span class="step-number mx-auto mb-3">01</span>
                    <h3 class="h6 fw-bold text-dark mb-1">Envía la foto</h3>
                    <p class="small text-muted mb-0">Mándanos tu receta por WhatsApp.</p>
                </div>
            </div>
            <div class="col-md-4" data-reveal data-reveal-delay="100">
                <div class="bg-white rounded-4 p-4 h-100 border" style="border-color: var(--color-border-subtle) !important;">
                    <span class="step-number mx-auto mb-3">02</span>
                    <h3 class="h6 fw-bold text-dark mb-1">Cotizamos en 10 min</h3>
                    <p class="small text-muted mb-0">Confirmamos stock y precio real.</p>
                </div>
            </div>
            <div class="col-md-4" data-reveal data-reveal-delay="200">
                <div class="bg-white rounded-4 p-4 h-100 border" style="border-color: var(--color-border-subtle) !important;">
                    <span class="step-number mx-auto mb-3">03</span>
                    <h3 class="h6 fw-bold text-dark mb-1">Retira sin esperas</h3>
                    <p class="small text-muted mb-0">Tu pedido listo en <?= APP_ADDRESS ?>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     4. RESPALDO CLÍNICO + FOTOGRAFÍA EDITORIAL (Carga Perezosa Lazy)
     ========================================================================= -->
<section class="py-5 py-lg-6 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-reveal>
                <img src="<?= htmlspecialchars(asset_url('assets/images/pharmacy-care.jpg', $baseDir)) ?>"
                     alt="Productos dermocosméticos y cuidado farmacéutico en Farmacia Bernedo"
                     class="img-fluid w-100 rounded-4 shadow-sm img-lazy"
                     loading="lazy"
                     decoding="async">
            </div>

            <div class="col-lg-6" data-reveal data-reveal-delay="120">
                <p class="section-eyebrow mb-1">Confianza Clínica</p>
                <h2 class="section-title mb-4">Cuidamos cada medicamento y a cada paciente.</h2>

                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="trust-icon flex-shrink-0"><i class="bi bi-patch-check-fill"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-0">100% Originales</h3>
                            <p class="small text-muted mb-0">Laboratorios certificados con registro sanitario.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="trust-icon flex-shrink-0"><i class="bi bi-snow2"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-0">Cadena de Frío</h3>
                            <p class="small text-muted mb-0">Control térmico estricto en todo momento.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="trust-icon flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-0">Atención Personalizada</h3>
                            <p class="small text-muted mb-0">Asesoramiento farmacéutico en <?= APP_ADDRESS ?>.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="services/" class="btn btn-primary rounded-pill px-4 fw-semibold btn-touch">
                        Ver Servicios
                    </a>
                    <a href="branches/" class="btn btn-outline-primary rounded-pill px-4 fw-semibold btn-touch">
                        Cómo Llegar
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/shared/footer.php'; ?>
