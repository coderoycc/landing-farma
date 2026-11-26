<?php
declare(strict_types=1);
// Pie de página sobrio con logo oficial blanco y botón flotante expandible en hover (se oculta al llegar al footer)
?>
<footer class="footer-dark pt-5 pb-4 mt-auto" id="siteFooter">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Identidad Farmacia Bernedo (Logo Oficial en Blanco) -->
            <div class="col-lg-4 col-md-6">
                <a href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>" class="text-decoration-none d-inline-block mb-3">
                    <?= render_brand_logo('white', 'footer', $baseDir) ?>
                </a>
                <p class="text-white-50 small mb-3">
                    <?= APP_TAGLINE ?>. Medicamentos originales con registro sanitario y preservación garantizada de cadena de frío.
                </p>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background-color: rgba(255, 222, 242, 0.08); border: 1px solid rgba(255, 222, 242, 0.16);">
                    <i class="bi bi-patch-check-fill text-success fs-5"></i>
                    <span class="small text-white">Atención farmacéutica certificada</span>
                </div>
            </div>

            <!-- Navegación -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3 small" style="letter-spacing: 0.08em;">Explorar</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>" class="text-decoration-none">Inicio</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('products/', $baseDir)) ?>" class="text-decoration-none">Catálogo</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('offers/', $baseDir)) ?>" class="text-decoration-none">Promociones</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('services/', $baseDir)) ?>" class="text-decoration-none">Servicios</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('branches/', $baseDir)) ?>" class="text-decoration-none">Ubicación</a></li>
                </ul>
            </div>

            <!-- Datos Oficiales Farmacia Bernedo -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3 small" style="letter-spacing: 0.08em;">Farmacia Bernedo</h6>
                <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2 mb-0">
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-geo-alt-fill text-primary mt-1"></i>
                        <span><?= APP_ADDRESS ?></span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-telephone-fill text-white mt-1"></i>
                        <span>Teléfono fijo: <a href="tel:<?= APP_PHONE ?>" class="text-decoration-none"><?= APP_PHONE ?></a></span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-whatsapp text-success mt-1"></i>
                        <span>Celular: <a href="<?= htmlspecialchars(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none"><?= APP_MOBILE ?></a></span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="bi bi-envelope-fill text-white-50 mt-1"></i>
                        <span><?= APP_EMAIL ?></span>
                    </li>
                </ul>
            </div>

            <!-- Atención Directa por WhatsApp -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3 small" style="letter-spacing: 0.08em;">Recetas & Consultas</h6>
                <p class="text-white-50 small mb-3">
                    ¿Necesitas verificar stock o cotizar una receta médica? Escríbenos directo por WhatsApp.
                </p>
                <a href="<?= htmlspecialchars(whatsapp_url('Hola Farmacia Bernedo, adjunto mi consulta o receta médica')) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-success w-100 rounded-pill fw-semibold btn-touch d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-whatsapp fs-5"></i> Cotizar Receta
                </a>
            </div>
        </div>

        <hr style="border-color: rgba(255,222,242,0.14);" class="my-4">

        <div class="row align-items-center small text-white-50 g-2">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <?= APP_NAME ?>. Todos los derechos reservados.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="badge badge-blush rounded-pill px-3 py-1">
                    <i class="bi bi-geo-alt-fill me-1"></i> <?= APP_ADDRESS ?>
                </span>
            </div>
        </div>
    </div>
</footer>

<!-- Botón Flotante de WhatsApp -> Solo icono por defecto; en hover desktop se expande mostrando "Cotizar receta"; se oculta al llegar al footer -->
<a href="<?= htmlspecialchars(whatsapp_url('Hola Farmacia Bernedo, quiero cotizar una receta médica')) ?>"
   target="_blank"
   rel="noopener noreferrer"
   id="floatingWhatsappBtn"
   class="floating-whatsapp-pill"
   aria-label="Cotizar receta por WhatsApp (<?= APP_MOBILE ?>)"
   title="Cotizar receta">
    <span class="floating-whatsapp-pill__icon">
        <i class="bi bi-whatsapp fs-4"></i>
    </span>
    <span class="floating-whatsapp-pill__text">Cotizar receta</span>
</a>

<!-- Toast de Notificaciones Globales -->
<div class="toast-container position-fixed bottom-0 start-0 p-3" style="z-index: 1080;">
    <div id="globalToast" class="toast align-items-center text-bg-primary border-0 rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-medium" id="toastMessage">Acción completada.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS -->
<script src="<?= htmlspecialchars(asset_url('assets/js/main.js', $baseDir)) ?>"></script>
</body>
</html>
