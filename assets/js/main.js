/**
 * FarmaSalud — JavaScript de Alta Conversión y UX Predictiva
 */

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initFloatingWhatsappVisibility();
    initQuickQuote();
    initNewsletter();
    initContactForm();
    initProductCatalog();
    initQuickFilterTags();
});

/**
 * Oculta el botón flotante de WhatsApp cuando el usuario llega al footer
 */
function initFloatingWhatsappVisibility() {
    const floatBtn = document.getElementById('floatingWhatsappBtn');
    const footer = document.getElementById('siteFooter');
    if (!floatBtn || !footer || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            floatBtn.classList.toggle('is-hidden', entry.isIntersecting);
        });
    }, {
        threshold: 0.05
    });

    observer.observe(footer);
}

/**
 * Carga perezosa visual al scrollear (Scroll Reveal con IntersectionObserver)
 */
function initScrollReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach(el => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const delay = parseInt(el.getAttribute('data-reveal-delay') || '0', 10);
            setTimeout(() => {
                el.classList.add('is-visible');
            }, delay);
            obs.unobserve(el);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    items.forEach(el => observer.observe(el));
}

/**
 * Toast Helper Suave
 */
function showToast(message, type = 'primary') {
    const toastEl = document.getElementById('globalToast');
    const toastMsg = document.getElementById('toastMessage');
    if (!toastEl || !toastMsg) return;

    toastEl.className = `toast align-items-center text-bg-${type} border-0 shadow-lg`;
    toastMsg.textContent = message;

    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
}

/**
 * Píldoras de búsqueda rápida de síntomas (UX para resolver necesidad inmediata)
 */
function initQuickFilterTags() {
    const tags = document.querySelectorAll('.quick-tag');
    const searchInput = document.getElementById('productSearchInput');

    tags.forEach(tag => {
        tag.addEventListener('click', () => {
            const query = tag.getAttribute('data-query');
            if (searchInput) {
                searchInput.value = query;
                searchInput.dispatchEvent(new Event('input'));
                tags.forEach(t => t.classList.remove('active'));
                tag.classList.add('active');
            } else {
                // Si está en home u otra página, redirigir a catálogo con la búsqueda
                window.location.href = `products/?q=${encodeURIComponent(query)}`;
            }
        });
    });
}

/**
 * AJAX: Cotización de Receta Rápida (Home)
 */
function initQuickQuote() {
    const form = document.getElementById('form-quick-quote');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const api = form.getAttribute('data-api');
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Verificando disponibilidad...';

        try {
            const formData = new FormData(form);
            const response = await fetch(api, {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                form.reset();
            } else {
                showToast(data.message || 'Error al enviar cotización', 'danger');
            }
        } catch (error) {
            showToast('Error de conexión. Inténtalo de nuevo o contáctanos por WhatsApp.', 'danger');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

/**
 * AJAX: Suscripción a Promociones
 */
function initNewsletter() {
    const form = document.getElementById('form-newsletter');
    const feedback = document.getElementById('newsletter-feedback');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const api = form.getAttribute('data-api');
        const submitBtn = form.querySelector('button[type="submit"]');
        const normalState = submitBtn.querySelector('.normal-state');
        const spinner = submitBtn.querySelector('.spinner-border');

        submitBtn.disabled = true;
        if (normalState) normalState.classList.add('d-none');
        if (spinner) spinner.classList.remove('d-none');
        if (feedback) feedback.innerHTML = '';

        try {
            const formData = new FormData(form);
            const response = await fetch(api, {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                if (feedback) feedback.innerHTML = `<span class="text-success small">${data.message}</span>`;
                showToast(data.message, 'success');
                form.reset();
            } else {
                if (feedback) feedback.innerHTML = `<span class="text-danger small">${data.message}</span>`;
            }
        } catch (error) {
            if (feedback) feedback.innerHTML = '<span class="text-danger small">Error al conectar con el servidor.</span>';
        } finally {
            submitBtn.disabled = false;
            if (normalState) normalState.classList.remove('d-none');
            if (spinner) spinner.classList.add('d-none');
        }
    });
}

/**
 * AJAX: Formulario de Contacto
 */
function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const api = form.getAttribute('data-api');
        const submitBtn = form.querySelector('button[type="submit"]');
        const normalState = submitBtn.querySelector('.normal-state');
        const spinner = submitBtn.querySelector('.spinner-border');

        submitBtn.disabled = true;
        if (normalState) normalState.classList.add('d-none');
        if (spinner) spinner.classList.remove('d-none');

        try {
            const formData = new FormData(form);
            const response = await fetch(api, {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                showToast(data.message, 'success');
                form.reset();
            } else {
                showToast(data.message || 'Error al procesar el mensaje.', 'danger');
            }
        } catch (error) {
            showToast('Error de red al enviar el formulario.', 'danger');
        } finally {
            submitBtn.disabled = false;
            if (normalState) normalState.classList.remove('d-none');
            if (spinner) spinner.classList.add('d-none');
        }
    });
}

/**
 * AJAX: Catálogo de Productos con Búsqueda en Tiempo Real
 */
function initProductCatalog() {
    const grid = document.getElementById('productsGrid');
    const searchInput = document.getElementById('productSearchInput');
    const categorySelect = document.getElementById('productCategorySelect');
    const countEl = document.getElementById('productCount');
    const loadingEl = document.getElementById('productsLoading');

    if (!grid) return;

    const apiBase = grid.getAttribute('data-api');

    // Inicializar con parámetro de URL si existe (?q=... o ?category=...)
    const urlParams = new URLSearchParams(window.location.search);
    const initialCategory = urlParams.get('category');
    const initialQuery = urlParams.get('q');

    if (initialCategory && categorySelect) {
        categorySelect.value = initialCategory;
    }
    if (initialQuery && searchInput) {
        searchInput.value = initialQuery;
    }

    async function fetchProducts() {
        if (loadingEl) loadingEl.classList.remove('d-none');

        const q = searchInput ? searchInput.value.trim() : '';
        const cat = categorySelect ? categorySelect.value : '';
        const url = `${apiBase}?q=${encodeURIComponent(q)}&category=${encodeURIComponent(cat)}`;

        try {
            const response = await fetch(url);
            const result = await response.json();

            if (result.success) {
                renderProducts(result.data);
                if (countEl) countEl.textContent = result.total;
            }
        } catch (error) {
            grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <p class="text-danger mb-0">No se pudo cargar el catálogo. Por favor recarga la página.</p>
                </div>
            `;
        } finally {
            if (loadingEl) loadingEl.classList.add('d-none');
        }
    }

    function renderProducts(items) {
        if (!items || items.length === 0) {
            grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="category-icon-wrapper mx-auto mb-3">
                        <i class="bi bi-search fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">No encontramos ese producto exacto</h5>
                    <p class="text-muted small mb-3">¿Tienes la receta médica o buscas un genérico equivalente?</p>
                    <a href="https://web.whatsapp.com/send?phone=59176160999&text=Hola%20Farmacia%20Bernedo,%20no%20encontr%C3%A9%20un%20producto%20en%20el%20cat%C3%A1logo,%20%C2%BFpueden%20ayudarme%3F" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="btn btn-primary rounded-pill px-4 btn-sm">
                        <i class="bi bi-whatsapp me-1"></i> Consultar a un Farmacéutico
                    </a>
                </div>
            `;
            return;
        }

        grid.innerHTML = items.map(item => `
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 product-card p-3 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge badge-blush rounded-pill px-2 py-1 small">${item.badge}</span>
                        <span class="text-success small fw-semibold"><i class="bi bi-check2-circle"></i> En Stock</span>
                    </div>
                    <div class="text-center py-3">
                        <div class="category-icon-wrapper mx-auto mb-3">
                            <i class="bi ${item.icon || 'bi-capsule'} fs-2"></i>
                        </div>
                        <span class="badge bg-light text-muted border mb-1 small">${item.laboratory}</span>
                        <h6 class="fw-bold mb-1 text-dark">${item.name}</h6>
                    </div>
                    <p class="small text-muted mb-3 flex-grow-1">${item.description}</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                        <span class="fs-5 fw-bold text-primary">${item.currency} ${Number(item.price).toFixed(2)}</span>
                        <a href="https://web.whatsapp.com/send?phone=59176160999&text=Hola%20Farmacia%20Bernedo,%20quisiera%20pedir%20${encodeURIComponent(item.name)}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> Pedir
                        </a>
                    </div>
                </div>
            </div>
        `).join('');
    }

    let debounceTimer;
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchProducts, 280);
        });
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', fetchProducts);
    }

    fetchProducts();
}
