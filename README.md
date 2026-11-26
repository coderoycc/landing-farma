# Land-Far — Landing Page de Farmacias

Proyecto de landing page moderna para farmacias y droguerías, desarrollado con **PHP 8**, **Bootstrap 5.3**, **Bootstrap Icons** y **AJAX**.

---

## 📁 Estructura del Proyecto

El proyecto sigue una arquitectura limpia basada en directorios para cada ruta y separación de componentes compartidos:

```text
land-far/
├── index.php                 # Página de inicio / Hero landing
├── products/                 # Catálogo interactivo de medicamentos
│   └── index.php
├── offers/                   # Ofertas y promociones especiales
│   └── index.php
├── services/                 # Servicios farmacéuticos (delivery 24/7, presión, etc.)
│   └── index.php
├── branches/                 # Sucursales, turnos y ubicación
│   └── index.php
├── contact/                  # Formulario de contacto y cotización de recetas
│   └── index.php
├── shared/                   # Componentes reutilizables
│   ├── config.php            # Constantes globales y helpers de rutas
│   ├── header.php            # Head, meta tags, fuentes y estilos
│   ├── navbar.php            # Barra de navegación responsive y topbar de urgencias
│   └── footer.php            # Pie de página, suscripción AJAX y toast global
├── api/                      # Endpoints AJAX (JSON)
│   ├── products.php          # Filtrado y búsqueda de productos
│   ├── contact.php           # Procesamiento de mensajes y cotizaciones
│   └── newsletter.php        # Suscripción al boletín de ofertas
└── assets/                   # Recursos estáticos
    ├── css/
    │   └── styles.css        # Estilos personalizados de identidad farmacéutica
    ├── js/
    │   └── main.js           # Lógica AJAX (fetch API), filtros en vivo y toasts
    └── images/               # Directorio para logotipo, banners e imágenes
```

---

## 🚀 Características Principales

1. **Enrutamiento Limpio por Carpetas:**
   - Cada sección cuenta con su propio subdirectorio y un archivo `index.php`, lo que permite URLs limpias (`/products/`, `/offers/`, etc.) sin requerir configuraciones complejas de `.htaccess`.

2. **Componentes Compartidos:**
   - La cabecera, navegación y pie de página están centralizados en `shared/`, lo que facilita cambios globales en el diseño o datos de contacto en un único punto.

3. **Interacciones AJAX:**
   - **Búsqueda en tiempo real:** En `products/`, el catálogo se filtra al escribir o cambiar la categoría consultando `api/products.php` sin recargar la página.
   - **Cotización y Contacto:** Envíos asíncronos en `index.php` y `contact/` procesados por `api/contact.php`.
   - **Boletín:** Suscripción por correo en el footer procesada por `api/newsletter.php`.

4. **Integración con WhatsApp:**
   - Enlaces directos para solicitar pedidos y enviar recetas por WhatsApp con mensajes pre-cargados.

---

## 💻 Cómo Ejecutar en Local

Para iniciar el servidor de desarrollo integrado de PHP:

```bash
cd land-far
php -S localhost:8000
```

Luego abre tu navegador en `http://localhost:8000`.
