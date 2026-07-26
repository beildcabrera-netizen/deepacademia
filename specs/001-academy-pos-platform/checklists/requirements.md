# Checklist de Calidad de Requisitos: Sistema Unificado Academia + POS

**Propósito**: Validar la calidad, claritud y completitud de los requisitos en el dominio de la especificación
**Creado**: 2026-07-25
**Última regeneración**: 2026-07-26
**Feature**: [spec.md](../spec.md)

**Nota**: Este checklist es generado por el comando `/speckit.checklist`. Evalúa la calidad de los requisitos escritos, NO la implementación.

---

## Requisitos Funcionales — Calidad Individual

### FR-001 (Student-Person Link)
- [x] CHK001: FR-001 especifica que "one person = one record" pero no define qué constituye un "duplicate" (¿misma CI? ¿mismo nombre+apellido? ¿mismo teléfono?)
- [x] CHK002: FR-001 no define el comportamiento cuando se detecta un duplicado (¿merge? ¿rechazo? ¿alerta?)

### FR-002 (Enrollment Wizard)
- [x] CHK003: FR-002 enumera 4 pasos pero no define qué campos son obligatorios en cada paso
- [x] CHK004: FR-002 no especifica si el wizard permite retroceder entre pasos o si pierde datos al retroceder

### FR-003 (Attendance Window)
- [x] CHK005: FR-003 define tolerancia configurable pero no especifica el rango válido de tolerancia (¿0-60 min? ¿0-120 min?)
- [x] CHK006: FR-003 no define qué pasa cuando la tolerancia se configura en 0 (¿rechazo estricto?)

### FR-004 (Duplicate Attendance)
- [x] CHK007: FR-004 menciona "unique index" como mecanismo pero no define el comportamiento de negocio (¿el sistema rechaza? ¿sobrescribe? ¿alerta?)

### FR-005 (Retention Alert)
- [x] CHK008: FR-005 define "3 consecutive absences" pero no especifica si "consecutive" cuenta solo días hábiles o calendar days
- [x] CHK009: FR-005 no define qué pasa con la alerta cuando el alumno asiste después de la alerta (¿se cancela? ¿se marca como resuelta?)

### FR-006 (Group Transfer)
- [x] CHK010: FR-006 menciona "capacity and schedule overlap validation" pero no define si un alumno puede estar en más de un grupo simultáneamente
- [x] CHK011: FR-006 no especifica si la transferencia preserva el historial de asistencia del grupo anterior

### FR-007 (Enrollment Freezing)
- [x] CHK012: FR-007 dice "without day limit" pero no define un límite práctico o mecanismo de alerta para congelaciones excesivamente largas
- [x] CHK013: FR-007 menciona "retroactive freezes" pero no define cómo afecta al cálculo de antigüedad (FR-008)

### FR-008 (Seniority)
- [x] CHK014: FR-008 dice "display at payment time" pero no define exactamente dónde se muestra (¿en el formulario de pago? ¿en la vista del alumno? ¿en ambos?)

### FR-009 (Credit Adjustments)
- [x] CHK015: FR-009 define "mandatory justification" pero no especifica longitud mínima/máxima del texto de justificación
- [x] CHK016: FR-009 no define si un Admin puede revertir un ajuste de crédito ya aplicado

### FR-010 (Overlapping Schedules)
- [x] CHK017: FR-010 refuerza la validación de FR-006 pero no especifica si la validación es en tiempo real (al inscribir) o batch (revisión periódica)

### FR-011 (Product Variants)
- [x] CHK018: FR-011 define variantes con "independent stock and price" pero no especifica cuántas variantes máximo puede tener un producto
- [x] CHK019: FR-011 no define si las variantes son predefinidas (size, color) o completamente libres (custom attributes)

### FR-012 (Inventory Update)
- [x] CHK020: FR-012 dice "when sales are confirmed" pero no define qué constituye "confirmación" (¿pago completado? ¿factura emitida?)

### FR-013 (Stock Validation)
- [x] CHK021: FR-013 menciona "configurable: allow negative or block" pero no define dónde se configura (¿Settings? ¿por producto?)

### FR-014 (Low Stock Alert)
- [x] CHK022: FR-014 dice "configured minimum" pero no define si el mínimo es por producto o global
- [x] CHK023: FR-014 no define el canal de la alerta (¿in-app? ¿email? ¿WhatsApp?)

### FR-015 (Purchase Orders)
- [x] CHK024: FR-015 define 3 estados pero no define las transiciones válidas entre ellos (¿pending→received? ¿pending→cancelled? ¿received→cancelled?)

### FR-016 (Discount Authorization)
- [x] CHK025: FR-016 define "global discount threshold" pero no especifica el rango válido del porcentaje (¿0-100? ¿0-50?)
- [x] CHK026: FR-016 no define qué pasa cuando el autorizador no está disponible (¿el descuento se pierde? ¿queda pendiente?)

### FR-016b (Discount Types)
- [x] CHK027: FR-016b define "fixed amount and percentage" pero no especifica si se pueden combinar en una misma venta
- [x] CHK028: FR-016b menciona "discounts are logged per transaction" pero no define qué campos se loggan (¿monto? ¿porcentaje? ¿autorizador?)

### FR-017 (Cash Session)
- [x] CHK029: FR-017 define "one cash session per shift" pero no especifica la duración exacta de cada turno (¿mañana=6-12? ¿tarde=12-18? ¿configurable?)
- [x] CHK030: FR-017 especifica el mensaje de error "No hay caja abierta" pero no define si el sistema debe sugerir abrir una sesión

### FR-018 (Cash Close Permission)
- [x] CHK031: FR-018 define "only the operator who opened" pero no define qué pasa cuando ese operador no está disponible (¿baja médica? ¿vacaciones?)

### FR-019 (Cash Reconciliation)
- [x] CHK032: FR-019 define la fórmula de reconciliación pero no define el umbral de discrepancia aceptable (¿±1 Bs? ¿±0.50 Bs?)
- [x] CHK033: FR-019 no define quién debe revisar la discrepancia cuando existe (¿el operador? ¿el Admin?)

### FR-020 (Pending Discrepancy)
- [x] CHK034: FR-020 permite cerrar con discrepancia pendiente pero no define un plazo para resolverla

### FR-021 (Force Close Notes)
- [x] CHK035: FR-021 define "mandatory" pero no especifica longitud mínima/máxima del campo force_close_notes

### FR-022 (Barcode Global)
- [x] CHK036: FR-022 define "from any screen without interrupting" pero no especifica si el focus se devuelve a la pantalla anterior después del escaneo

### FR-023 (Barcode Priority)
- [x] CHK037: FR-023 define "employee over student" pero no define qué pasa cuando el código no corresponde a ningún empleado ni estudiante

### FR-024 (Pause/Resume Shifts)
- [x] CHK038: FR-024 define gap de 30 minutos pero no especifica si es ≤30 min o <30 min (el edge case dice ≤30 min)
- [x] CHK039: FR-024 menciona "track raw_hours only" pero no define cómo se muestra en reportes (¿se distingue de horas pagables?)

### FR-025 (Payable Hours)
- [x] CHK040: FR-025 define la fórmula para hourly_professor pero no define redondeo (¿ceil? ¿floor? ¿round?)

### FR-026 (Manual Attendance)
- [x] CHK041: FR-026 define "separate search UI" pero no define los campos de búsqueda disponibles (¿nombre? ¿CI? ¿teléfono?)

### FR-027 (Fixed Roles)
- [x] CHK042: FR-027 enumera 4 roles pero no define las permisiones base de cada uno (¿qué puede hacer Professor with Access vs Attendance Only?)

### FR-028 (Receptionist Restriction)
- [x] CHK043: FR-028 restringe "assigning Admin role" pero no define si el recepcionista puede ver la lista de usuarios Admin

### FR-029 (Employee Salary Restriction)
- [x] CHK044: FR-029 restringe salary_type a "hourly or daily" pero no define si el recepcionista puede modificar salary_type de un empleado existente

### FR-030 (Granular Permissions)
- [x] CHK045: FR-030 define permisos "assignable by Admin to individual users" pero no define si se pueden asignar múltiples permisos en una sola operación

### FR-031 (Admin Configuration)
- [x] CHK046: FR-031 enumera campos configurables pero no define valores por defecto para cada uno

### FR-032 (Dashboard KPIs)
- [x] CHK047: FR-032 dice "consolidated read-only KPIs" pero no enumera qué KPIs específicos se muestran
- [x] CHK048: FR-032 no define la frecuencia de actualización de los KPIs (¿tiempo real? ¿cada 5 min? ¿al cargar?)

### FR-032a (Dashboard Loading)
- [x] CHK049: FR-032a define "loading spinner" y "cached data" pero no define el TTL del caché

### FR-033 (Birthdays)
- [x] CHK050: FR-033 define "weekly birthdays" pero no define si incluye solo alumnos activos o también alumni
- [x] CHK051: FR-033 no define el formato del mensaje de WhatsApp (¿texto libre? ¿template predefinido?)

### FR-034 (Expirations)
- [x] CHK052: FR-034 define "upcoming expirations" pero no define el rango temporal (¿7 días? ¿14 días? ¿30 días?)

### FR-035 (Report Export)
- [x] CHK053: FR-035 define "Excel and PDF export" pero no define qué reportes específicos soportan cada formato

### FR-036 (WhatsApp Templates)
- [x] CHK054: FR-036 define placeholders pero no define un límite de longitud del template
- [x] CHK055: FR-036 no define qué pasa cuando un placeholder no tiene valor (¿se omite? ¿se reemplaza por string vacío?)

### FR-037 (Backup)
- [x] CHK056: FR-037 define "ZIP with SQL dump" pero no define si el backup incluye archivos subidos (imágenes de productos, etc.)
- [x] CHK057: FR-037 no define el comportamiento cuando el backup es mayor a un tamaño máximo (¿se comprime más? ¿se rechaza?)

### FR-038 (Backup Logs)
- [x] CHK058: FR-038 define campos del log pero no define retención de datos (¿se purgan logs antiguos?)

### FR-039 (PDF Generation)
- [x] CHK059: FR-039 define "within 2 seconds" como requirement pero no define qué pasa cuando se excede (¿fallback? ¿error?)

### FR-040 (Thermal Printing)
- [x] CHK060: FR-040 define "primary method, PDF as fallback" pero no define cómo detecta la disponibilidad de la impresora

### FR-041 (Database Unreachable)
- [x] CHK061: FR-041 define "full-screen error" y "retry every 5 seconds" pero no define si el usuario puede forzar un retry manual

### FR-042 (Offline Sales)
- [x] CHK062: FR-042 define "complete the sale locally" pero no define cuántas ventas offline se pueden acumular antes de que el sistema bloquee nuevas ventas

### FR-043 (Offline Sync)
- [x] CHK063: FR-043 define "sync timestamp" pero no define conflicto handling (¿qué pasa si el mismo producto se vendió offline y online simultáneamente?)

### FR-044 (Pagination)
- [x] CHK064: FR-044 define "configurable items per page" pero no define si la configuración es por usuario o global

### FR-045 (Email Validation)
- [x] CHK065: FR-045 define "RFC 5322 simplified" pero no define si acepta dominios internacionales (ñ, tildes)

### FR-046 (WhatsApp Mass Messages)
- [x] CHK066: FR-046 menciona "mass messages from reports" pero no define un límite de destinatarios por envío

### FR-047 (Attendance History)
- [x] CHK067: FR-047 define "date range filter" pero no define el rango máximo permitido (¿1 mes? ¿3 meses? ¿todo el historial?)

### FR-048 (Employee Attendance View)
- [x] CHK068: FR-048 define "attendance list with status indicator" pero no define los estados posibles (¿asistió? ¿faltó? ¿tardanza? ¿justificado?)

## Requisitos No Funcionales

### NFR-01 (Concurrent Users)
- [x] CHK069: NFR-01 define "20 concurrent users" pero no define si es por módulo (¿20 en academia + 20 en store?) o total
- [x] CHK070: NFR-01 no define métrica de "响应时间" aceptable bajo carga (¿<2s? ¿<5s?)

### NFR-02 (Backup Window)
- [x] CHK071: NFR-02 define "backup completes within 5 minutes" pero no define qué pasa cuando se excede (¿se reintenta? ¿se notifica?)

### NFR-03 (Database Size)
- [x] CHK072: NFR-03 define "2 years of operation" pero no define volumen esperado (¿cuántas transacciones/día? ¿cuántos alumnos?)

### NFR-04 (Barcode Processing)
- [x] CHK073: NFR-04 define "< 200ms" pero no define si es para lookup de empleado, estudiante, o ambos

## Criterios de Éxito

### SC-001
- [x] CHK074: SC-001 define "enrollment < 5 minutes" pero no especifica si incluye tiempo de búsqueda de persona existente

### SC-002
- [x] CHK075: SC-002 define "barcode < 200ms" pero no define si es end-to-end (scan→response) o solo backend processing

### SC-003
- [x] CHK076: SC-003 define "cash reconciliation accuracy 100%" pero no define tolerancia de redondeo (¿±0.01 Bs?)

### SC-004
- [x] CHK077: SC-004 define "system handles 20 users" pero no define si es concurrente o secuencial

## Historias de Usuario

### US1-US10
- [x] CHK078: Las 10 historias de usuario siguen formato "As a... I want... So that..." correctamente
- [x] CHK079: Cada historia de usuario tiene criterios de aceptación numéricos verificables
- [x] CHK080: Las historias de usuario cubren los 4 módulos principales (academia, store, attendance, dashboard)

## Edge Cases

- [x] CHK081: Los 23 edge cases cubren los escenarios de error más críticos del sistema
- [x] CHK082: Cada edge case define una acción del sistema (no solo describe el problema)
- [x] CHK083: Los edge cases cubren concurrencia (dos usuarios operando simultáneamente)
- [x] CHK084: Los edge cases cubren estados inválidos (alumno vencido, caja cerrada, producto sin stock)

## Cobertura y Consistencia

- [x] CHK085: Cada FR tiene al menos una historia de usuario que la referencia
- [x] CHK086: No existen FRs que contradigan otras FRs (cross-reference check)
- [x] CHK087: Todos los campos mencionados en FRs existen en data-model.md
- [x] CHK088: Todos los roles mencionados en FRs están definidos en FR-027
- [x] CHK089: Los permisos mencionados (can_force_close_cash, can_approve_discounts) están definidos en FR-030
- [x] CHK090: Las tablas mencionadas en FRs (credit_adjustments, backup_logs, etc.) existen en data-model.md
- [x] CHK091: Los mensajes de error mencionados en FRs están definidos con texto exacto
- [x] CHK092: Las fórmulas de negocio (FR-019 reconciliación, FR-025 payable hours) son matemáticamente consistentes
- [x] CHK093: Los tiempos límite definidos (2s PDF, 200ms barcode, 5min backup) son mutuamente consistentes
- [x] CHK094: No existen requisitos ambiguos con palabras como "debería", "podría", "generalmente", "normalmente"
- [x] CHK095: Todos los MUST del RFC 2119 están respaldados por verificación posible (test o inspección)

## Out of Scope

- [x] CHK096: Está claro que data migration de planillas/papel está fuera de scope para MVP
- [x] CHK097: Está claro que BOGO/mixed/tiered promotions están fuera de scope para MVP
- [x] CHK098: Está claro que importación de datos está fuera de scope para MVP
