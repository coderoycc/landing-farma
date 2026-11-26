<?php
declare(strict_types=1);
// Componente de Pie de Página (Footer)
?>
<footer class="bg-dark text-light pt-5 pb-3 mt-auto border-top border-secondary">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Info Farmacia -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon bg-primary text-white rounded-circle p-2 d-inline-flex">
                        <i class="bi bi-capsule fs-5"></i>
                    </span>
                    <h5 class="fw-bold mb-0 text-white"><?= APP_NAME ?></h5>
                </div>
                <p class="text-white-50 small mb-3">
                    <?= APP_TAGLINE ?>. Compromiso médico y farmacéutico de excelencia, brindando calidad, atención 24 horas y confianza a tu alcance.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle social-icon" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>" class="btn btn-sm btn-outline-success rounded-circle social-icon" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Enlaces Rápidos -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3">Navegación</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                    <li><a href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>" class="text-white-50 text-decoration-none hover-white">Inicio</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('products/', $baseDir)) ?>" class="text-white-50 text-decoration-none hover-white">Catálogo de Productos</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('offers/', $baseDir)) ?>" class="text-white-50 text-decoration-none hover-white">Ofertas y Promociones</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('services/', $baseDir)) ?>" class="text-white-50 text-decoration-none hover-white">Servicios Farmacéuticos</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('branches/', $baseDir)) ?>" class="text-white-50 text-decoration-none hover-white">Sucursales y Turnos</a></li>
                </ul>
            </div>

            <!-- Horarios y Contacto -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3">Atención & Contacto</h6>
                <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2">
                    <li><i class="bi bi-clock-history me-2 text-primary"></i> <?= APP_SCHEDULE ?></li>
                    <li><i class="bi bi-telephone-fill me-2 text-primary"></i> <?= APP_PHONE ?></li>
                    <li><i class="bi bi-envelope-fill me-2 text-primary"></i> <?= APP_EMAIL ?></li>
                    <li><i class="bi bi-truck me-2 text-primary"></i> Envíos express a domicilio</li>
                </ul>
            </div>

            <!-- Boletín / Suscripción AJAX -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3">Recibe Ofertas</h6>
                <p class="text-white-50 small mb-2">Suscríbete para recibir descuentos especiales y consejos de salud.</p>
                <form id="form-newsletter" data-api="<?= htmlspecialchars(asset_url('api/newsletter.php', $baseDir)) ?>" class="needs-validation" novalidate>
                    <div class="input-group mb-2">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="tu-correo@ejemplo.com" required>
                        <button class="btn btn-primary btn-sm" type="submit">
                            <span class="normal-state"><i class="bi bi-send"></i></span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                    <div id="newsletter-feedback" class="small"></div>
                </form>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row align-items-center small text-white-50">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <?= APP_NAME ?>. Todos los derechos reservados.
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <span class="me-3">Venta bajo receta médica cuando corresponda</span>
                <i class="bi bi-shield-check text-success"></i> Farmacia Certificada
            </div>
        </div>
    </div>
</footer>

<!-- Toast de Notificaciones Globales -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="globalToast" class="toast align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">Acción completada con éxito.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS con soporte AJAX -->
<script src="<?= htmlspecialchars(asset_url('assets/js/main.js', $baseDir)) ?>"></script>
</body>
</html>
