<?php
declare(strict_types=1);

$pageTitle = 'Contacto & Ubicación - FarmaSalud';
$pageDescription = 'Contáctanos para consultas sobre recetas médicas, envíos a domicilio o asesoría farmacéutica.';
$baseDir = '../';
$activePage = 'contact';

require_once __DIR__ . '/../shared/header.php';
?>

<div class="bg-primary-subtle py-4 border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 fw-bold mb-1 text-primary">Contáctanos</h1>
                <p class="text-muted small mb-0">Estamos aquí para resolver tus dudas y atender tus pedidos</p>
            </div>
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-md-end mb-0 small">
                        <li class="breadcrumb-item"><a href="../">Inicio</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contacto</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- Formulario AJAX de Contacto -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h4 class="fw-bold mb-3 text-dark">Envíanos un mensaje</h4>
                <p class="text-muted small mb-4">Completa el formulario y nuestro equipo farmacéutico se comunicará contigo a la brevedad.</p>

                <form id="contactForm" data-api="../api/contact.php" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-3" placeholder="Ej. Juan Pérez" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-3" placeholder="juan@ejemplo.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Teléfono / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control rounded-3" placeholder="Ej. 70000000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Motivo de Consulta</label>
                            <select name="subject" class="form-select rounded-3">
                                <option value="cotizacion">Cotización de Receta / Medicamento</option>
                                <option value="delivery">Consulta sobre Envíos</option>
                                <option value="consulta_medica">Orientación Farmacéutica</option>
                                <option value="reclamo">Sugerencias o Reclamos</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Mensaje o Detalle <span class="text-danger">*</span></label>
                            <textarea name="message" rows="4" class="form-control rounded-3" placeholder="Indica el nombre de los medicamentos, dosis o consulta..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm">
                                <span class="normal-state"><i class="bi bi-send me-1"></i> Enviar Mensaje</span>
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Información de contacto directa -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white h-100">
                <h4 class="fw-bold mb-4">Información Directa</h4>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-telephone-fill fs-3 text-warning"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Teléfonos de Urgencias</h6>
                        <p class="mb-0 text-white-50 small"><?= APP_PHONE ?></p>
                        <p class="mb-0 text-white-50 small">(+591) 2 244-1000</p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-whatsapp fs-3 text-success bg-white rounded-circle p-1"></i>
                    <div>
                        <h6 class="fw-bold mb-1">WhatsApp Farmacéutico</h6>
                        <p class="mb-0 text-white-50 small">Atención directa para cotización y envío inmediato de recetas.</p>
                        <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-light btn-sm rounded-pill mt-2 fw-semibold text-success">
                            Escribir al WhatsApp
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-envelope-fill fs-3 text-warning"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Correo Electrónico</h6>
                        <p class="mb-0 text-white-50 small"><?= APP_EMAIL ?></p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-clock-fill fs-3 text-warning"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Horario de Atención</h6>
                        <p class="mb-0 text-white-50 small"><?= APP_SCHEDULE ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../shared/footer.php'; ?>
