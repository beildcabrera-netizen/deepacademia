# Checklist de Experiencia de Usuario (UX): Calidad de Requisitos

**Propósito**: Verificar que los requisitos de interfaz de usuario están completamente definidos, son medibles, y cubren todos los escenarios de interacción
**Creado**: 2026-07-26
**Feature**: [spec.md](../spec.md)
**Constitución**: [.specify/memory/constitution.md](../../.specify/memory/constitution.md)

---

## Paleta de Colores (§Design System)

- [ ] CHK065: ¿Los 6 colores de la paleta están definidos con códigos hexadecimales exactos en la especificación? [Claridad, Constitución §Design System]
- [ ] CHK066: ¿Está definido qué color se usa para cada tipo de interfaz (¿fondo general? ¿botones primarios? ¿alertas? ¿éxito?)? [Claridad, Constitución §Design System]
- [ ] CHK067: ¿Los colores de texto (negro #000000, gris #7E7E7E, blanco #FFFFFF) tienen casos de uso definidos? [Claridad, Constitución §Design System]

## Tipografía (§Design System)

- [ ] CHK068: ¿La fuente Inter está especificada como carga local (no CDN) con formato woff2? [Claridad, Constitución §Design System]
- [ ] CHK069: ¿La jerarquía tipográfica define tamaños y pesos exactos para títulos, subtítulos y cuerpo? [Claridad, Constitución §Design System]
- [ ] CHK070: ¿Está definido qué fuentes se usan en la impresión térmica (¿ESC/POS tiene restricciones tipográficas)? [Gap, Edge Case]

## Layout y Estructura (§Design System — Layout)

- [ ] CHK071: ¿El sidebar tiene dimensiones exactas especificadas (¿ancho? ¿fijo o responsive?)? [Claridad, Constitución §Design System]
- [ ] CHK072: ¿El grid principal define el número de columnas y su comportamiento responsive? [Claridad, Constitución §Design System]
- [ ] CHK073: ¿El breakpoint responsive está definido con un valor exacto (≤ 768px)? [Claridad, Constitución §Design System]
- [ ] CHK074: ¿Está definido qué ocurre con el sidebar en pantallas ≤ 768px (¿overlay? ¿hamburger? ¿se oculta?)? [Completeness, Decision D062]

## Tarjetas (§Design System)

- [ ] CHK075: ¿El border-radius de las tarjetas está definido con un valor exacto (20px)? [Claridad, Constitución §Design System]
- [ ] CHK076: ¿Está definido el color de fondo de las tarjetas (#FFFFFF)? [Claridad, Constitución §Design System]
- [ ] CHK077: ¿La sombra de las tarjetas está cuantificada (¿offset? ¿blur? ¿color?) o solo descrita como "sutil"? [Ambiguity, Constitución §Design System]
- [ ] CHK078: ¿El efecto hover de las tarjetas está definido con propiedades CSS específicas (¿elevación? ¿cambio de sombra? ¿transición?)? [Claridad, Constitución §Design System]

## Interactividad (§VIII — Experiencia de Usuario)

- [ ] CHK079: ¿El BarcodeListener define que funciona desde CUALquier pantalla sin interrumpir el flujo actual? [Claridad, Spec §FR-022]
- [ ] CHK080: ¿Está definido el comportamiento del focus después de procesar un escaneo (¿regresa al elemento anterior?)? [Completeness, Decision D023]
- [ ] CHK081: ¿Los sonidos diferenciados (éxito vs error) están especificados con archivos de audio concretos? [Claridad, Spec §FR-022]
- [ ] CHK082: ¿El tiempo de respuesta del escaneo está cuantificado (¿< 100ms end-to-end?)? [Claridad, Spec §SC-002, SC-006]
- [ ] CHK083: ¿Está definido qué tipo de feedback visual se muestra al escanear (¿toast? ¿modal? ¿inline?)? [Claridad, Spec §FR-022]

## Impresión (§VIII)

- [ ] CHK084: ¿El método primario de impresión (WebUSB + ESC/POS) está documentado con el protocolo exacto? [Claridad, Constitución §VIII]
- [ ] CHK085: ¿El fallback a PDF está especificado como alternativa automática cuando no hay impresora? [Claridad, Spec §FR-040, Decision D042]
- [ ] CHK086: ¿Está definido el comportamiento cuando la impresora reporta error (¿papel agotado? ¿desconectada?)? [Completeness, Spec §FR-039, Decision D041]

## Botones WhatsApp

- [ ] CHK087: ¿Los placeholders de templates de WhatsApp están definidos con nombres exactos ({name}, {group}, etc.)? [Claridad, Spec §FR-036]
- [ ] CHK088: ¿Está definido qué ocurre cuando un placeholder no tiene valor (¿string vacío? ¿error?)? [Completeness, Decision D038]
- [ ] CHK089: ¿La longitud máxima del template de WhatsApp está especificada (¿1000 caracteres?)? [Claridad, Spec §FR-036]
- [ ] CHK090: ¿Los botones de WhatsApp abren wa.me con mensaje predefinido (no envían directamente)? [Claridad, Spec §Out of Scope]

## Notificaciones y Feedback

- [ ] CHK091: ¿Las notificaciones Toast definen su comportamiento (¿duración? ¿posición? ¿tipos: success/error/warning?)? [Gap, Claridad]
- [ ] CHK092: ¿Está definido el canal de notificación para alertas de stock bajo (¿in-app toast? ¿email? ¿WhatsApp?)? [Claridad, Decision D014]
- [ ] CHK093: ¿Los estados visuales de la interfaz están definidos (¿activo=verde? ¿inactivo=gris? ¿pendiente=amarillo?)? [Gap, Claridad]

## Formularios

- [ ] CHK094: ¿Los campos obligatorios tienen un indicador visual definido (¿asterisco? ¿borde rojo?)? [Gap, Claridad]
- [ ] CHK095: ¿Los errores de validación definen su posicionamiento (¿junto al campo? ¿toast? ¿modal?)? [Gap, Claridad]
- [ ] CHK096: ¿Está definida la confirmación antes de acciones destructivas (¿modal? ¿doble clic?)? [Gap, Completeness]

## Navegación

- [ ] CHK097: ¿La navegación del sidebar define qué secciones están disponibles para cada rol? [Completeness, Spec §FR-027]
- [ ] CHK098: ¿Está definido el indicador de sección activa en el sidebar (¿color? ¿borde? ¿fondo?)? [Gap, Claridad]

## Accesibilidad (NFR-002)

- [ ] CHK099: ¿El requisito de contraste de colores cumple WCAG 2.1 AA está cuantificado (¿4.5:1 para texto normal?)? [Claridad, Spec §NFR-002]
- [ ] CHK100: ¿La navegación por teclado está requerida para TODOS los elementos interactivos? [Completeness, Spec §NFR-002]
- [ ] CHK101: ¿El focus visible está requerido en botones y campos de formulario? [Gap, NFR-002]

## Loading States

- [ ] CHK102: ¿El tiempo de TTL del caché del dashboard está especificado (¿5 minutos?)? [Claridad, Spec §FR-032a, Decision D034]
- [ ] CHK103: ¿Está definido el comportamiento de carga del dashboard (¿spinner? ¿skeleton? ¿datos cacheados?)? [Claridad, Spec §FR-032a]
- [ ] CHK104: ¿El toast "Generando documento..." tiene duración o comportamiento de auto-dismiss definido? [Gap, Claridad]

## Tablas y Listados

- [ ] CHK105: ¿Las opciones de paginación están definidas (¿15/25/50 por página?) y si son por usuario o global? [Claridad, Spec §FR-044, Decision D046]
- [ ] CHK106: ¿Está definido el comportamiento de búsqueda con debounce (¿tiempo de debounce?)? [Gap, Claridad]
- [ ] CHK107: ¿Las tablas definen comportamiento responsive (¿scroll horizontal? ¿card view en móvil?)? [Completeness, Decision D063]

## Cobertura de Escenarios

- [ ] CHK108: ¿Los requisitos de UX cubren el estado de vacío (¿no hay datos?) para cada pantalla principal? [Coverage, Edge Case]
- [ ] CHK109: ¿Los requisitos definen el comportamiento cuando la sesión expira (¿redirección a login?)? [Coverage, Spec §FR-048]
- [ ] CHK110: ¿Los requisitos definen feedback cuando la base de datos no está alcanzable (¿pantalla completa?)? [Coverage, Spec §FR-041]
- [ ] CHK111: ¿Los requisitos definen el comportamiento offline para operaciones core (¿ventas? ¿pagos? ¿asistencia?)? [Coverage, Spec §FR-042, FR-043]
