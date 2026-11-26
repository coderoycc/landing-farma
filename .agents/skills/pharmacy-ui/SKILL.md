---
name: pharmacy-ui
description: "Sistema de diseño, identidad visual y reglas de experiencia de usuario (UX) para FarmaSalud / Land-Far. Trabaja en sincronía con la skill 'impeccable' para erradicar patrones genéricos (AI slop) y garantizar acabados de nivel director de arte con alta conversión y confianza clínica."
---

# FarmaSalud — UI & UX Design System Skill

Esta skill define la identidad visual humana, el sistema de diseño y las reglas de interacción para la landing de farmacia **land-far**, evitando fórmulas repetitivas ("AI slop", gradientes violeta genéricos, cards idénticas sin alma).

---

## 1. Paleta de Color & Dirección Cromática

La identidad visual rompe con el cliché del azul genérico o verde común, usando un contraste editorial sofisticado y enérgico:

| Rol | Token / Valor | Uso |
|---|---|---|
| **Rojo Principal** | `#de0055` | Color insignia (Primary Brand). Botones de acción, llamadas a la acción (CTA), badges clave, acentos de urgencia médica positiva. |
| **Blanco Contraste / Blush** | `#ffdef2` | Superficies suaves, tarjetas destacadas, fondos de alerta amistosa, borders sutiles y estados hover luminosos. |
| **Negro Profundo (Dark)** | `#111116` / `#1c0d15` | Tipografía principal, footers sobrios, contrastes de alta gama. |
| **Blanco Puro** | `#ffffff` | Superficie limpia de lectura y tarjetas clínicas. |
| **Acento Confianza (Clínico)** | `#00a86b` | Indicadores de stock activo, confirmación de receta y WhatsApp oficial. |
| **Acento Oro Cálido** | `#e6a100` | Avisos de turnos 24 horas y promociones limitadas. |

---

## 2. Reglas Anti-"AI Slop" (Diseño Humano y Auténtico)

1. **Cero gradientes genéricos:** Nada de fondos azul-a-púrpura de IA. Se utiliza color sólido contundente `#de0055`, planos contrastados con `#ffdef2` y tipografías proporcionadas.
2. **Jerarquía visual intencional:** El ojo del usuario nunca debe dudar. Primero la necesidad médica inmediata (buscador rápido o receta por WhatsApp), segundo las ventajas reales (tiempo de entrega, turnos 24h), tercero productos y promociones.
3. **Microinteracciones y animaciones suaves:**
   - Transiciones desaceleradas (`cubic-bezier(0.16, 1, 0.3, 1)`).
   - Efectos `hover-lift` suaves (traslación sutil de -3px con elevación de sombra difusa).
   - Cero movimientos bruscos o parpadeos.
4. **Textos útiles y empáticos:** Evitar frases vacías como *"La mejor solución para tus necesidades"*. Usar lenguaje orientado a la salud real: *"Envía la foto de tu receta por WhatsApp y te respondemos en 10 minutos"*, *"Medicamentos de cadena de frío con entrega garantizada"*.

---

## 3. Experiencia de Usuario (UX) Orientada al Paciente

1. **Búsqueda con sugerencias rápidas:** Si el usuario no sabe el nombre exacto, el buscador sugiere categorías de alivio rápido (*Dolor de cabeza*, *Gripe*, *Dermocosmética*, *Vitaminas*).
2. **Acceso de Emergencia 24/7 permanente:** Botón flotante de WhatsApp y barra superior con turno de guardia visible en móviles y desktop.
3. **Flujo de Receta sin fricción:** Botón directo para cotizar mediante foto en WhatsApp, evitando formularios largos innecesarios cuando alguien se siente mal.
4. **100% Responsivo & Mobile First:** En móviles los botones principales tienen altura mínima accesible (48px) para toque con una sola mano.

---

## 4. Integración con `impeccable`

- **Comandos Impeccable sugeridos:**
  - `/impeccable polish`: Verifica contrastes WCAG, estados `:hover` y `:focus-visible`.
  - `/impeccable bolder`: Eleva los bloques principales si se vuelven planos.
  - `/impeccable audit`: Comprueba accesibilidad y rendimiento en dispositivos móviles.
- **Archivos de contexto:** Consultar siempre [DESIGN.md](file:///home/julio-cori/personal/land-far/DESIGN.md) y [PRODUCT.md](file:///home/julio-cori/personal/land-far/PRODUCT.md) antes de crear o alterar nuevas interfaces.
