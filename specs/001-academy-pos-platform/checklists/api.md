# Checklist de Calidad de Contratos API: Sistema Unificado Academia + POS

**Propósito**: Validar la calidad, completitud y consistencia de los contratos API (endpoints, request/response schemas, validaciones, errores)
**Creado**: 2026-07-25
**Última regeneración**: 2026-07-26
**Feature**: [spec.md](../spec.md)
**Contratos evaluados**: auth.md, academy.md, store.md, shared.md

**Nota**: Este checklist es generado por el comando `/speckit.checklist`. Evalúa la calidad de los requisitos en los contratos API, NO la implementación.

---

## Contrato: Authentication (auth.md)

### POST /login
- [ ] CHK099: Endpoint define request body con email y password como strings
- [ ] CHK100: Endpoint define response 200 con estructura user completa (id, person_id, email, role, permissions, person)
- [ ] CHK101: Endpoint define response 422 para credenciales inválidas con mensaje "Credenciales inválidas"
- [ ] CHK102: Endpoint define response 429 para rate limiting (¿cuántos intentos? ¿ventana de tiempo?)
- [ ] CHK103: Endpoint no expone información sensible en errores (¿confirma que no dice "email no encontrado" vs "password incorrecta"?)

### POST /logout
- [ ] CHK104: Endpoint requiere autenticación (Sanctum middleware)
- [ ] CHK105: Endpoint invalida el token de Sanctum correctamente
- [ ] CHK106: Endpoint define response 200 con mensaje de éxito

### GET /me
- [ ] CHK107: Endpoint retorna información completa del usuario autenticado
- [ ] CHK108: Endpoint incluye permisos booleanos (can_force_close_cash, can_approve_discounts)
- [ ] CHK109: Endpoint incluye objeto person con datos personales

## Contrato: Academy (academy.md)

### GET /students
- [ ] CHK110: Endpoint define paginación con parámetros page y per_page
- [ ] CHK111: Endpoint define filtro por estado (active, inactive, frozen)
- [ ] CHK112: Endpoint define búsqueda por nombre, CI o teléfono
- [ ] CHK113: Endpoint define response con array de students y meta de paginación

### POST /students
- [ ] CHK114: Endpoint define campos obligatorios (first_name, last_name, ci, phone, email)
- [ ] CHK115: Endpoint define validación de CI duplicada (unique constraint)
- [ ] CHK116: Endpoint define validación de email formato RFC 5322
- [ ] CHK117: Endpoint define response 201 con student creado
- [ ] CHK118: Endpoint define response 422 con errores de validación por campo

### GET /students/{id}
- [ ] CHK119: Endpoint retorna student con datos de person asociado
- [ ] CHK120: Endpoint define response 404 cuando student no existe

### PUT /students/{id}
- [ ] CHK121: Endpoint permite actualizar datos del student
- [ ] CHK122: Endpoint define qué campos son actualizables vs read-only
- [ ] CHK123: Endpoint define response 200 con student actualizado

### DELETE /students/{id}
- [ ] CHK124: Endpoint implementa soft delete (no eliminación física)
- [ ] CHK125: Endpoint verifica que no existan enrollments activos antes de desactivar
- [ ] CHK126: Endpoint define response 422 cuando hay dependencias activas

### GET /enrollments
- [ ] CHK127: Endpoint define filtro por student_id, group_id, status
- [ ] CHK128: Endpoint define paginación

### POST /enrollments
- [ ] CHK129: Endpoint implementa wizard de 4 pasos (person, plan, payment, card)
- [ ] CHK130: Endpoint valida que student no tenga enrollment activo en grupo con horario superpuesto
- [ ] CHK131: Endpoint valida capacidad del grupo
- [ ] CHK132: Endpoint crea pago asociado automáticamente
- [ ] CHK133: Endpoint define response 201 con enrollment y pago creado

### POST /enrollments/{id}/freeze
- [ ] CHK134: Endpoint acepta justificación obligatoria
- [ ] CHK135: Endpoint acepta fecha de inicio retroactiva
- [ ] CHK136: Endpoint define response 200 con enrollment actualizado

### POST /enrollments/{id}/unfreeze
- [ ] CHK137: Endpoint extiende fecha de vencimiento según duración de congelación
- [ ] CHK138: Endpoint define response 200 con enrollment actualizado

### POST /groups/{id}/transfer
- [ ] CHK139: Endpoint acepta target_group_id
- [ ] CHK140: Endpoint valida capacidad del grupo destino
- [ ] CHK141: Endpoint valida superposición de horarios
- [ ] CHK142: Endpoint define response 200 con transferencia completada

### GET /groups
- [ ] CHK143: Endpoint retorna grupos con capacidad actual y máxima
- [ ] CHK144: Endpoint define filtro por schedule, professor, status

### GET /attendance
- [ ] CHK145: Endpoint define filtro por date range, student_id, group_id
- [ ] CHK146: Endpoint define paginación

### POST /attendance/manual
- [ ] CHK147: Endpoint acepta student_id, date, time, reason
- [ ] CHK148: Endpoint registra audit trail con registered_by y method='manual'
- [ ] CHK149: Endpoint define response 201 con attendance creada

### GET /credit-adjustments
- [ ] CHK150: Endpoint retorna ajustes de crédito con justificación
- [ ] CHK151: Endpoint define filtro por student_id, date range

### POST /credit-adjustments
- [ ] CHK152: Endpoint requiere permisos de Admin
- [ ] CHK153: Endpoint acepta monto (positivo o negativo) y justificación obligatoria
- [ ] CHK154: Endpoint define response 201 con ajuste creado

## Contrato: Store (store.md)

### GET /products
- [ ] CHK155: Endpoint retorna productos con variantes, stock y precio
- [ ] CHK156: Endpoint define filtro por categoría, proveedor, status
- [ ] CHK157: Endpoint define paginación

### POST /products
- [ ] CHK158: Endpoint acepta datos del producto y array de variantes
- [ ] CHK159: Endpoint valida que cada variante tenga stock y precio independientes
- [ ] CHK160: Endpoint define response 201 con producto creado

### PUT /products/{id}
- [ ] CHK161: Endpoint permite actualizar datos del producto y variantes
- [ ] CHK162: Endpoint define qué campos son actualizables vs read-only

### DELETE /products/{id}
- [ ] CHK163: Endpoint implementa soft delete
- [ ] CHK164: Endpoint verifica que no existan ventas o compras asociadas
- [ ] CHK165: Endpoint define response 422 cuando hay dependencias

### GET /products/{id}/variants
- [ ] CHK166: Endpoint retorna variantes con stock y precio individual

### POST /products/{id}/variants
- [ ] CHK167: Endpoint acepta atributos de variante (size, color, custom)
- [ ] CHK168: Endpoint define response 201 con variante creada

### PUT /products/variants/{id}
- [ ] CHK169: Endpoint permite actualizar stock y precio de variante

### GET /sales
- [ ] CHK170: Endpoint retorna ventas con items, pagos y descuentos
- [ ] CHK171: Endpoint define filtro por date range, cashier, status
- [ ] CHK172: Endpoint define paginación

### POST /sales
- [ ] CHK173: Endpoint acepta array de items con product_variant_id, quantity, unit_price
- [ ] CHK174: Endpoint acepta descuento con tipo (fixed, percentage) y monto
- [ ] CHK175: Endpoint valida stock disponible antes de confirmar
- [ ] CHK176: Endpoint actualiza inventario automáticamente
- [ ] CHK177: Endpoint genera PDF de recibo
- [ ] CHK178: Endpoint define response 201 con venta y recibo generado

### POST /sales/{id}/void
- [ ] CHK179: Endpoint requiere permisos de Admin o Supervisor
- [ ] CHK180: Endpoint revierte inventario
- [ ] CHK181: Endpoint define response 200 con venta anulada

### GET /suppliers
- [ ] CHK182: Endpoint retorna proveedores con datos de contacto
- [ ] CHK183: Endpoint define paginación

### POST /suppliers
- [ ] CHK184: Endpoint acepta nombre, contacto, teléfono, email
- [ ] CHK185: Endpoint define response 201 con proveedor creado

### GET /purchase-orders
- [ ] CHK186: Endpoint retorna órdenes de compra con estado
- [ ] CHK187: Endpoint define filtro por supplier_id, status

### POST /purchase-orders
- [ ] CHK188: Endpoint acepta supplier_id y array de items
- [ ] CHK189: Endpoint define estado inicial como "pending"
- [ ] CHK190: Endpoint define response 201 con orden creada

### PUT /purchase-orders/{id}/receive
- [ ] CHK191: Endpoint actualiza stock de productos recibidos
- [ ] CHK192: Endpoint cambia estado a "received"
- [ ] CHK193: Endpoint define response 200 con orden actualizada

### PUT /purchase-orders/{id}/cancel
- [ ] CHK194: Endpoint cambia estado a "cancelled"
- [ ] CHK195: Endpoint define response 200 con orden cancelada

### GET /promotions
- [ ] CHK196: Endpoint retorna promociones activas con reglas
- [ ] CHK197: Endpoint define filtro por status, date range

### POST /promotions
- [ ] CHK198: Endpoint acepta nombre, tipo (fixed, percentage), valor, condiciones
- [ ] CHK199: Endpoint define fechas de inicio y fin
- [ ] CHK200: Endpoint define response 201 con promoción creada

### POST /promotions/{id}/deactivate
- [ ] CHK201: Endpoint cambia status a inactive
- [ ] CHK202: Endpoint define response 200 con promoción desactivada

## Contrato: Shared (shared.md)

### GET /cash-sessions
- [ ] CHK203: Endpoint retorna sesiones de caja con estado
- [ ] CHK204: Endpoint define filtro por shift, operator, status

### POST /cash-sessions/open
- [ ] CHK205: Endpoint acepta opening_amount
- [ ] CHK206: Endpoint valida que no exista sesión activa para el mismo turno
- [ ] CHK207: Endpoint define response 201 con sesión creada

### POST /cash-sessions/{id}/close
- [ ] CHK208: Endpoint acepta closing_amount y optional force_close_notes
- [ ] CHK209: Endpoint valida que solo el operador pueda cerrar (excepto can_force_close_cash)
- [ ] CHK210: Endpoint ejecuta reconciliación automática
- [ ] CHK211: Endpoint define response 200 con sesión cerrada y discrepancia calculada

### GET /cash-sessions/{id}/movements
- [ ] CHK212: Endpoint retorna movimientos de la sesión (pagos, ventas, retiros, gastos)
- [ ] CHK213: Endpoint define sumatorias por tipo de movimiento

### GET /dashboard/kpis
- [ ] CHK214: Endpoint retorna KPIs consolidados de academia y store
- [ ] CHK215: Endpoint define estructura de respuesta con daily, weekly, monthly
- [ ] CHK216: Endpoint soporta parámetro de rango de fechas

### GET /dashboard/birthdays
- [ ] CHK217: Endpoint retorna alumnos con cumpleaños en los próximos N días
- [ ] CHK218: Endpoint acepta parámetro days_ahead (default 7)

### GET /dashboard/expirations
- [ ] CHK219: Endpoint retorna enrollments próximos a vencer
- [ ] CHK220: Endpoint acepta parámetro days_ahead (default 30)

### GET /reports/{type}
- [ ] CHK221: Endpoint soporta múltiples tipos de reporte (attendance, sales, inventory, payroll)
- [ ] CHK222: Endpoint acepta parámetros de filtro específicos por tipo
- [ ] CHK223: Endpoint soporta formato de respuesta para export (Excel, PDF)

### POST /reports/{type}/export
- [ ] CHK224: Endpoint genera archivo en el formato especificado (xlsx o pdf)
- [ ] CHK225: Endpoint retorna URL de descarga temporal
- [ ] CHK226: Endpoint define expiración del archivo generado

### POST /whatsapp/send
- [ ] CHK227: Endpoint acepta phone, message, template_id
- [ ] CHK228: Endpoint valida formato de teléfono
- [ ] CHK229: Endpoint define response 200 con estado de envío

### POST /whatsapp/mass-send
- [ ] CHK230: Endpoint acepta array de destinatarios y template
- [ ] CHK231: Endpoint define límite de destinatarios por envío
- [ ] CHK232: Endpoint define response 202 con job encolado

### POST /backup/export
- [ ] CHK233: Endpoint genera ZIP con dump SQL
- [ ] CHK234: Endpoint retorna URL de descarga temporal
- [ ] CHK235: Endpoint registra operación en backup_logs

### POST /backup/import
- [ ] CHK236: Endpoint acepta archivo ZIP
- [ ] CHK237: Endpoint valida integridad del backup
- [ ] CHK238: Endpoint ejecuta restore dentro de transacción
- [ ] CHK239: Endpoint registra operación en backup_logs

### GET /settings
- [ ] CHK240: Endpoint retorna configuración actual del sistema
- [ ] CHK241: Endpoint requiere permisos de Admin

### PUT /settings
- [ ] CHK242: Endpoint permite actualizar configuración
- [ ] CHK243: Endpoint valida rangos de valores (porcentajes, montos)
- [ ] CHK244: Endpoint define response 200 con configuración actualizada

## Consistencia entre Contratos

- [ ] CHK245: Formato de respuesta es consistente en todos los contratos (success, data, message)
- [ ] CHK246: Formato de errores de validación es consistente (422 con errores por campo)
- [ ] CHK247: Formateo de fechas es consistente (ISO 8601 o formato local definido)
- [ ] CHK248: Paginación usa formato consistente en todos los endpoints de listado
- [ ] CHK249: IDs de recursos usan formato consistente (enteros vs UUIDs)
- [ ] CHK250: Autenticación requerida está claramente marcada en cada endpoint
- [ ] CHK251: Permisos requeridos están claramente marcados en endpoints protegidos
- [ ] CHK252: Estados de recursos (status enums) son consistentes entre contratos
- [ ] CHK253: Nombres de campos en español son consistentes (snake_case)
- [ ] CHK254: Mensajes de error son consistentes en tono y formato

## Cobertura de Endpoints

- [ ] CHK255: Cada FR del spec tiene al menos un endpoint que la cubre
- [ ] CHK256: Endpoints de CRUD cubren operaciones básicas (list, create, read, update, delete)
- [ ] CHK257: Endpoints de reportes cubren los 4 tipos mencionados en FR-035
- [ ] CHK258: Endpoints de backup cubren export e import (FR-037)
- [ ] CHK259: Endpoints de WhatsApp cubren envío individual y masivo (FR-036, FR-046)
