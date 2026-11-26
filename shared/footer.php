<?php
declare(strict_types=1);
// Pie de página con identidad contrastada y botón flotante de WhatsApp
?>
<footer class="footer-dark pt-5 pb-3 mt-auto">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Info Farmacia -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon rounded-3 p-2 d-inline-flex">
                        <i class="bi bi-capsule fs-5"></i>
                    </span>
                    <h5 class="fw-bold mb-0 text-white"><?= APP_NAME ?></h5>
                </div>
                <p class="text-white-50 small mb-3">
                    <?= APP_TAGLINE ?>. Experiencia de usuario centrada en la salud de tu familia, atención profesional 24 horas y entrega inmediata.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/<?= APP_WHATSAPP ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-circle social-icon" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Enlaces Rápidos -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3">Navegación</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50">
                    <li><a href="<?= htmlspecialchars(asset_url('', $baseDir)) ?>" class="text-decoration-none">Inicio</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('products/', $baseDir)) ?>" class="text-decoration-none">Catálogo en Vivo</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('offers/', $baseDir)) ?>" class="text-decoration-none">Promociones</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('services/', $baseDir)) ?>" class="text-decoration-none">Servicios Clínicos</a></li>
                    <li><a href="<?= htmlspecialchars(asset_url('branches/', $baseDir)) ?>" class="text-decoration-none">Sucursales & Turnos</a></li>
                </ul>
            </div>

            <!-- Horarios y Contacto -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3">Atención & Contacto</h6>
                <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2">
                    <li><i class="bi bi-clock-history me-2 text-warning"></i> <?= APP_SCHEDULE ?></li>
                    <li><i class="bi bi-telephone-fill me-2 text-white"></i> <?= APP_PHONE ?></li>
                    <li><i class="bi bi-envelope-fill me-2 text-white"></i> <?= APP_EMAIL ?></li>
                    <li><i class="bi bi-truck me-2 text-white"></i> Delivery en 30 minutos</li>
                </ul>
            </div>

            <!-- Boletín AJAX -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-white mb-3">Recibe Ofertas & Salud</h6>
                <p class="text-white-50 small mb-2">Descuentos exclusivos los días de turno y consejos de bienestar.</p>
                <form id="form-newsletter" data-api="<?= htmlspecialchars(asset_url('api/newsletter.php', $baseDir)) ?>">
                    <div class="input-group mb-2">
                        <input type="email" name="email" class="form-control form-control-sm rounded-start-pill border-0" placeholder="tu-correo@ejemplo.com" required>
                        <button class="btn btn-primary btn-sm rounded-end-pill px-3" type="submit">
                            <span class="normal-state"><i class="bi bi-send"></i></span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                    </div>
                    <div id="newsletter-feedback"></div>
                </form>
            </div>
        </div>

        <hr style="border-color: rgba(255,222,242,0.15);" class="my-4">

        <div class="row align-items-center small text-white-50">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <?= APP_NAME ?>. Todos los derechos reservados.
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <span class="badge badge-blush me-2"><i class="bi bi-shield-check me-1"></i> Farmacia Certificada</span>
            </div>
        </div>
    </div>
</footer>

<!-- Botón Flotante Permanente de WhatsApp para Emergencias -->
<a href="https://wa.me/<?= APP_WHATSAPP ?>?text=Hola,%20tengo%20una%20consulta%20urgente%20de%20farmacia" 
   target="_blank" 
   class="floating-whatsapp" 
   aria-label="Contactar a Farmacéutico de Guardia por WhatsApp"
   title="Farmacéutico de Guardia">
    <i class="bi bi-whatsapp fs-3"></i>
</a>

<!-- Toast de Notificaciones Globales -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="globalToast" class="toast align-items-center text-bg-primary border-0 rounded-4" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-medium" id="toastMessage">Acción completada.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS con soporte AJAX y UX Predictiva -->
<script src="<?= htmlspecialchars(asset_url('assets/js/main.js', $baseDir)) ?>"></script>
</body>
</html>
