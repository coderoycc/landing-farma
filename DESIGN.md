# FarmaSalud — DESIGN.md (Sistema de Diseño)

Sistema de tokens y dirección de arte para **FarmaSalud / Land-Far**. Diseñado para trabajar con las skills `pharmacy-ui` e `impeccable`.

---

## 1. Tokens de Color

```css
:root {
    /* Marca Principal */
    --color-primary: #de0055;             /* Frambuesa clínico / Crimson enérgico */
    --color-primary-hover: #b80045;       /* Hover oscuro */
    --color-primary-subtle: #ffdef2;      /* Blanco contraste / Blush rosado suave */
    --color-primary-glow: rgba(222, 0, 85, 0.18);

    /* Neutros & Superficie */
    --color-dark: #111116;                /* Negro tinta para titulares */
    --color-dark-surface: #1a0f16;        /* Negro con matiz ciruela para footer */
    --color-text-main: #2b2b36;           /* Texto lectura alta legibilidad */
    --color-text-muted: #6f6f82;          /* Texto secundario y etiquetas */
    --color-surface-bg: #fffbfd;          /* Fondo base ultra suave */
    --color-card-bg: #ffffff;             /* Fondo de tarjetas */
    --color-border-subtle: #f5d4e7;       /* Bordes delicados con tono de contraste */

    /* Acentos Funcionales de Salud */
    --color-success: #00a86b;             /* Verde médico de disponibilidad */
    --color-warning: #e6a100;             /* Dorado de turnos y promociones */
    --color-danger: #de0055;              /* Urgencias */
}
```

---

## 2. Tipografía y Escala

- **Familia tipográfica principal:** `'Plus Jakarta Sans', system-ui, -apple-system, sans-serif`
- **Títulos:** Pesos 700 y 800 con `letter-spacing: -0.02em` para un impacto editorial nítido y moderno.
- **Cuerpo:** Peso 400 y 500 con interlineado generoso `1.6` para máxima legibilidad médica.
- **Micro-copy & Badges:** Peso 600 en mayúsculas pequeñas o píldoras con radio completo (`rounded-pill`).

---

## 3. Animaciones y Suavidad (Motion System)

- **Curva de aceleración:** `cubic-bezier(0.16, 1, 0.3, 1)` (efecto muelle suave natural).
- **Duraciones:**
  - Microinteracción de botón/badge: `180ms`
  - Elevación de tarjeta (`hover-lift`): `280ms`
  - Transición de modales y toasts: `320ms`
- **Elevación y sombras:**
  - `shadow-subtle`: `0 2px 8px rgba(17, 17, 22, 0.04)`
  - `shadow-hover`: `0 14px 28px rgba(222, 0, 85, 0.09), 0 4px 10px rgba(17, 17, 22, 0.04)`

---

## 4. Filosofía Anti-Slop de Farmacia

1. **Evitar:** Tarjetas con bordes brillantes multicolores, fondos oscuros genéricos de IA, iconos flotantes sin función.
2. **Priorizar:** Claridad clínica absoluta, confianza, botones de WhatsApp rápidos para recetas, tiempos reales de atención y stock verificado.
