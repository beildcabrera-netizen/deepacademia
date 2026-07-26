<!--
  Sync Impact Report
  ==================
  Version change: template → 1.0.0
  Modified principles: N/A (initial constitution from template)
  Added sections:
    - 1. Principios Generales del Sistema
    - 2. Principios de Arquitectura (No Negociables)
    - 3. Principios de Rendimiento (Velocidad Local)
    - 4. Principios de Seguridad e Integridad de Datos
    - 5. Principios de Experiencia de Usuario (UX)
    - 6. Estándares de Diseño y UI (Obligatorios)
    - 7. Principios de Mantenibilidad
    - 8. Decisiones Tecnológicas Fijas (No Cambiables)
    - 9. Reglas de Negocio No Negociables (R1-R18)
    - 10. Política de Calidad y Pruebas
    - 11. Excepciones y Revisiones
  Removed sections: None (template placeholders replaced)
  Templates requiring updates:
    - .specify/templates/plan-template.md ✅ compatible (Constitution Check section reads from constitution)
    - .specify/templates/spec-template.md ✅ compatible (no constitution-specific references)
    - .specify/templates/tasks-template.md ✅ compatible (generic task structure)
  Follow-up TODOs: None
-->

# Academia-Laravel Constitution

Sistema Unificado Academia de Natación + Tienda (POS)

## Core Principles

### I. Un Sistema, Dos Negocios

- La plataforma es un **solo sistema web** (un frontend, un backend, una base de datos).
- La Academia y la Tienda operan como **dos dominios de negocio completamente separados**.
- **No existe lógica compartida** entre los módulos Academy y Store.
- El Dashboard es de **solo lectura** y consolida información de ambos módulos sin modificarlos.

### II. Modularidad Estricta

- El código de **Academy** y **Store** debe residir en módulos completamente separados.
  - `app/Academy/` → Modelos, Servicios, Controladores, Reglas de negocio.
  - `app/Store/` → Modelos, Servicios, Controladores, Reglas de negocio.
- **Prohibido**: Un servicio de Academy llame a un servicio de Store (y viceversa).
- **Excepción**: El Dashboard (solo lectura) puede leer datos de ambos módulos.
- **Comunicación entre módulos**: Solo a través de Eventos o un Servicio de Reportes externo.

### III. Patrones de Diseño Obligatorios

- **Repositories**: Para todas las consultas complejas (reportes, búsquedas, filtros).
- **Services**: Para toda la lógica de negocio (Caja, Asistencia, Pagos, Ventas, Inventario).
- **Controllers**: Solo manejan peticiones HTTP, validan datos, llaman a Services y devuelven respuestas.
- **Policies**: Para autorización basada en roles y permisos granulares (`can_force_close_cash`, `can_approve_discounts`).

### IV. Transacciones SQL (Obligatorio)

- **Toda operación que mueva dinero o stock** debe estar envuelta en `DB::transaction()`.
- Ejemplos críticos:
  - Registrar un pago de alumno (`academy_payments` + actualizar `cash_sessions`).
  - Registrar una venta (`store_sales` + `store_sale_items` + decrementar stock).
  - Cerrar caja (calcular arqueo, guardar discrepancy).
  - Ajuste de crédito.
- Si algo falla, **rollback automático** (nada queda a medias).

### V. Velocidad Local (Alta Prioridad)

- **100% OFFLINE**: El sistema debe funcionar sin conexión a internet.
- **Entorno local**: Instalado en las máquinas del cliente (Windows/Linux).
- **Máximo 20 usuarios concurrentes**.
- **Todas las operaciones** deben ser < 200ms en promedio.
- **Laravel Octane con RoadRunner**: El framework se carga una sola vez en RAM.
- **Cache Driver**: `file` (caché en disco) para configuraciones, listas de planes, grupos y promociones. Compatible con Laravel Octane + RoadRunner (procesos aislados, APCu no es compartido entre workers).
- **Queue Connection**: `sync` (síncrono) para eliminar latencia de workers.

### VI. Filosofía de Datos

- Una persona física = **un registro único** en la tabla `people`.
- Empleados y alumnos son **tipos de persona** (no entidades separadas).
- El código de barras es siempre el **CI** (con fallback a código único generado).
- **Prioridad de escaneo**: Primero verificar si es empleado; si no, alumno.
- **Foreign Keys** con `ON DELETE RESTRICT` (no se permite eliminar registros con dependencias).
- **Soft Deletes** no se usarán (los registros se mantienen activos/inactivos con flags `is_active`).

### VII. Control de Acceso (Roles y Permisos)

- **Roles fijos** (4): Admin, Recepcionista/Cajero, Profesor con Acceso, Solo Asistencia.
- **Permisos granulares** (asignables por Admin):
  - `can_force_close_cash`: Permite cerrar caja ajena.
  - `can_approve_discounts`: Permite autorizar descuentos que excedan el límite configurado.
- **Políticas (Laravel Policies)**: Centralizar toda la lógica de autorización.
- **Restricciones de Recepcionista** (documentadas en R12):
  - No puede asignar rol "Admin".
  - No puede activar/desactivar Admin.
  - Solo puede crear empleados con `salary_type = 'hourly'` o `'daily'`.

### VIII. Experiencia de Usuario (UX)

- **Feedback Visual y Sonoro**: BarcodeListener con respuesta < 100ms, notificaciones Toast, sonidos diferenciados.
- **Impresión**: WebUSB + ESC/POS (primario) / PDF con Dompdf (fallback).
- **Registro manual** cuando olvidan tarjeta: búsqueda por CI, Nombre o Teléfono.
- **Offline-first**: Todas las librerías de terceros se empaquetan en el build de Vite.

### IX. Mantenibilidad

- **PHP**: Seguir PSR-12 (Laravel Style).
- **JavaScript/TypeScript**: ESLint + Prettier.
- **Nomenclatura**: Tablas en snake_case, modelos en PascalCase, servicios con sufijo `Service`.
- **PHPDoc** en todos los métodos públicos de Servicios y Repositorios.
- **Seeders obligatorios**: Los 4 roles fijos, usuario Admin por defecto, planes de natación, categorías de productos.
- **Backup manual**: `mysqldump` nativo vía Laravel Process, registrado en `backup_logs`.

## Technical Constraints

### Stack Tecnológico (No Cambiables)

| Capa | Tecnología | Versión |
| :--- | :--- | :--- |
| **Backend** | Laravel + Octane (RoadRunner) | 11.x |
| **Frontend** | React + TypeScript + Vite | 18.x / 5.x |
| **Base de Datos** | MariaDB (MySQL) | 10.11+ |
| **Servidor Web** | Nginx (via Laragon/Docker) | 1.24+ |
| **PHP** | PHP con JIT | 8.3+ |
| **Cache** | file (disco) | default |
| **Excel** | Laravel Excel (PhpSpreadsheet) | 3.1+ |
| **PDF** | Laravel DomPDF | 2.0+ |
| **Impresión** | WebUSB + ESC/POS (primario) / PDF (fallback) | - |
| **Estado Global (Frontend)** | Zustand | 4.x |
| **Estilos** | Tailwind CSS (purge) | 3.x |
| **Iconos** | Font Awesome 6 (empaquetado local) | 6.x |
| **Fuentes** | Inter (empaquetada local vía @font-face) | - |
| **Escáner** | Evento `keydown` (lector USB simula teclado) | - |

### Base de Datos Optimizada

- **Motor**: InnoDB en MariaDB/MySQL.
- **Índices obligatorios**:
  - `cards.barcode` (UNIQUE)
  - `academy_student_attendances (student_id, date)` (UNIQUE)
  - `students.person_id`
  - `employees.person_id`
  - `cash_sessions.status`
  - `store_products.stock` (para alertas de stock bajo).
- **Configuración recomendada**: `innodb_buffer_pool_size = 1GB` (para que toda la DB quepa en RAM).

### Frontend

- **Build**: Vite con minificación y hash en nombres de archivos.
- **Assets 100% locales**: No se cargan fuentes, CSS o JS desde CDN.
- **Estado global**: Zustand (ligero y rápido para React).
- **Paginación**: Todas las tablas usan paginación (15-25 registros por página). No se permite "scroll infinito" en listados grandes.
- **Debounce en búsquedas** y en el BarcodeListener para evitar peticiones innecesarias.

### Auditoría y Trazabilidad

- **Logs de auditoría** en tabla `backup_logs` y en el log de Laravel (canal `audit`).
- **Campos obligatorios** en todas las tablas de movimientos:
  - `registered_by` (usuario que registró).
  - `created_at` y `updated_at`.
  - `notes` para justificaciones (especialmente en ajustes y cierres forzados).

### Manejo de Errores

- **Todas las excepciones de negocio** deben ser capturadas y devueltas como respuestas JSON estructuradas.
- **Logs obligatorios** para operaciones críticas:
  - Apertura/Cierre de caja.
  - Ajustes de crédito (`credit_adjustments`).
  - Cierres forzados (`force_close`).
  - Exportación/Importación de backups.

### Comandos Artisan Personalizados

- `php artisan app:reset-demo`: Limpia asistencias, pagos y ventas de prueba, pero mantiene alumnos, productos y configuración.
- `php artisan app:backup:export`: Genera backup manual desde consola.
- `php artisan app:backup:import {file}`: Restaura backup desde consola.

## Business Rules (Non-Negotiable)

- **R1**: Una sesión de caja por turno. El mismo operador abre y cierra (excepto con permiso `can_force_close_cash`).
- **R2**: Sin referencias cruzadas en modelos (Academy no conoce Store).
- **R3**: Sin lógica de negocio compartida.
- **R4**: Reportes consolidados solo en Dashboard (solo lectura).
- **R5**: Usuarios con acceso por módulo.
- **R6**: Alumnos solo registran entrada (dentro de su horario ± tolerancia). Botón de "Cierre Masivo".
- **R7**: Antigüedad visible al momento del cobro (sin descuento automático).
- **R8**: Asistencia universal con prioridad de rol (empleado > alumno).
- **R9**: Promociones manuales configurables por evento.
- **R10**: Código de barras = CI (con fallback único). Registro manual si olvida tarjeta.
- **R11**: Roles fijos + permisos granulares.
- **R12**: Acceso al sistema configurable. Restricciones de Recepcionista.
- **R13**: Horarios variables por bloque (múltiples bloques por día, huecos).
- **R14**: Políticas de asistencia fijas (Profesor por Hora y Personal Fijo).
- **R15**: Tipo de pago configurable por cada empleado (sin pago, por hora, día, semana, quincena, mes).
- **R16**: Congelación simple sin límite de días, permite retroactividad con justificación.
- **R17**: Ajuste de Crédito Excepcional (solo Admin, con justificación obligatoria).
- **R18**: Acceso por Eventos (BarcodeListener) desacoplado de pantallas.

## Design System (Obligatorios)

### Paleta de Colores

| Uso | Color | Hex |
| :--- | :--- | :--- |
| **Fondo general** | Blanco azulado | `#F8F9FD` |
| **Color principal (acento)** | Púrpura vibrante | `#6236FF` |
| **Púrpura claro (fondo de iconos, detalles)** | Lavanda | `#DBCFFF` |
| **Rojo coral (alertas, peligro)** | Coral | `#FF4D4D` |
| **Verde azulado (éxito, tendencias al alza)** | Teal | `#36D99C` |
| **Azul claro (detalles secundarios)** | Celeste | `#80CFFF` |
| **Texto - Títulos** | Negro | `#000000` |
| **Texto - Subtítulos** | Gris medio | `#7E7E7E` |
| **Texto - Elementos activos** | Blanco | `#FFFFFF` |
| **Fondo de tarjetas** | Blanco puro | `#FFFFFF` |

### Tipografía

- **Familia**: `'Inter'` de Google Fonts.
- **Carga offline**: La fuente debe estar empaquetada localmente (no se permite carga desde CDN). Se usará `@font-face` con archivos `.woff2` incluidos en el build.
- **Jerarquía**:
  - Títulos principales: `Inter Bold`, tamaño `24px` o superior.
  - Subtítulos: `Inter Medium`, `16px`.
  - Cuerpo y etiquetas: `Inter Regular`, `14px`.

### Layout

- **Sidebar izquierdo** (fijo, ancho `270px`): Fondo `#6236FF`, contiene logo, navegación, perfil de usuario.
- **Área principal**: Header + Grid de 3 columnas.
- **Tarjetas**: `border-radius: 20px`, fondo blanco, sombra sutil, efecto `hover`.
- **Iconografía**: Font Awesome 6 (empaquetado local).
- **Responsive**: Breakpoint `≤ 768px`, sidebar como overlay, grid a 1 columna.

## Testing & Quality

- **Unit Tests**: Para los Services (Caja, Asistencia, Pagos, Ventas).
- **Feature Tests**: Para los endpoints principales (API).
- **Cobertura mínima**: 80% en la lógica de negocio crítica (CashService, AttendanceService).
- **Entorno de pruebas**: Seeder de demostración (`php artisan db:seed --class=DemoSeeder`).

## Governance

- La constitución suprema del proyecto. Todas las decisiones de diseño y código deben alinearse con estos principios.
- **Excepciones**: Solo el Arquitecto Jefe puede aprobar excepciones, y deben quedar documentadas en este archivo.
- **Revisión**: La constitución se revisará cada 6 meses o al finalizar cada hito importante del proyecto.
- **Enmiendas**: Requieren documentación, aprobación y plan de migración.
- **Cumplimiento**: Todas las revisiones de código deben verificar conformidad con esta constitución.

**Version**: 1.0.0 | **Ratified**: 2026-07-25 | **Last Amended**: 2026-07-25
