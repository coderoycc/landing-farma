/**
 * JavaScript y soporte AJAX para Land-Far
 */

document.addEventListener('DOMContentLoaded', () => {
    // Inicializar manejadores
    initQuickQuote();
    initNewsletter();
    initContactForm();
    initProductCatalog();
});

/**
 * Toast Helper
 */
function showToast(message, type = 'primary') {
    const toastEl = document.getElementById('globalToast');
    const toastMsg = document.getElementById('toastMessage');
    if (!toastEl || !toastMsg) return;

    toastEl.className = `toast align-items-center text-bg-${type} border-0`;
    toastMsg.textContent = message;

    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
}

/**
 * AJAX: Formulario de Cotización Rápida (Home)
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
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Enviando...';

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
            showToast('Error de conexión al procesar la solicitud.', 'danger');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

/**
 * AJAX: Suscripción a Newsletter (Footer)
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
        normalState.classList.add('d-none');
        spinner.classList.remove('d-none');
        feedback.innerHTML = '';

        try {
            const formData = new FormData(form);
            const response = await fetch(api, {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                feedback.innerHTML = `<span class="text-success">${data.message}</span>`;
                showToast(data.message, 'success');
                form.reset();
            } else {
                feedback.innerHTML = `<span class="text-danger">${data.message}</span>`;
            }
        } catch (error) {
            feedback.innerHTML = '<span class="text-danger">Error de conexión. Inténtalo de nuevo.</span>';
        } finally {
            submitBtn.disabled = false;
            normalState.classList.remove('d-none');
            spinner.classList.add('d-none');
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
        normalState.classList.add('d-none');
        spinner.classList.remove('d-none');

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
            normalState.classList.remove('d-none');
            spinner.classList.add('d-none');
        }
    });
}

/**
 * AJAX: Carga y Filtrado Dinámico de Productos en Catálogo
 */
function initProductCatalog() {
    const grid = document.getElementById('productsGrid');
    const searchInput = document.getElementById('productSearchInput');
    const categorySelect = document.getElementById('productCategorySelect');
    const countEl = document.getElementById('productCount');
    const loadingEl = document.getElementById('productsLoading');

    if (!grid) return;

    const apiBase = grid.getAttribute('data-api');

    // Parse URL params si viene ?category=...
    const urlParams = new URLSearchParams(window.location.search);
    const initialCategory = urlParams.get('category');
    if (initialCategory && categorySelect) {
        categorySelect.value = initialCategory;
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
                <div class="col-12 text-center py-4">
                    <p class="text-danger mb-0">Hubo un problema al cargar los productos. Por favor recarga la página.</p>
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
                    <i class="bi bi-emoji-neutral fs-1 text-muted d-block mb-2"></i>
                    <h5 class="fw-semibold text-muted">No se encontraron productos</h5>
                    <p class="small text-muted">Intenta con otro término de búsqueda o categoría.</p>
                </div>
            `;
            return;
        }

        grid.innerHTML = items.map(item => `
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 product-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary-subtle text-primary rounded-pill small">${item.badge}</span>
                        <span class="text-success small fw-semibold"><i class="bi bi-check2-circle"></i> Disponible</span>
                    </div>
                    <div class="text-center py-3">
                        <div class="category-icon mx-auto bg-light text-primary rounded-circle mb-2">
                            <i class="bi ${item.icon || 'bi-capsule'} fs-2"></i>
                        </div>
                        <small class="text-muted d-block">${item.laboratory}</small>
                        <h6 class="fw-bold mb-1 text-dark">${item.name}</h6>
                    </div>
                    <p class="small text-muted mb-3 flex-grow-1">${item.description}</p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="fs-5 fw-bold text-primary">${item.currency} ${Number(item.price).toFixed(2)}</span>
                        <a href="https://wa.me/59170000000?text=Hola,%20quisiera%20pedir%20${encodeURIComponent(item.name)}" 
                           target="_blank" 
                           class="btn btn-outline-success btn-sm rounded-pill px-3">
                            <i class="bi bi-whatsapp"></i> Pedir
                        </a>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // Eventos con debounce para búsqueda
    let debounceTimer;
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchProducts, 300);
        });
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', fetchProducts);
    }

    // Carga inicial
    fetchProducts();
}
