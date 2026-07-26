# Checklist de Mantenibilidad: Calidad de Requisitos

**Propósito**: Verificar que los requisitos de calidad de código, estructura modular, y estándares de mantenibilidad están completamente definidos y son verificables
**Creado**: 2026-07-26
**Feature**: [spec.md](../spec.md)
**Constitución**: [.specify/memory/constitution.md](../../.specify/memory/constitution.md)

---

## Modularidad (§II — Modularidad Estricta)

- [ ] CHK112: ¿La estructura de directorios está definida con rutas exactas (app/Academy/, app/Store/, app/Shared/)? [Claridad, Constitución §II]
- [ ] CHK113: ¿Está explícitamente prohibido que un servicio de Academy llame a un servicio de Store (y viceversa)? [Claridad, Constitución §II]
- [ ] CHK114: ¿La excepción del Dashboard (solo lectura) está documentada como la única permitida para leer de ambos módulos? [Claridad, Constitución §II, §R4]
- [ ] CHK115: ¿Está definido el mecanismo de comunicación permitido entre módulos (¿eventos Laravel? ¿servicio de reportes?)? [Claridad, Constitución §II]

## Patrones de Diseño (§III)

- [ ] CHK116: ¿Los 4 patrones obligatorios están definidos con sus responsabilidades exactas (Repositories, Services, Controllers, Policies)? [Claridad, Constitución §III]
- [ ] CHK117: ¿Está especificado qué tipo de lógica va en cada capa (¿consultas complejas en Repositories? ¿business logic en Services? ¿HTTP en Controllers?)? [Claridad, Constitución §III]
- [ ] CHK118: ¿La especificación define la convención de nombres para cada patrón (¿sufijo Service? ¿sufijo Repository?)? [Claridad, Constitución §IX]

## Nomenclatura (§IX — Mantenibilidad)

- [ ] CHK119: ¿La convención de nombres para tablas está definida (¿snake_case?)? [Claridad, Constitución §IX]
- [ ] CHK120: ¿La convención de nombres para modelos está definida (¿PascalCase?)? [Claridad, Constitución §IX]
- [ ] CHK121: ¿La convención de nombres para servicios está definida (¿sufijo Service?)? [Claridad, Constitución §IX]
- [ ] CHK122: ¿La convención de nombres para controladores está definida (¿PascalCase + sufijo Controller?)? [Claridad, Constitución §IX]

## Documentación (§IX — PHPDoc)

- [ ] CHK123: ¿El requisito de PHPDoc está definido para métodos públicos de Services y Repositories? [Claridad, Constitución §IX]
- [ ] CHK124: ¿Está especificado qué información debe contener el PHPDoc (¿parámetros? ¿retorno? ¿excepciones? ¿reglas de negocio?)? [Claridad, Constitución §IX]
- [ ] CHK125: ¿El requisito especifica el uso de tipos nativos de PHP 8.3 (no solo @param/@return)? [Claridad, Constitución §IX]

## Seeders y Factories (§IX)

- [ ] CHK126: ¿Los seeders obligatorios están definidos con sus contenidos exactos (roles, admin, planes, categorías)? [Claridad, Constitución §IX]
- [ ] CHK127: ¿El seeder de demostración (DemoSeeder) está especificado con qué datos crea? [Claridad, Constitución §IX]
- [ ] CHK128: ¿Está definido el alcance del comando `php artisan db:seed --class=DemoSeeder`? [Claridad, Constitución §IX]

## Comandos Artisan Personalizados (§IX)

- [ ] CHK129: ¿El comando `app:reset-demo` define exactamente qué limpia y qué mantiene? [Claridad, Constitución §IX]
- [ ] CHK130: ¿El comando `app:backup:export` define el formato de salida (¿ZIP con SQL dump?)? [Claridad, Spec §FR-037]
- [ ] CHK131: ¿El comando `app:backup:import` define el comportamiento ante errores (¿rollback?)? [Claridad, Spec §FR-037, Decision D039]

## Transacciones SQL (§IV — Transacciones SQL)

- [ ] CHK132: ¿Las operaciones que requieren DB::transaction están enumeradas explícitamente (¿pagos? ¿ventas? ¿cierre de caja? ¿ajustes de crédito?)? [Claridad, Constitución §IV]
- [ ] CHK133: ¿Está definido el comportamiento de rollback cuando algo falla (¿nada queda a medias?)? [Claridad, Constitución §IV]
- [ ] CHK134: ¿La especificación define que las operaciones de stock también usan DB::transaction? [Claridad, Constitución §IV]

## Manejo de Errores (§Manejo de Errores)

- [ ] CHK135: ¿Está definido el formato de respuesta de error (¿JSON estructurado?)? [Claridad, Constitución §Manejo de Errores]
- [ ] CHK136: ¿Los códigos de error HTTP están definidos para cada tipo de fallo (¿422? ¿403? ¿404? ¿409? ¿500?)? [Claridad, Contracts — common error sections]
- [ ] CHK137: ¿Está definido el canal de logging para operaciones de auditoría (¿canal `audit`?)? [Claridad, Constitución §Manejo de Errores]

## Auditoría y Trazabilidad (§Auditoría)

- [ ] CHK138: ¿El campo `registered_by` está requerido en todas las tablas de movimientos/transacciones? [Claridad, Constitución §Auditoría]
- [ ] CHK139: ¿Los campos `created_at` y `updated_at` están requeridos en todas las tablas? [Claridad, Constitución §Auditoría]
- [ ] CHK140: ¿El campo `notes` está requerido para justificaciones en ajustes y cierres forzados? [Claridad, Constitución §Auditoría]

## Testing (§Testing & Quality)

- [ ] CHK141: ¿Los tipos de test están definidos (¿unit tests para Services? ¿feature tests para endpoints?)? [Claridad, Constitución §Testing]
- [ ] CHK142: ¿La cobertura mínima está cuantificada (¿80% en lógica de negocio crítica?)? [Claridad, Constitución §Testing]
- [ ] CHK143: ¿El entorno de pruebas está definido (¿Seeder de demostración?)? [Claridad, Constitución §Testing]

## Estándares de Código (§IX)

- [ ] CHK144: ¿PSR-12 está especificado como estándar de código PHP? [Claridad, Constitución §IX]
- [ ] CHK145: ¿ESLint + Prettier están especificados como estándares de código TypeScript/React? [Claridad, Constitución §IX]
- [ ] CHK146: ¿La configuración de cache driver (file) y queue connection (sync) está definida por razones de compatibilidad con Octane? [Claridad, Constitución §V]

## Índices de Base de Datos (§Base de Datos Optimizada)

- [ ] CHK147: ¿Los índices obligatorios están enumerados con sus tablas y columnas exactas? [Claridad, Constitución §Base de Datos]
- [ ] CHK148: ¿La configuración recomendada de InnoDB está especificada (¿innodb_buffer_pool_size = 1GB?)? [Claridad, Constitución §Base de Datos]

## Cobertura

- [ ] CHK149: ¿Los requisitos de mantenibilidad cubren tanto backend (PHP/Laravel) como frontend (TypeScript/React)? [Cobertura]
- [ ] CHK150: ¿Cada estándar de la constitución (§II–§IX) tiene al menos un requisito correspondiente en la especificación? [Trazabilidad, Constitución vs Spec]
- [ ] CHK151: ¿Los requisitos de mantenibilidad son objetivamente verificables (¿inspección de código? ¿herramientas de linting?)? [Medibilidad]
