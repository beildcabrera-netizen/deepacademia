# Checklist de Reglas de Negocio: Calidad de Requisitos

**Propósito**: Verificar que las 18 reglas de negocio (R1-R18) están completamente definidas, son inequívocas, y tienen trazabilidad completa hacia endpoints que las implementan
**Creado**: 2026-07-26
**Feature**: [spec.md](../spec.md)
**Constitución**: [.specify/memory/constitution.md](../../.specify/memory/constitution.md)

---

## R1 — Una sesión de caja por turno

- [ ] CHK001: ¿La regla R1 define explícitamente qué constituye un "turno" (horarios exactos o configurabilidad)? [Claridad, Constitución §R1]
- [ ] CHK002: ¿La regla R1 especifica qué ocurre si el operador intenta abrir una segunda sesión en el mismo turno? [Completeness, Spec §FR-017]
- [ ] CHK003: ¿Existe al menos un endpoint que implemente la validación de una sesión por turno por operador? [Trazabilidad, Contracts shared.md — POST /cash/open]
- [ ] CHK004: ¿La regla define el comportamiento cuando no hay caja abierta y se intenta registrar un pago o venta? [Completeness, Spec §FR-017]

## R2 — Sin referencias cruzadas en modelos

- [ ] CHK005: ¿La regla R2 define qué constituye una "referencia cruzada" (¿FK directa? ¿consulta SQL? ¿import de clase)? [Claridad, Constitución §R2]
- [ ] CHK006: ¿Los contratos de academy.md y store.md NO contienen referencias a tablas del otro módulo? [Consistencia, Contracts]
- [ ] CHK007: ¿La especificación documenta el mecanismo de comunicación permitido entre módulos (eventos o servicio de reportes)? [Completeness, Spec §FR-011–FR-016b]

## R3 — Sin lógica de negocio compartida

- [ ] CHK008: ¿La regla R3 define qué es "lógica de negocio compartida" vs "datos compartidos"? [Claridad, Constitución §R3]
- [ ] CHK009: ¿El Dashboard (excepción de R3) está explícitamente documentado como solo lectura? [Consistencia, Spec §FR-032]
- [ ] CHK010: ¿La especificación define qué operaciones están permitidas en Shared vs prohibidas entre Academy/Store? [Completeness, Gap]

## R4 — Reportes consolidados solo en Dashboard (solo lectura)

- [ ] CHK011: ¿La regla R4 especifica que los reportes NO pueden modificar datos de ningún módulo? [Claridad, Constitución §R4]
- [ ] CHK012: ¿Existe al menos un endpoint de dashboard que consolide datos de ambos módulos? [Trazabilidad, Contracts shared.md — GET /dashboard]
- [ ] CHK013: ¿La especificación documenta qué KPIs se muestran en el dashboard consolidado? [Completeness, Spec §FR-032]

## R5 — Usuarios con acceso por módulo

- [ ] CHK014: ¿La regla R5 define las acciones permitidas y prohibidas para cada uno de los 4 roles? [Claridad, Spec §FR-027]
- [ ] CHK015: ¿La especificación documenta qué módulos puede acceder cada rol (¿solo Academy? ¿solo Store? ¿ambos)? [Completeness, Spec §FR-027]
- [ ] CHK016: ¿Existe al menos un endpoint que verifique el rol del usuario antes de procesar? [Trazabilidad, Contracts]

## R6 — Alumnos solo registran entrada, cierre masivo

- [ ] CHK017: ¿La regla R6 especifica que alumnos NO pueden registrar salida individual? [Claridad, Constitución §R6]
- [ ] CHK018: ¿La regla define qué es "Cierre Masivo" y cómo se activa? [Claridad, Spec §FR-026]
- [ ] CHK019: ¿Existe al menos un endpoint que registre entrada de alumno dentro de horario ± tolerancia? [Trazabilidad, Contracts academy.md — POST /attendance/scan]
- [ ] CHK020: ¿Existe al menos un endpoint de cierre masivo? [Trazabilidad, Contracts academy.md — POST /attendance/bulk-close]

## R7 — Antigüedad visible al momento del cobro

- [ ] CHK021: ¿La regla R7 especifica dónde se muestra la antigüedad (¿formulario de pago? ¿ficha del alumno? ¿ambos)? [Claridad, Spec §FR-008, Decision D008]
- [ ] CHK022: ¿La regla define que la antigüedad NO aplica descuento automático? [Claridad, Constitución §R7]
- [ ] CHK023: ¿Existe al menos un endpoint que retorne el cálculo de antigüedad? [Trazabilidad, Contracts academy.md — GET /students/{id}]

## R8 — Asistencia universal con prioridad de rol (empleado > alumno)

- [ ] CHK024: ¿La regla R8 define el orden de prioridad de lookup (empleado primero, luego alumno)? [Claridad, Constitución §R8]
- [ ] CHK025: ¿La regla define qué ocurre cuando el código no corresponde a ningún empleado ni estudiante? [Completeness, Spec §FR-023, Decision D024]
- [ ] CHK026: ¿Existe al menos un endpoint que implemente la prioridad empleado > alumno en el escaneo? [Trazabilidad, Contracts shared.md — POST /access/validate]

## R9 — Promociones manuales configurables por evento

- [ ] CHK027: ¿La regla R9 define qué tipos de promociones están permitidos (¿solo porcentaje y monto fijo)? [Claridad, Spec §FR-016b]
- [ ] CHK028: ¿La regla especifica las condiciones de elegibilidad (¿antigüedad mínima? ¿límite de usos)? [Completeness, Spec §FR-016]
- [ ] CHK029: ¿Existe al menos un endpoint CRUD para promociones? [Trazabilidad, Contracts academy.md — POST /promotions]

## R10 — Código de barras = CI con fallback único

- [ ] CHK030: ¿La regla R10 define el formato del código generado (¿ACAD-XXXXXX)? [Claridad, Constitución §R10]
- [ ] CHK031: ¿La regla define qué ocurre si el código generado colisiona con una CI existente? [Edge Case, Spec §Edge Case 22]
- [ ] CHK032: ¿Existe al menos un endpoint que genere o reimprima tarjetas con código de barras? [Trazabilidad, Contracts shared.md — POST /cards/reprint]

## R11 — Roles fijos + permisos granulares

- [ ] CHK033: ¿La regla R11 enumera los 4 roles fijos y sus permisos base? [Claridad, Spec §FR-027, Decision D028]
- [ ] CHK034: ¿La regla define los permisos granulares exactos (¿cuáles son? ¿quiénes los asignan)? [Claridad, Spec §FR-030]
- [ ] CHK035: ¿Existe al menos un endpoint que retorne los permisos del usuario autenticado? [Trazabilidad, Contracts auth.md — POST /login, GET /user]
- [ ] CHK036: ¿Existe al menos un endpoint para asignar permisos granulares? [Trazabilidad, Contracts shared.md — PUT /employees/{id}/permissions]

## R12 — Acceso configurable, restricciones de Recepcionista

- [ ] CHK037: ¿La regla R12 define explícitamente qué restricciones tiene el Recepcionista? [Claridad, Spec §FR-028, FR-029, Decision D029, D030]
- [ ] CHK038: ¿La regla especifica si el Recepcionista puede ver la lista de usuarios Admin? [Completeness, Decision D029]
- [ ] CHK039: ¿La regla define si el Recepcionista puede modificar salary_type de un empleado existente? [Completeness, Decision D030]

## R13 — Horarios variables por bloque

- [ ] CHK040: ¿La regla R13 define qué constituye "misma jornada" (gap ≤ 30 min)? [Claridad, Constitución §R13, Decision D025]
- [ ] CHK041: ¿La regla define cómo se calculan las horas pagables cuando hay pausas? [Completeness, Spec §FR-025]
- [ ] CHK042: ¿Existe al menos un endpoint CRUD de bloques horarios por empleado? [Trazabilidad, Contracts academy.md — POST /employees/{id}/schedules]

## R14 — Políticas de asistencia fijas (hourly_professor y fixed_staff)

- [ ] CHK043: ¿La regla R14 define la fórmula de cálculo para cada política? [Claridad, Spec §FR-025, Decision D026]
- [ ] CHK044: ¿La regla especifica el tipo de redondeo (¿ceil? ¿floor? ¿round)? [Claridad, Decision D026]
- [ ] CHK045: ¿La regla define qué pasa cuando un empleado no tiene `teacher_schedules` configurados? [Edge Case, Spec §FR-024, Decision D025]

## R15 — Tipo de pago configurable por empleado

- [ ] CHK046: ¿La regla R15 enumera todos los tipos de pago permitidos (¿none, hourly, daily, weekly, biweekly, monthly)? [Claridad, Constitución §R15]
- [ ] CHK047: ¿La regla define los valores por defecto para cada campo de configuración del empleado? [Completeness, Decision D032]
- [ ] CHK048: ¿Existe al menos un endpoint que permita configurar el tipo de pago de un empleado? [Trazabilidad, Contracts shared.md — POST /employees, PUT /employees/{id}]

## R16 — Congelación simple sin límite de días, retroactividad con justificación

- [ ] CHK049: ¿La regla R16 define que NO hay límite de días de congelación? [Claridad, Constitución §R16]
- [ ] CHK050: ¿La regla define qué es una congelación "retroactiva" y cómo afecta las fechas? [Claridad, Spec §FR-007]
- [ ] CHK051: ¿La regla especifica cómo afecta la congelación al cálculo de antigüedad (FR-008)? [Consistencia, Decision D007]
- [ ] CHK052: ¿Existe al menos un endpoint para congelar y descongelar inscripciones? [Trazabilidad, Contracts academy.md — POST /enrollments/{id}/freeze, POST /enrollments/{id}/unfreeze]

## R17 — Ajuste de Crédito Excepcional (solo Admin, justificación obligatoria)

- [ ] CHK053: ¿La regla R17 define que SOLO Admin puede crear ajustes de crédito? [Claridad, Constitución §R17]
- [ ] CHK054: ¿La regla define la longitud de la justificación (¿mínimo? ¿máximo?)? [Claridad, Spec §FR-009, Decision D009]
- [ ] CHK055: ¿La regla especifica si un Admin puede revertir un ajuste ya aplicado? [Completeness, Decision D009]
- [ ] CHK056: ¿Existe al menos un endpoint que cree ajustes de crédito con validación de rol? [Trazabilidad, Contracts academy.md — POST /credit-adjustments]

## R18 — Acceso por Eventos (BarcodeListener) desacoplado de pantallas

- [ ] CHK057: ¿La regla R18 define que el BarcodeListener funciona desde CUALQUIER pantalla? [Claridad, Constitución §R18]
- [ ] CHK058: ¿La regla especifica qué ocurre con el focus después del escaneo? [Completeness, Decision D023]
- [ ] CHK059: ¿La regla define los feedbacks del escaneo (¿sonido? ¿toast? ¿notificación visual)? [Completeness, Spec §FR-022, Decision D023]

## Cobertura Transversal

- [ ] CHK060: ¿Cada regla R1–R18 tiene al menos una referencia a un FR en la especificación? [Trazabilidad, Spec]
- [ ] CHK061: ¿Cada regla R1–R18 tiene al menos un endpoint que la implementa en los contratos? [Trazabilidad, Contracts]
- [ ] CHK062: ¿Las reglas R1–R18 son mutuamente consistentes (sin contradicciones entre ellas)? [Consistencia]
- [ ] CHK063: ¿Las reglas cubren todos los escenarios de error y edge cases definidos en la especificación? [Cobertura, Spec §Edge Cases]
- [ ] CHK064: ¿Los textos de las reglas en la constitución coinciden con las definiciones en la especificación? [Consistencia, Constitución vs Spec]
