# Checklist de Integración: Calidad de Requisitos

**Propósito**: Verificar que los requisitos de separación de módulos, comunicación cross-module, y consolidación de datos están completamente definidos y son consistentes
**Creado**: 2026-07-26
**Feature**: [spec.md](../spec.md)
**Constitución**: [.specify/memory/constitution.md](../../.specify/memory/constitution.md)

---

## Separación de Módulos (R2, R3 — §II Modularidad Estricta)

### Definición de Límites

- [ ] CHK152: ¿Está definido qué constituye una "dependencia cruzada" entre Academy y Store (¿FK? ¿import? ¿llamada a servicio?)? [Claridad, Constitución §R2]
- [ ] CHK153: ¿Está definido qué operaciones están permitidas en `app/Shared/` vs prohibidas entre `app/Academy/` y `app/Store/`? [Claridad, Constitución §II]
- [ ] CHK154: ¿La excepción del Dashboard (solo lectura, puede leer de ambos módulos) está documentada en la especificación? [Claridad, Spec §FR-032, Constitución §R4]

### Comunicación Entre Módulos

- [ ] CHK155: ¿El mecanismo de comunicación entre módulos está definido (¿Laravel Events? ¿servicio de reportes externo?)? [Claridad, Constitución §II]
- [ ] CHK156: ¿Está especificado que los módulos NO se comunican mediante llamadas directas a servicios? [Claridad, Constitución §R3]
- [ ] CHK157: ¿Está documentado qué eventos cross-module están definidos y qué datos transportan? [Gap, Claridad]

## Dashboard: Consolidación de Datos (R4)

### Alcance de Lectura

- [ ] CHK158: ¿El Dashboard está definido como "solo lectura" — sin capacidad de modificar datos de ningún módulo? [Claridad, Spec §FR-032, Constitución §R4]
- [ ] CHK159: ¿Los KPIs del dashboard están enumerados con sus fuentes de datos exactas (¿de qué tabla viene cada KPI?)? [Claridad, Spec §FR-032, Decision D033]
- [ ] CHK160: ¿Está definida la frecuencia de actualización del dashboard (¿al cargar? ¿tiempo real? ¿polling?)? [Claridad, Spec §FR-032, Decision D033]

### Endpoints de Dashboard

- [ ] CHK161: ¿Los endpoints del dashboard definen qué datos consolidan de Academy y qué datos de Store? [Claridad, Contracts shared.md — GET /dashboard]
- [ ] CHK162: ¿Está especificado que los endpoints de dashboard NO aceptan POST/PUT/DELETE? [Claridad, Spec §FR-032]
- [ ] CHK163: ¿El comportamiento de caché del dashboard está definido (¿TTL? ¿fallback?)? [Claridad, Spec §FR-032a, Decision D034]

### Widgets

- [ ] CHK164: ¿Cada widget del dashboard tiene definida su fuente de datos y lógica de cálculo? [Completeness, Spec §FR-032]
- [ ] CHK165: ¿Los widgets de cumpleaños y vencimientos definen qué datos incluyen (¿solo alumnos activos?)? [Claridad, Spec §FR-033, FR-034, Decision D035, D036]

## Cash Integration: Pagos y Ventas sin Acoplamiento

### Sesiones de Caja

- [ ] CHK166: ¿Está definido que la sesión de caja es compartida entre Academy (pagos) y Store (ventas) pero sin acoplamiento lógico? [Claridad, Spec §FR-017]
- [ ] CHK167: ¿El arqueo de caja consolida ingresos de Academy Y Store en una sola fórmula? [Claridad, Spec §FR-019]
- [ ] CHK168: ¿La fórmula de reconciliación está definida matemáticamente con todos los campos exactos? [Claridad, Spec §FR-019]

### Movimientos de Caja

- [ ] CHK169: ¿Está definido que los movimientos de caja (cash_movements) categorizan por módulo (academy/store/general)? [Claridad, data-model.md — cash_movements]
- [ ] CHK170: ¿Los pagos de academy y ventas de store se registran en la misma sesión de caja sin interferirse? [Claridad, Spec §FR-017, FR-012]

## Reportes Consolidados

### Integridad de Datos

- [ ] CHK171: ¿Está definido que los reportes consolidados suman correctamente datos de Academy Y Store? [Claridad, Spec §FR-035]
- [ ] CHK172: ¿Los reportes definen qué datos provienen de cada módulo (¿cuáles son de Academy? ¿cuáles de Store?)? [Completeness, Spec §FR-035]
- [ ] CHK173: ¿Está definido que los reportes NO modifican datos (solo lectura)? [Claridad, Spec §FR-035]

### Exportación

- [ ] CHK174: ¿Los formatos de exportación están definidos para cada tipo de reporte (¿Excel? ¿PDF? ¿ambos?)? [Claridad, Spec §FR-035, Decision D037]
- [ ] CHK175: ¿El tiempo límite de generación de reportes está cuantificado (¿< 5 segundos para rangos de 1 año?)? [Claridad, Spec §SC-008]

## Event-Driven Architecture

### Definición de Eventos

- [ ] CHK176: ¿Los eventos cross-module están definidos con sus triggers exactos (¿qué acción dispara cada evento?)? [Gap, Claridad]
- [ ] CHK177: ¿Está especificado que los listeners NO ejecutan lógica de negocio compleja (solo actualizaciones derivadas)? [Claridad, Constitución §II]
- [ ] CHK178: ¿Está definido el comportamiento de los listeners ante errores (¿pueden fallar sin afectar la operación principal?)? [Claridad, Gap]

### Desacoplamiento

- [ ] CHK179: ¿Está definido que el emisor de un evento NO conoce quién lo escucha? [Claridad, Constitución §II]
- [ ] CHK180: ¿Está especificado que los eventos se procesan en la misma transacción (sync queue) para mantener consistencia? [Claridad, Constitución §V]

## Shared Module: Servicios Cross-Module

### CashService

- [ ] CHK181: ¿Está definido que CashService maneja sesiones para ambos módulos (pagos academy + ventas store)? [Claridad, Spec §FR-017]
- [ ] CHK182: ¿Está especificado que CashService NO invoca servicios de Academy o Store directamente? [Claridad, Constitución §R3]

### AttendanceService / BarcodeService

- [ ] CHK183: ¿Está definido que AttendanceService procesa escaneos para empleados Y alumnos desde un solo endpoint? [Claridad, Spec §FR-023]
- [ ] CHK184: ¿Está definida la prioridad de lookup (empleado > alumno) en los requisitos del servicio? [Claridad, Spec §FR-023, Decision D024]

### ReportService

- [ ] CHK185: ¿Está definido que ReportService es el único punto de acceso cross-module para reportes? [Claridad, Constitución §R4]
- [ ] CHK186: ¿Está especificado que ReportService es solo lectura (no modifica datos)? [Claridad, Constitución §R4]

## Routing: Separación de Endpoints

- [ ] CHK187: ¿Los prefijos de ruta están definidos para cada módulo (¿academy/? ¿store/? ¿shared/? ¿auth/)? [Claridad, Contracts]
- [ ] CHK188: ¿Está definido que el middleware de autenticación aplica a todas las rutas protegidas? [Claridad, Spec §FR-048, NFR-003]
- [ ] CHK189: ¿Está definido que el middleware de rol aplica a endpoints que requieren permisos específicos? [Claridad, Spec §FR-027]

## Frontend: Separación de Componentes

- [ ] CHK190: ¿Está definida la estructura de componentes frontend por módulo (¿pages/? ¿components/? ¿stores/)? [Claridad, plan.md]
- [ ] CHK191: ¿Está especificado que los stores de Zustand están separados por módulo? [Claridad, plan.md]
- [ ] CHK192: ¿Está definido que los servicios API frontend están separados por módulo? [Claridad, plan.md]

## Consistencia Cross-Document

- [ ] CHK193: ¿Las definiciones de separación en la constitución coinciden con las definiciones en la especificación? [Consistencia, Constitución vs Spec]
- [ ] CHK194: ¿Los contratos de endpoints reflejan la separación de módulos (¿academy.md no referencia store.md?)? [Consistencia, Contracts]
- [ ] CHK195: ¿El modelo de datos no tiene foreign keys entre tablas de Academy y Store? [Consistencia, data-model.md]
- [ ] CHK196: ¿Las tablas compartidas (people, users, employees, etc.) están documentadas como las únicas que ambos módulos usan? [Claridad, data-model.md]
