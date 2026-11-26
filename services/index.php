<?php
declare(strict_types=1);

$pageTitle = 'Servicios Farmacéuticos - FarmaSalud';
$pageDescription = 'Conoce nuestros servicios de atención farmacéutica, toma de presión, delivery 24/7 y preparación magistral.';
$baseDir = '../';
$activePage = 'services';

require_once __DIR__ . '/../shared/header.php';
?>

<div class="bg-primary-subtle py-4 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 fw-bold mb-1 text-primary">Servicios Farmacéuticos</h1>
                <p class="text-muted small mb-0">Cuidado integral de la salud al servicio de tu comunidad</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-md-end mb-0 small">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Servicios</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <!-- Servicio 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="category-icon bg-primary-subtle text-primary rounded-3 p-3 d-inline-block mb-3">
                    <i class="bi bi-truck fs-2"></i>
                </div>
                <h4 class="fw-bold mb-2">Delivery 24 Horas</h4>
                <p class="text-muted small">
                    Envío rápido de medicamentos y productos de urgencia a tu hogar en vehículos aclimatados que preservan la cadena de frío.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><i class="bi bi-check2 text-primary me-2"></i>Cobertura metropolitana</li>
                    <li><i class="bi bi-check2 text-primary me-2"></i>Seguimiento en tiempo real</li>
                    <li><i class="bi bi-check2 text-primary me-2"></i>Pago contra entrega o QR</li>
                </ul>
            </div>
        </div>

        <!-- Servicio 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="category-icon bg-success-subtle text-success rounded-3 p-3 d-inline-block mb-3">
                    <i class="bi bi-activity fs-2"></i>
                </div>
                <h4 class="fw-bold mb-2">Control de Presión y Glucosa</h4>
                <p class="text-muted small">
                    Medición profesional de tensión arterial y prueba rápida de glicemia en sangre capilar por farmacéuticos certificados.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><i class="bi bi-check2 text-success me-2"></i>Equipos de precisión calibrados</li>
                    <li><i class="bi bi-check2 text-success me-2"></i>Registro y cartilla personal</li>
                    <li><i class="bi bi-check2 text-success me-2"></i>Consejería de prevención</li>
                </ul>
            </div>
        </div>

        <!-- Servicio 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="category-icon bg-warning-subtle text-warning-emphasis rounded-3 p-3 d-inline-block mb-3">
                    <i class="bi bi-mortarboard fs-2"></i>
                </div>
                <h4 class="fw-bold mb-2">Asesoría Farmacéutica</h4>
                <p class="text-muted small">
                    Revisión de interacciones farmacológicas, dosificación adecuada y consejos para el correcto cumplimiento del tratamiento.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><i class="bi bi-check2 text-warning me-2"></i>Atención personalizada</li>
                    <li><i class="bi bi-check2 text-warning me-2"></i>Consulta gratuita</li>
                    <li><i class="bi bi-check2 text-warning me-2"></i>Vía presencial o WhatsApp</li>
                </ul>
            </div>
        </div>

        <!-- Servicio 4 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="category-icon bg-info-subtle text-info rounded-3 p-3 d-inline-block mb-3">
                    <i class="bi bi-eyedropper fs-2"></i>
                </div>
                <h4 class="fw-bold mb-2">Fórmulas Magistrales</h4>
                <p class="text-muted small">
                    Elaboración de preparados medicinales y dermatológicos personalizados bajo estricta prescripción médica.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><i class="bi bi-check2 text-info me-2"></i>Laboratorio especializado</li>
                    <li><i class="bi bi-check2 text-info me-2"></i>Materias primas con certificado</li>
                    <li><i class="bi bi-check2 text-info me-2"></i>Control de calidad riguroso</li>
                </ul>
            </div>
        </div>

        <!-- Servicio 5 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="category-icon bg-danger-subtle text-danger rounded-3 p-3 d-inline-block mb-3">
                    <i class="bi bi-shield-plus fs-2"></i>
                </div>
                <h4 class="fw-bold mb-2">Vacunatorio & Inyectables</h4>
                <p class="text-muted small">
                    Aplicación de medicamentos inyectables y vacunas bajo indicación médica con técnicas estériles y seguras.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><i class="bi bi-check2 text-danger me-2"></i>Sala especial higiénica</li>
                    <li><i class="bi bi-check2 text-danger me-2"></i>Personal de enfermería</li>
                    <li><i class="bi bi-check2 text-danger me-2"></i>Desecho bioseguro</li>
                </ul>
            </div>
        </div>

        <!-- Servicio 6 -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-lift">
                <div class="category-icon bg-secondary-subtle text-dark rounded-3 p-3 d-inline-block mb-3">
                    <i class="bi bi-building-check fs-2"></i>
                </div>
                <h4 class="fw-bold mb-2">Convenios Corporativos</h4>
                <p class="text-muted small">
                    Planes de beneficios en medicamentos y botiquines empresariales para empresas, seguros e instituciones.
                </p>
                <ul class="list-unstyled small text-muted mb-4">
                    <li><i class="bi bi-check2 text-dark me-2"></i>Facturación y crédito mensual</li>
                    <li><i class="bi bi-check2 text-dark me-2"></i>Descuentos corporativos</li>
                    <li><i class="bi bi-check2 text-dark me-2"></i>Dotación periódica</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
