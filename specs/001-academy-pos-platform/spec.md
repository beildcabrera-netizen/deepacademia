# Feature Specification: Sistema Unificado Academia de Natación + Tienda (POS)

**Feature Branch**: `001-academy-pos-platform`

**Created**: 2026-07-25

**Last Restructured**: 2026-07-26

**Status**: Draft

**Input**: User description: "Plataforma web unificada que gestiona dos negocios distintos bajo un mismo sistema: la Academia de Natación y la Tienda (POS). Un solo frontend, un solo backend, una base de datos, con lógica de negocio completamente separada por módulo."

---

## User Scenarios & Testing *(mandatory)*

### User Story 1 — Apertura y Gestión de Caja por Turno (Priority: P1)

**Como** recepcionista/cajero, **quiero** abrir y cerrar caja por turno registrando pagos de academia y ventas de tienda, **para** controlar los ingresos diarios de ambos negocios con arqueo automático.

**Why this priority**: La caja es el núcleo operativo diario. Sin apertura de caja, no se puede registrar ningún pago ni venta. Es la dependencia crítica para todos los demás módulos.

**Independent Test**: Abrir caja, registrar un pago de alumno y una venta de tienda, cerrar caja con arqueo, verificar que el historial muestra los ingresos por módulo correctamente.

**Acceptance Scenarios**:

1. **Given** caja cerrada, **When** recepcionista abre caja indicando monto inicial y turno, **Then** caja queda activa y lista para registrar operaciones
2. **Given** caja abierta, **When** se registra un pago de alumno, **Then** el pago se guarda en `academy_payments` vinculado a la sesión de caja y se genera recibo PDF
3. **Given** caja abierta, **When** se registra una venta de tienda, **Then** la venta se guarda en `store_sales` con su detalle y stock se decrementa automáticamente
4. **Given** caja abierta con operaciones registradas, **When** operador solicita cierre, **Then** el sistema calcula arqueo automático (efectivo esperado vs físico)
5. **Given** arqueo con discrepancia, **When** operador cierra caja, **Then** la discrepancia queda registrada con flag `discrepancy_pending_review = TRUE` y caja pasa a `status=closed`
6. **Given** caja ajena abierta, **When** usuario con permiso `can_force_close_cash` cierra la caja, **Then** se registra `force_closed_by` y se solicita nota obligatoria del motivo

**Related FRs**: FR-017, FR-018, FR-019, FR-020, FR-021
**Related Rules**: R1

---

### User Story 2 — Inscripción de Alumno con Tarjeta (Priority: P1)

**Como** recepcionista o admin, **quiero** inscribir un nuevo alumno mediante un wizard guiado de 4 pasos y generar su tarjeta con código de barras, **para** registrar su entrada al sistema y permitirle asistir a clases.

**Why this priority**: La inscripción es el punto de entrada de cada nuevo alumno al sistema. Sin inscripción no hay asistencia, pagos ni control.

**Independent Test**: Inscribir un alumno completo a través del wizard, verificar que se genera enrollment activa, tarjeta con código de barras válida, y que el alumno puede escanear su tarjeta en recepción.

**Acceptance Scenarios**:

1. **Given** admin o recepcionista en pantalla de inscripción, **When** completa el wizard de 4 pasos con datos válidos, **Then** se crea la enrollment activa y se genera la tarjeta
2. **Given** alumno sin número de CI, **When** se completa la inscripción, **Then** el sistema genera un código único (`ACAD-XXXXXX`) como código de barras
3. **Given** alumno inscrito, **When** se busca desde la ficha del alumno, **Then** se puede reimprimir la tarjeta con código de barras
4. **Given** grupo con cupo limitado, **When** se selecciona un grupo lleno, **Then** el sistema muestra alerta de cupo no disponible y sugiere grupos alternativos

**Related FRs**: FR-001, FR-002, FR-010
**Related Rules**: R10

---

### User Story 3 — Control de Asistencia por Escaneo de CI (Priority: P1)

**Como** todos los usuarios (alumnos y empleados), **quiero** registrar mi asistencia mediante escaneo de código de barras en recepción, **para** que el sistema controle quién está presente y calcule horas trabajadas.

**Why this priority**: El control de asistencia es la operación más frecuente del sistema. Se ejecuta cientos de veces al día y es la forma principal de interacción con el sistema.

**Independent Test**: Escanear tarjeta de alumno dentro de horario, verificar registro de entrada; escanear tarjeta de empleado, verificar entrada/salida con cálculo de horas; escanear fuera de horario, verificar rechazo con notificación.

**Acceptance Scenarios**:

1. **Given** alumno con enrollment activo y dentro de horario, **When** se escanea su CI, **Then** se registra entrada con timestamp y se muestra notificación de éxito con sonido
2. **Given** alumno fuera de su ventana de horario, **When** se escanea su CI, **Then** el sistema rechaza la entrada y muestra notificación de error con sonido diferenciado
3. **Given** empleado activo con jornada en curso, **When** se escanea su CI para salida y el siguiente bloque empieza en 30 min o menos, **Then** el sistema cambia estado a `paused` en vez de cerrar la jornada
4. **Given** empleado en estado `paused`, **When** se escanea su CI para reingreso, **Then** el sistema reanuda la jornada y suma minutos de pausa al total
5. **Given** alumno olvidó tarjeta, **When** recepcionista busca por nombre, CI o teléfono, **Then** puede registrar entrada o salida manual con registro de auditoría
6. **Given** múltiples alumnos dentro de instalaciones al final del turno, **When** recepcionista presiona botón de Cierre Masivo, **Then** se registra salida de todos los alumnos con registro de auditoría masiva

**Related FRs**: FR-022, FR-023, FR-024, FR-026
**Related Rules**: R6, R8, R18

---

### User Story 4 — Gestión de Productos e Inventario (Priority: P2)

**Como** admin, **quiero** gestionar el catálogo de productos con variantes, stock, proveedores y órdenes de compra, **para** que la tienda tenga inventario funcional y se eviten ventas con stock agotado.

**Why this priority**: La tienda necesita un catálogo funcional para poder realizar ventas. El inventario es crítico para evitar ventas con stock agotado.

**Independent Test**: Crear producto con variantes, registrar entrada de stock vía orden de compra, verificar que stock se actualiza, verificar alerta de stock bajo.

**Acceptance Scenarios**:

1. **Given** admin en catálogo de productos, **When** crea un producto con categoría, precio y stock, **Then** el producto queda disponible para ventas
2. **Given** producto con stock mínimo configurado, **When** stock alcanza o supera el mínimo, **Then** el sistema genera notificación de stock bajo (in-app toast)
3. **Given** orden de compra a proveedor, **When** se confirma recepción, **Then** el stock del producto se incrementa automáticamente y se registra el movimiento de inventario
4. **Given** producto con variantes, **When** se busca en el POS, **Then** cada variante aparece como item independiente con su propio stock y precio

**Related FRs**: FR-011, FR-012, FR-013, FR-014, FR-015
**Related Rules**: R2, R3

---

### User Story 5 — Pago de Mensualidad de Alumno (Priority: P2)

**Como** recepcionista, **quiero** registrar pagos de mensualidades durante una caja abierta con promociones manuales y recibo PDF, **para** que la academia cobre sus ingresos principales con trazabilidad completa.

**Why this priority**: Los pagos de mensualidad son la principal fuente de ingresos de la academia. La promocionalidad manual permite fidelizar alumnos.

**Independent Test**: Registrar un pago de alumno, aplicar una promoción, verificar que el recibo muestra precio original, promoción aplicada y total final; verificar que el saldo del alumno se actualiza.

**Acceptance Scenarios**:

1. **Given** caja abierta y alumno con enrollment activa, **When** recepcionista registra pago con método de pago seleccionado, **Then** se genera recibo PDF con antigüedad del alumno y pago vinculado a enrollment
2. **Given** promociones activas configuradas, **When** recepcionista selecciona una promoción del dropdown, **Then** el descuento se aplica al monto y se muestra en el recibo
3. **Given** alumno con crédito pendiente de `credit_adjustments`, **When** se registra un pago, **Then** el crédito se descuenta automáticamente del monto a pagar
4. **Given** pago registrado, **When** se consulta el estado de cuenta del alumno, **Then** el historial muestra el pago con su número de recibo, monto y fecha

**Related FRs**: FR-008, FR-009, FR-016, FR-016b
**Related Rules**: R7, R9, R17

---

### User Story 6 — Gestión de Horarios Variables de Personal (Priority: P2)

**Como** admin, **quiero** configurar horarios por bloques para profesores y personal, **para** que el sistema calcule correctamente las horas trabajadas y los pagos a personal.

**Why this priority**: Los horarios variables son necesarios para calcular correctamente las horas trabajadas y los pagos a personal.

**Independent Test**: Configurar bloques de horario para un profesor, verificar que el sistema calcula correctamente las jornadas continuas con pausas, verificar que las políticas aplican correctamente.

**Acceptance Scenarios**:

1. **Given** admin configurando horario de profesor, **When** agrega múltiples bloques en un día con huecos, **Then** el sistema valida que no haya superposiciones
2. **Given** profesor con bloques 08:00-09:00 y 09:15-10:15, **When** escanea salida a las 09:05 y entrada a las 09:12, **Then** el sistema maneja la pausa correctamente y calcula horas pagables descontando el tiempo de pausa
3. **Given** empleado con política de personal fijo, **When** se calculan las horas, **Then** no se aplican descuentos por tardanza ni límites de bloque

**Related FRs**: FR-024, FR-025
**Related Rules**: R13, R14, R15

---

### User Story 7 — Liquidación Manual de Pago a Personal (Priority: P2)

**Como** admin, **quiero** registrar pagos a personal de forma manual con monto sugerido y snapshot de auditoría, **para** que la liquidación mensual sea precisa y tenga trazabilidad completa.

**Why this priority**: La liquidación de personal es una operación mensual crítica que requiere precisión y trazabilidad.

**Independent Test**: Registrar un pago a un profesor por hora, verificar que se calcula el monto sugerido correctamente, verificar que el snapshot guarda las horas registradas y configuración del empleado.

**Acceptance Scenarios**:

1. **Given** admin en pantalla de liquidación, **When** selecciona un empleado y período, **Then** el sistema muestra horas registradas, horas esperadas y monto sugerido
2. **Given** monto sugerido calculado, **When** admin ingresa un monto diferente, **Then** el sistema guarda tanto el sugerido como el pagado con justificación
3. **Given** pago registrado, **When** se consulta el historial de pagos a personal, **Then** se muestra el snapshot completo con configuración del empleado al momento del pago

**Related FRs**: FR-025, FR-031
**Related Rules**: R14, R15

---

### User Story 8 — Dashboard Ejecutivo Consolidado (Priority: P2)

**Como** admin, **quiero** ver un dashboard consolidado con indicadores clave de ambos módulos y botones de WhatsApp, **para** tomar decisiones operativas diarias con información actualizada.

**Why this priority**: El dashboard es la pantalla principal que los administradores consultan para tomar decisiones operativas diarias.

**Independent Test**: Abrir dashboard, verificar que todos los widgets muestran datos correctos de ambos módulos, verificar que los botones de WhatsApp abren con el mensaje correcto.

**Acceptance Scenarios**:

1. **Given** datos existentes en ambos módulos, **When** admin abre el dashboard, **Then** todos los widgets muestran datos consolidados actualizados
2. **Given** alumno cumpliendo años esta semana, **When** se muestra el widget de cumpleaños, **Then** aparece el nombre, edad, grupo y botón de WhatsApp con mensaje predefinido
3. **Given** caja cerrada con discrepancia sin revisar, **When** admin abre el dashboard, **Then** ve un contador rojo de discrepancias pendientes
4. **Given** plantillas de mensajes configuradas en Ajustes, **When** se hace clic en botón de WhatsApp, **Then** se abre `wa.me` con el mensaje personalizado usando placeholders reemplazados

**Related FRs**: FR-032, FR-032a, FR-033, FR-034, FR-036
**Related Rules**: R4

---

### User Story 9 — Gestión de Promociones Manuales (Priority: P3)

**Como** admin, **quiero** configurar promociones por evento con condiciones y límites de uso, **para** que el recepcionista pueda aplicar descuentos manuales que fidelicen y atraigan alumnos.

**Why this priority**: Las promociones son herramientas de marketing que permiten fidelizar y atraer alumnos, pero no son críticas para la operación básica.

**Independent Test**: Crear una promoción con condición de antigüedad mínima, verificar que solo aparece en el dropdown para alumnos que cumplen la condición, verificar que el uso se registra y el límite se respeta.

**Acceptance Scenarios**:

1. **Given** admin crea promoción con fechas de vigencia, **When** las fechas están dentro del rango, **Then** la promoción aparece como activa
2. **Given** promoción con límite de usos, **When** se alcanza el límite, **Then** la promoción se desactiva automáticamente
3. **Given** promoción con condición de antigüedad mínima de 6 meses, **When** recepcionista intenta aplicar a alumno con 3 meses, **Then** la promoción no aparece en el dropdown

**Related FRs**: FR-016, FR-016b
**Related Rules**: R9

---

### User Story 10 — Backup y Restauración Manual (Priority: P3)

**Como** admin, **quiero** exportar e importar backups de la base de datos con registro de operaciones, **para** proteger los datos del sistema ante emergencias.

**Why this priority**: El backup es una medida de seguridad crítica pero no afecta la operación diaria. Se usa periódicamente o en emergencias.

**Independent Test**: Exportar un backup, verificar que el ZIP contiene el volcado SQL completo, importar el backup en una base de datos limpia, verificar que todos los datos se restauran correctamente.

**Acceptance Scenarios**:

1. **Given** admin en configuración, **When** hace clic en Exportar Backup, **Then** se genera un ZIP con el volcado SQL y se descarga automáticamente
2. **Given** admin tiene un archivo de backup, **When** hace clic en Importar Backup y selecciona el archivo, **Then** la base de datos se restaura completamente
3. **Given** backup exportado o importado, **When** se consulta el historial de backups, **Then** se muestra la fecha, usuario, tamaño y notas de cada operación

**Related FRs**: FR-037, FR-038

---

### Edge Cases

1. **Given** alumno con enrollment activa en dos grupos con horarios superpuestos, **When** se intenta la segunda inscripción, **Then** el sistema rechaza la inscripción (FR-010)
2. **Given** alumno acumula 3 faltas consecutivas (solo días hábiles del horario del grupo), **When** se registra la tercera falta, **Then** el sistema genera alerta de retención al admin (FR-005)
3. **Given** empleado escanea salida y el siguiente bloque empieza en exactamente 30 minutos, **When** se procesa el escaneo, **Then** se considera la misma jornada (`<= 30 min` = pausa) (FR-024)
4. **Given** Admin aplica un Ajuste de Crédito, **When** se confirma, **Then** se crea registro en `credit_adjustments` con monto negativo y justificación obligatoria, se descuenta en el próximo pago (FR-009, R17)
5. **Given** alumno quiere cambiar de plan, **When** admin procesa el cambio, **Then** termina el actual, empieza el nuevo. Sin prorrateo. Excepción: Admin puede usar Ajuste de Crédito
6. **Given** alumno está congelado y se vence la congelación, **When** el sistema detecta el vencimiento, **Then** extiende automáticamente la fecha de vencimiento del enrollment (FR-007)
7. **Given** recepcionista intenta asignar rol Admin, **When** intenta la acción, **Then** el sistema bloquea la acción con mensaje de error (FR-028, R12)
8. **Given** se intenta cerrar caja pero hay pagos/ventas en proceso de registro, **When** se solicita cierre, **Then** el cierre espera a que todas las operaciones en curso finalicen
9. **Given** producto tiene stock negativo, **When** se configura `negative_stock_allowed = true`, **Then** el sistema permite venta en negativo; de lo contrario bloquea (FR-013)
10. **Given** alumno olvida la tarjeta, **When** recepcionista busca por nombre, CI o teléfono, **Then** puede registrar entrada o salida manual con registro de auditoría (FR-026, R10)
11. **Given** alumno congelado acumula meses de antigüedad, **When** se calcula seniority, **Then** la antigüedad se pausa durante el periodo de congelación (FR-007, FR-008)
12. **Given** dos usuarios registran pagos simultáneos en la misma sesión de caja, **When** se procesan, **Then** las operaciones se serializan mediante `DB::transaction()` con row-level locking
13. **Given** se intenta eliminar un producto/plan/proveedor con registros dependientes, **When** se intenta la eliminación, **Then** `ON DELETE RESTRICT` previene la eliminación; el usuario debe desactivar en su lugar
14. **Given** empleado escanea salida sin entrada previa, **When** se procesa el escaneo, **Then** el sistema registra entrada automática con hora actual y `method='auto_entry'`
15. **Given** alumno con enrollment vencido escanea tarjeta, **When** se procesa el escaneo, **Then** el sistema rechaza con mensaje "Inscripción vencida. Renueve su plan."
16. **Given** se aplica una promoción expirada o agotada, **When** se intenta aplicar, **Then** el sistema rechaza con mensaje "Promoción no disponible"
17. **Given** la importación de backup falla a mitad del proceso, **When** se detecta el error, **Then** el sistema revierte al estado anterior usando `DB::transaction`; registra error en `backup_logs`
18. **Given** empleado tiene role `attendance_only` y se le intenta asignar permiso `can_force_close_cash`, **When** se intenta la asignación, **Then** el sistema previene la asignación; permisos incompatibles
19. **Given** la impresora térmica reporta error (papel agotado, desconectada), **When** se intenta imprimir, **Then** el sistema muestra toast de error y genera PDF como fallback (FR-040)
20. **Given** se intenta abrir caja con monto 0, **When** se confirma apertura, **Then** el sistema lo permite (el operador puede empezar sin efectivo)
21. **Given** producto con variantes se vende sin seleccionar variante, **When** se confirma la venta, **Then** el sistema muestra diálogo de selección y sugiere la primera variante disponible
22. **Given** el código generado `ACAD-XXXXXX` colisiona con una CI existente, **When** se detecta la colisión, **Then** el sistema genera un nuevo código aleatorio hasta encontrar uno único (R10)
23. Data migration from paper/spreadsheets is out of scope for MVP. A future Import Wizard may be added.

---

## Requirements *(mandatory)*

### Functional Requirements

#### Academy Module

- **FR-001**: System MUST manage students linked to a unique person record. One physical person = one record in `people` table. Duplicate detection is by CI (unique constraint). When a person with the same CI attempts to create a new student record, the system MUST reject with error "Persona ya registrada". [US2, R10]
  - *Acceptance*: Creating a student with an existing CI returns 422 error. Creating a student with a new CI succeeds and links to the person record.

- **FR-002**: System MUST support a 4-step enrollment wizard: (1) person data (first_name, last_name, ci, phone, birth_date — all required; email optional), (2) plan/group selection with capacity check, (3) payment of enrollment or first monthly, (4) card printing. The wizard MUST allow navigating backward between steps without losing entered data. [US2]
  - *Acceptance*: Completing all 4 steps creates an active enrollment and generates a card. Navigating back preserves data in previous steps.

- **FR-003**: System MUST validate student attendance within the assigned schedule window: `start_time - tolerance_minutes` to `end_time + tolerance_minutes`. Tolerance is configurable per group (default 15 minutes, valid range 0–120 minutes), stored in `academic_groups.tolerance_minutes`. When tolerance is 0, the system enforces strict schedule adherence. [US3, R6]
  - *Acceptance*: Student scanning within the tolerance window records entry. Student scanning outside the window is rejected with "Fuera del horario de clase."

- **FR-004**: System MUST prevent duplicate attendance records per student per day. A unique index on `(student_id, date)` enforces this at database level. If a duplicate is attempted, the system MUST reject with error "Asistencia ya registrada para hoy". [US3]
  - *Acceptance*: Scanning the same student twice on the same day returns 422 error on the second scan.

- **FR-005**: System MUST generate an automatic retention alert when a student accumulates 3 consecutive absences. "Consecutive" counts only days on which the student's group has scheduled classes (not calendar days). The alert is triggered immediately when the 3rd consecutive absence is recorded. When the student subsequently attends, the alert is automatically marked as resolved. [US3]
  - *Acceptance*: After 3 consecutive absences on group class days, admin sees retention alert. After the student attends, alert disappears from active alerts.

- **FR-006**: System MUST support group transfers with capacity validation and schedule overlap validation. A student CAN be enrolled in multiple groups simultaneously as long as schedules do not overlap. Transfer preserves attendance history from the original group. [US2]
  - *Acceptance*: Transferring a student to a group with available capacity and no schedule overlap succeeds. Transferring to a full group or overlapping schedule is rejected.

- **FR-007**: System MUST support enrollment freezing without a maximum day limit, including retroactive freezes with mandatory justification (minimum 10 characters). When a freeze expires, the system MUST automatically extend the enrollment `end_date` by the freeze duration. During frozen periods, seniority calculation (FR-008) is paused. [US2, R16]
  - *Acceptance*: Freezing an enrollment with a retroactive start date and justification succeeds. After freeze expiry, enrollment end_date is extended. Seniority months do not increase during frozen period.

- **FR-008**: System MUST calculate student seniority as the number of complete months since enrollment start date, excluding frozen periods. Seniority MUST be displayed in the payment registration form and in the student detail view. Seniority is informational only — no automatic discount is applied. [US5, R7]
  - *Acceptance*: Payment form shows "Antigüedad: X meses". Student detail view shows seniority. No discount is auto-applied based on seniority.

- **FR-009**: System MUST support exceptional credit adjustments with mandatory justification (minimum 10 characters, maximum 500 characters). Only users with Admin role can create credit adjustments. Credit adjustments are stored in `credit_adjustments` table with negative amounts. Credits are automatically deducted from the next payment. Admin CANNOT reverse an already-applied credit adjustment. Justification MUST be between 10 and 500 characters. [US5, R17]
  - *Acceptance*: Non-admin users cannot create credit adjustments. Creating without justification is rejected. Credits appear in next payment calculation.

- **FR-010**: System MUST enforce that one student cannot be enrolled in two groups with overlapping schedules. Validation occurs in real-time at enrollment time. [US2]
  - *Acceptance*: Attempting to enroll a student in a group with an overlapping schedule returns 422 error "Horario superpuesto con inscripción activa."

#### Store Module

- **FR-011**: System MUST manage a product catalog with variants (size, color, or custom attributes). Each variant has independent stock, price, and SKU. Maximum 50 variants per product. Variant attributes are stored as JSON and are freely definable (not restricted to predefined sets). [US4]
  - *Acceptance*: Creating a product with 2 variants, each with different stock and price, succeeds. Each variant appears independently in POS search.

- **FR-012**: System MUST update inventory automatically when a sale is confirmed (payment completed and ticket generated). Stock decrement occurs atomically within a database transaction. [US4]
  - *Acceptance*: After confirming a sale, product stock is decremented by the sold quantity. If the transaction fails, stock is not changed.

- **FR-013**: System MUST prevent selling products with stock equal to or less than zero, unless the global setting `negative_stock_allowed` is enabled. This setting is configured in Settings (admin only), not per product. [US4]
  - *Acceptance*: When `negative_stock_allowed = false`, attempting to sell out-of-stock product returns 422 error. When `negative_stock_allowed = true`, the sale proceeds.

- **FR-014**: System MUST generate automatic low-stock alerts when product stock reaches or falls below the configured `minimum_stock` threshold (per product). Alerts are displayed as in-app toasts when the user views the product list or POS terminal. [US4]
  - *Acceptance*: When a sale reduces stock to at or below `minimum_stock`, a toast notification appears for users viewing the product catalog.

- **FR-015**: System MUST manage purchase orders to suppliers with status tracking. Valid status transitions: `pending` → `received`, `pending` → `cancelled`. A received order atomically updates product stock. [US4]
  - *Acceptance*: Creating a purchase order sets status to `pending`. Receiving it updates stock and sets status to `received`. Cancelling sets status to `cancelled`. No other transitions are allowed.

- **FR-016**: System MUST require authorization from a user with `can_approve_discounts` permission when a percentage discount exceeds the global discount threshold configured in Settings. Fixed-amount discounts ALWAYS require authorization if they exceed the threshold value in Bs. The threshold is a single value applied to all products and sales. [US5, US9, R9]
  - *Acceptance*: Applying a discount above the threshold without authorization is rejected. Applying with authorization succeeds.

- **FR-016b**: System MUST support only fixed amount and percentage discount types at POS. BOGO, mixed, and tiered promotions are out of scope for MVP. All discounts are logged per transaction (discount_type, discount_value, discount_amount, authorized_by) for audit purposes. Discounts cannot be combined in a single transaction — only one discount type per sale. [US4, US9]
  - *Acceptance*: POS allows selecting either percentage or fixed discount. Attempting to apply a second discount to the same sale replaces the first. All discount fields are recorded in `store_sales`.

#### Cash Module (Shared)

- **FR-017**: System MUST enforce one cash session per shift (morning/afternoon/night). Shifts are configurable in Settings (default: morning 06:00–12:00, afternoon 12:00–18:00, night 18:00–00:00). When no cash session is open, the system MUST block payment/sale operations and display "No hay caja abierta. Abra una sesión primero". One operator may have only one active session at a time; the operator MUST close the current session before opening another. An operator CAN open a new session in a different shift, but MUST close the current one first. [US1, R1]
  - *Acceptance*: Opening a second session without closing the first is rejected. Attempting a payment with no open session shows the error message.

- **FR-018**: System MUST allow only the operator who opened the cash to close it, unless the user has `can_force_close_cash` permission. When the original operator is unavailable (illness, vacation), an authorized user can force-close. [US1, R1]
  - *Acceptance*: Operator A opens cash. Operator B attempts to close it without `can_force_close_cash` → rejected. Operator B with `can_force_close_cash` → succeeds with mandatory notes.

- **FR-019**: System MUST perform automatic cash reconciliation comparing registered income vs physical cash counted. Formula: `expected = opening_amount + sum(academy_payments) + sum(store_sales) - sum(withdrawals) - sum(expenses)`. `discrepancy = closing_amount - expected`. Any non-zero discrepancy is flagged for review. There is no acceptable discrepancy threshold — all discrepancies must be reviewed by Admin. [US1]
  - *Acceptance*: Closing cash with correct physical count shows zero discrepancy. Any difference is flagged with `discrepancy_pending_review = true`.

- **FR-020**: System MUST allow closing cash with pending discrepancy review. When force-closed or operator-closed with discrepancy, the session status becomes `closed` and `discrepancy_pending_review = true`. There is no time limit for resolution, but discrepancies are prominently displayed on the dashboard until reviewed. [US1]
  - *Acceptance*: Cash can be closed even with discrepancy. Dashboard shows pending discrepancies count.

- **FR-021**: System MUST record `force_close_notes` as mandatory (minimum 10 characters and maximum 500 characters) when cash is closed by a different user than the operator. [US1]
  - *Acceptance*: Force-closing without notes or with notes < 10 characters is rejected. Force-closing with valid notes succeeds and logs the notes.

#### Attendance Module

- **FR-022**: System MUST process barcode scans globally via BarcodeListener from any screen without interrupting the current workflow. After scan processing, focus MUST return to the previous screen/element. [US3, R18]
  - *Acceptance*: Scanning a barcode while on any screen processes the scan and returns focus to the previous element.

- **FR-023**: System MUST prioritize employee lookup over student lookup when scanning a barcode. If the barcode matches both an employee and a student, the employee attendance logic is applied. If the barcode matches neither, the system returns error "Código no registrado en el sistema". [US3, R8]
  - *Acceptance*: Barcode matching both employee and student triggers employee attendance. Barcode matching neither returns error message.

- **FR-024**: System MUST support pause/resume for employees with continuous shifts when the gap between schedule blocks is ≤ 30 minutes (inclusive). When `teacher_schedules` are not configured for an employee with `attendance_required = true`, the system MUST allow scanning without schedule validation and track `raw_hours` only (no `payable_hours` calculation, displayed as "N/A" in reports). [US6, R13, R14]
  - *Acceptance*: Employee with blocks 08:00–09:00 and 09:15–10:15: scanning out at 09:05 pauses shift. Employee without configured schedules: scanning records entry/exit with raw_hours only.

- **FR-025**: System MUST calculate payable hours applying policy rules. For `hourly_professor`: `payable_hours = raw_hours - (late_minutes / 60)`, rounded to 2 decimal places using standard rounding (half up). For `fixed_staff`: `payable_hours = raw_hours` (no penalty applied). [US6, US7, R14, R15]
  - *Acceptance*: Hourly professor with 8.5 raw hours and 30 late minutes → payable_hours = 8.00. Fixed staff with 8.5 raw hours → payable_hours = 8.50.

- **FR-026**: System MUST support manual attendance registration when barcode is forgotten. Manual attendance uses a separate search UI (not the BarcodeListener) with search by name, CI, or phone. Audit trail records `registered_by` (user who performed the registration) and `method='manual'`. [US3, R6, R10]
  - *Acceptance*: Receptionist can search by name/CI/phone, select student/employee, and register entry/exit manually. Record shows `method='manual'` and correct `registered_by`.

#### User Management

- **FR-027**: System MUST enforce 4 fixed roles: Admin, Receptionist/Cashier (`receptionist`), Professor with Access (`professor_with_access`), Attendance Only (`attendance_only`). Base permissions:
  - **Admin**: Full access to all modules, settings, employee management, backup, payroll
  - **Receptionist/Cashier**: Cash operations, student enrollment, payments, attendance registration (no employee management, no settings, no backup)
  - **Professor with Access**: View schedules, register own attendance, view student list (no cash, no payments, no settings)
  - **Attendance Only**: Register attendance via barcode only (no other operations) [US1–US10, R11]
  - *Acceptance*: Each role can only perform its designated operations. Attempting unauthorized operations returns 403 error.

- **FR-028**: System MUST restrict Receptionist from assigning Admin role or activating/deactivating Admin users. Receptionist CAN view the list of Admin users but CANNOT modify them. [US2, R12]
  - *Acceptance*: Receptionist cannot change any user's role to/from Admin. Receptionist can see admin users in the list.

- **FR-029**: System MUST restrict Receptionist from creating employees with `salary_type` other than `hourly` or `daily`. Receptionist CAN modify `salary_type` of existing employees (the restriction applies only to creation). [US2, R12]
  - *Acceptance*: Receptionist creating employee with `salary_type = 'monthly'` is rejected. Receptionist updating existing employee's salary_type succeeds.

- **FR-030**: System MUST support granular permissions: `can_force_close_cash` and `can_approve_discounts`. These are assignable by Admin to individual users (not to roles). Multiple permissions CAN be assigned in a single operation. [US1, US5, R11]
  - *Acceptance*: Admin can assign both permissions to a user in one API call. Non-admin users cannot modify permissions.

- **FR-031**: System MUST allow Admin to configure per-user: `attendance_required` (default: false), `salary_type` (default: 'none'), `payment_basis` (default: null), `hourly_rate` (default: 0.00), `fixed_salary` (default: 0.00). [US6, US7]
  - *Acceptance*: Admin can update employee configuration. Default values are applied when not specified.

#### Dashboard & Reports

- **FR-032**: System MUST display consolidated read-only KPIs from both Academy and Store modules. KPIs include: active students, attendance rate today, students inside now, chronic absentees (3+ consecutive), low stock products, today's sales count/total, open cash sessions, today's total income, discrepancies pending, force closes pending. Data refreshes on page load (not real-time). [US8, R4]
  - *Acceptance*: Dashboard shows all listed KPIs with correct data from both modules. Data updates when page is reloaded.

- **FR-032a**: Dashboard widgets MUST show a loading spinner while data is being fetched, and display cached data (TTL: 5 minutes) if available. [US8]
  - *Acceptance*: On dashboard load, spinners appear briefly. Cached data appears immediately while fresh data loads.

- **FR-033**: System MUST show weekly birthdays (students with birthdays in the next 7 days) with WhatsApp buttons. Only active students are included. WhatsApp buttons use configurable message templates from Settings. [US8]
  - *Acceptance*: Dashboard shows students with birthdays this week. Clicking WhatsApp button opens `wa.me` with pre-filled message.

- **FR-034**: System MUST show upcoming expirations (enrollments expiring within 30 days by default, configurable) with WhatsApp buttons using configurable message templates. [US8]
  - *Acceptance*: Dashboard shows students with enrollments expiring within 30 days. WhatsApp button opens with personalized message.

- **FR-035**: System MUST generate all reports with Excel and PDF export capability. Specific format support: Attendance reports (Excel + PDF), Sales reports (Excel + PDF), Inventory reports (Excel + PDF), Payroll reports (Excel + PDF). [US8]
  - *Acceptance*: Each report type can be exported in both Excel and PDF formats.

- **FR-036**: System MUST support configurable WhatsApp message templates with placeholders: `{name}`, `{group}`, `{days_remaining}`, `{amount}`, `{age}`, `{tutor_name}`, `{business_name}`. Placeholders are case-sensitive and replaced at send time. Maximum template length: 1000 characters. When a placeholder has no available value, it is replaced with an empty string (no error). [US8]
  - *Acceptance*: Template "Hola {name}, tu plan {group} vence en {days_remaining} días" with student data produces correct message. Missing data produces empty string for that placeholder.

#### Backup

- **FR-037**: System MUST support manual backup export (ZIP with SQL dump only — uploaded files/images are NOT included) and import (restore from ZIP). If the backup file exceeds 2GB, the system MUST reject with error "Archivo de backup excede el tamaño máximo permitido". [US10]
  - *Acceptance*: Export generates a ZIP with SQL dump. Import restores the database. Files > 2GB are rejected.

- **FR-038**: System MUST log all backup operations in `backup_logs` table with file name, size (bytes), user, notes, status (success/failed), and error_message (if failed). Logs are retained indefinitely (no automatic purging). [US10]
  - *Acceptance*: After backup export/import, `backup_logs` contains a record with all required fields.

#### Printing & Offline

- **FR-039**: System MUST generate receipts and tickets as PDF within 2 seconds for immediate display. If generation exceeds 2 seconds, the system MUST display a toast "Generando documento..." and continue processing. [US1, US4]
  - *Acceptance*: PDF receipt appears within 2 seconds. If slower, loading toast is shown.

- **FR-040**: System MUST support direct thermal printing via WebUSB + ESC/POS as primary method, PDF as fallback. Printer availability is detected via WebUSB API; if no printer is connected or available, the system automatically falls back to PDF. [US1, US4]
  - *Acceptance*: With thermal printer connected, pressing print sends ESC/POS data. Without printer, PDF is generated.

- **FR-041**: When database is unreachable, the system MUST display a full-screen error message with automatic retry every 5 seconds. The user CAN also trigger a manual retry via a button. No operations may proceed until connection is restored. [NFR]
  - *Acceptance*: Disconnecting database shows full-screen error. System retries automatically. Manual retry button works.

- **FR-042**: When network connection is lost during a sale transaction, the system MUST complete the sale locally and queue it for sync. Maximum 50 offline sales can be accumulated before the system blocks new offline sales and displays "Límite de ventas offline alcanzado. Conecte a la red para continuar." [US4]
  - *Acceptance*: Sale completes locally when offline. After 50 queued sales, new sales are blocked until connectivity is restored.

- **FR-043**: System MUST synchronize offline sales to server when network connectivity is restored, marking each synchronized record with a `synced_at` timestamp. If the same product was sold offline and online simultaneously, the offline sale is processed normally (no conflict — stock may go negative if `negative_stock_allowed` is true). [US4]
  - *Acceptance*: After reconnection, offline sales appear in the server. Each record has `synced_at` populated.

- **FR-044**: All list views MUST support pagination with configurable items per page (default 15, options: 15/25/50). The configuration is per-user (stored in user preferences), not global. [All US]
  - *Acceptance*: User can change page size. Setting persists across sessions.

- **FR-045**: System MUST validate email format on user creation (simplified RFC 5322: `local@domain.tld`). International domains (with accented characters) are accepted. [US2]
  - *Acceptance*: Creating user with `user@example.com` succeeds. Creating with `invalid-email` fails. Creating with `usuario@dominio.com` succeeds.

- **FR-046**: Receipt numbers MUST follow format `REC-YYYYMMDD-NNN` (sequential per day, resets daily). Ticket numbers MUST follow `TKT-YYYYMMDD-NNN` (sequential per day). Maximum 999 per day per format. [US1, US4]
  - *Acceptance*: First receipt of the day is `REC-20260726-001`, second is `REC-20260726-002`.

- **FR-047**: Student search MUST support filtering by name, CI, phone, and group. The search is case-insensitive and supports partial matches. [US2, US3]
  - *Acceptance*: Searching "carlos" finds "Carlos Perez". Searching by partial CI "1234" finds matching students.

- **FR-048**: User sessions MUST expire after 8 hours of inactivity. Active sessions (with user interaction) are refreshable. The session expiry middleware checks last activity timestamp. [All US]
  - *Acceptance*: After 8 hours of no interaction, user is logged out. Active use refreshes the session.

- **FR-049**: System MUST include mandatory production seeders: 4 fixed roles (admin, receptionist, professor_with_access, attendance_only), default Admin user (admin@academia.local), swimming plans (Mensual Regular, Trimestral, Semestral, Intensivo, Verano, Privado, Terapéutico), and default product categories (Accesorios, Nutrición, Equipamiento, Ropa). These seeders run on `php artisan db:seed` and are required for first-run operation. [Setup]
  - *Acceptance*: After fresh migration + seed, system has 4 roles, 1 admin user, 7 plans, and default categories available.

### Non-Functional Requirements

- **NFR-001**: System MUST handle concurrent access to the same product in POS via optimistic locking (version field on `store_products`). Total concurrent users: 20 (combined across all modules, not per module). Response time under full load: ≤ 2 seconds for 95% of operations. [US4]
  - *Acceptance*: Two users selling the same product simultaneously: second sale fails gracefully if stock is insufficient. All operations complete within 2 seconds with 20 concurrent users.

- **NFR-002**: All interactive elements MUST be keyboard-navigable. Color contrast MUST meet WCAG 2.1 AA (4.5:1 for normal text, 3:1 for large text). [All US]
  - *Acceptance*: All buttons, inputs, and links are reachable via Tab key. Color contrast passes automated accessibility check.

- **NFR-003**: CSRF protection enabled on all forms. Rate limiting on login endpoint: 5 attempts per minute per IP. Passwords hashed with bcrypt (cost 12). [Auth]
  - *Acceptance*: 6th login attempt within 1 minute returns 429 error. CSRF token required on all form submissions.

- **NFR-004**: Audit trail MUST cover: attendance registration (barcode/manual), cash open/close, force closes, payments, sales, credit adjustments, backup operations. All audit records include `registered_by` (user_id) and `created_at`. Logs retained indefinitely. [All US]
  - *Acceptance*: Every critical operation has a corresponding audit record with correct user and timestamp.

### Business Rules (Non-Negotiable)

- **R1**: Una sesión de caja por turno. El mismo operador abre y cierra (excepto con permiso `can_force_close_cash`). [FR-017, FR-018]
- **R2**: Sin referencias cruzadas en modelos (Academy no conoce Store). Comunicación solo vía eventos o servicio de reportes. [FR-011–FR-016b]
- **R3**: Sin lógica de negocio compartida entre módulos Academy y Store. Excepción: Dashboard (solo lectura). [Architecture]
- **R4**: Reportes consolidados solo en Dashboard (modo solo lectura). [FR-032]
- **R5**: Usuarios con acceso por módulo según rol asignado. [FR-027]
- **R6**: Alumnos solo registran entrada (dentro de su horario ± tolerancia). Botón de "Cierre Masivo" para salida. [FR-003, FR-004, FR-026]
- **R7**: Antigüedad visible al momento del cobro (sin descuento automático). [FR-008]
- **R8**: Asistencia universal con prioridad de rol (empleado > alumno). [FR-023]
- **R9**: Promociones manuales configurables por evento. [FR-016, FR-016b]
- **R10**: Código de barras = CI (con fallback único `ACAD-XXXXXX`). Registro manual si olvida tarjeta. [FR-001, FR-026]
- **R11**: Roles fijos (4) + permisos granulares (`can_force_close_cash`, `can_approve_discounts`). [FR-027, FR-030]
- **R12**: Acceso configurable. Restricciones de Recepcionista: no puede asignar rol Admin, no puede crear empleados con `salary_type` != hourly/daily. [FR-028, FR-029]
- **R13**: Horarios variables por bloque (múltiples bloques por día, huecos ≤ 30 min = misma jornada). [FR-024]
- **R14**: Políticas de asistencia fijas: Profesor por Hora (con descuento por tardanza) y Personal Fijo (sin descuento). [FR-025]
- **R15**: Tipo de pago configurable por cada empleado (none, hourly, daily, weekly, biweekly, monthly). [FR-031]
- **R16**: Congelación simple sin límite de días, permite retroactividad con justificación. [FR-007]
- **R17**: Ajuste de Crédito Excepcional (solo Admin, con justificación obligatoria). [FR-009]
- **R18**: Acceso por Eventos (BarcodeListener) desacoplado de pantallas. [FR-022]

---

### Key Entities

- **Person**: Core identity entity. One physical person = one record. Contains CI (unique), name, phone, whatsapp_phone, birth_date, emergency contact, gender, address, photo. Shared across Academy and Store modules.
- **User**: Login credentials linked to a person. Contains email, password, role (enum: 4 values), can_login, is_active, can_force_close_cash, can_approve_discounts, last_login_at.
- **Employee**: Person who works at the academy or store. Linked to a person and optionally a user. Has attendance_required, salary_type, payment_basis, hourly_rate, fixed_salary, attendance_policy, hire_date.
- **Student**: Person who attends classes. Has enrollment_date, tutor_person_id, tutor_name, tutor_phone. Linked to enrollments, payments, credit_adjustments.
- **Card**: Barcode card linked to a person. Barcode = CI (or generated `ACAD-XXXXXX`). barcode_type = 'ci' or 'generated'. Used for attendance scanning.
- **AcademicPlan**: Defines pricing, duration in days, and description. Types: regular (monthly, quarterly, semester) and special (intensive, summer, private, therapeutic).
- **AcademicGroup**: Defines schedule (start_time, end_time, days_of_week), capacity, enrolled_count, assigned professor, tolerance_minutes. Permanent groups (not cyclical).
- **AcademicEnrollment**: Links student to group and plan with start_date, end_date, price_paid, status (active/frozen/completed/cancelled).
- **AcademicFreeze**: Records freeze periods for enrollments. Extends enrollment end_date. Supports retroactive freezes with justification and `is_retroactive` flag.
- **AcademicPayment**: Records student payments linked to cash_session and enrollment. Includes amount, original_amount, discount_amount, payment_method, promotion_id, receipt_number (unique, format REC-YYYYMMDD-NNN).
- **AcademicPromotion**: Event-based promotions with type (percentage/fixed), applies_to (enrollment/plan/product), validity dates, conditions (JSON), usage limits, seniority conditions.
- **CreditAdjustment**: Admin-only exceptional credits (negative amounts) applied to student balance, with mandatory justification. Linked to student and optionally to a payment.
- **CashSession**: One per shift. Records user_id, shift (morning/afternoon/night), opening_amount, closing_amount, status (open/closed), opened_at, closed_at, discrepancy fields, force_close fields.
- **CashMovement**: Records withdrawals, expenses, and adjustments during a cash session. Categorized by type (withdrawal/expense/adjustment) and module (academy/store/general).
- **StaffAttendance**: Employee entry/exit records with status (inside/completed/auto_closed/paused), pause tracking, raw_hours, payable_hours, late_minutes, policy_applied, method (barcode/manual).
- **StudentAttendance**: Student entry records (entry only) with schedule window validation, minutes_late, is_within_window, method (barcode/manual).
- **TeacherSchedule**: Employee schedule blocks with day_of_week (0=Sunday, 6=Saturday), start_time, end_time, assigned group (nullable for general staff).
- **StoreProduct**: Product catalog with code (SKU, unique), name, category, description, sale_price, cost_price, stock, minimum_stock, image_url, has_variants.
- **StoreProductVariant**: Product variant with independent stock and price. Contains sku (unique), name, attributes (JSON), sale_price, cost_price, stock.
- **StoreSale**: Sales record linked to cash_session. Contains ticket_number (unique, format TKT-YYYYMMDD-NNN), subtotal, discount fields, total, payment_method, discount_authorized_by.
- **StoreSaleItem**: Individual items within a sale, linked to product and optional variant. Contains quantity, unit_price, discount_amount, total.
- **StoreSupplier**: Supplier contact information (name, contact_person, phone, email, address, notes).
- **StorePurchaseOrder**: Purchase orders to suppliers with order_number (unique), status (pending/received/cancelled), total_amount, expected_date, received_at.
- **StoreInventoryMovement**: Complete history of stock entries and exits with type (sale/purchase/adjustment/return), quantity, previous_stock, new_stock, reference morphable.
- **PayrollRecord**: Manual payroll payments with snapshot of employee configuration at payment time (hourly_rate_snapshot, fixed_salary_snapshot), hours tracking (raw_hours, payable_hours), suggested_amount vs paid_amount, justification.
- **BackupLog**: Export/import operations log with action (export/import), file_name, file_size, notes, status (success/failed), error_message.
- **ReminderMessage**: WhatsApp message templates by type (birthday/expiration/promotion/custom) with placeholders, name, is_active.
- **Setting**: Global system settings as key-value pairs with group (academy/store/cash/general) and description. Values are JSON-encoded.

---

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Receptionist can complete a cash open-register-close cycle in under 3 minutes total (from opening to closing, including at least one payment and one sale)
- **SC-002**: Barcode scan response time is under 100ms (95th percentile) from scan to notification display under normal load (≤20 concurrent users). This includes employee lookup, student lookup, and attendance recording
- **SC-003**: Student enrollment wizard completes in under 5 minutes with all steps validated (including time for person data entry, plan selection, payment, and card print). This assumes the person does not already exist in the system
- **SC-004**: System supports 20 concurrent users (combined across all modules) without more than 10% degradation in response time compared to single-user baseline. Response time measured at 95th percentile
- **SC-005**: All financial operations (payments, sales, cash reconciliation) complete in under 2 seconds (95th percentile)
- **SC-006**: 95% of barcode scans are processed and displayed as notifications within 100ms
- **SC-007**: Cash reconciliation accuracy is 100% assuming operator counts physical cash correctly; system calculation is always exact (no floating-point rounding errors due to DECIMAL(10,2))
- **SC-008**: All reports generate in under 5 seconds for date ranges up to 1 year
- **SC-009**: Backup export completes in under 30 seconds for databases up to 1GB
- **SC-010**: Zero data loss during cash operations through mandatory transaction wrapping (`DB::transaction()`)
- **SC-011**: WhatsApp message templates generate correctly with all placeholders replaced for 100% of cases (no unresolved placeholders in output)
- **SC-012**: System operates 100% offline for core operations (attendance, payments, sales, cash, inventory) without any internet dependency; only WhatsApp integration and future cloud backup require internet

---

## Assumptions

- The system operates in a local network environment with no internet requirement for core operations
- Maximum 20 concurrent users at any given time (combined across all modules)
- All users interact through PC desktop browsers (Chrome 89+, Edge 89+)
- The business has exactly one physical location with one reception desk
- Barcode scanners act as USB keyboard input (HID mode)
- Thermal printers are connected via USB and support ESC/POS protocol
- The system uses a single database for all modules (Academy, Store, Shared)
- Spanish is the primary language for all user-facing text
- Currency is Bolívares (Bs) with DECIMAL(10,2) precision for all monetary fields
- Historical records are retained indefinitely (no automatic deletion)
- The system replaces any existing paper-based or spreadsheet-based management
- There is always at least one Admin user available for oversight operations
- Students are minors (children) managed through their tutors for payment purposes
- The business operates 6 days a week with 3 shifts (morning, afternoon, night)
- All barcode cards use Code128 symbology
- The system is single-tenant (one business, one installation)
- Spanish is the only language in MVP; i18n support is a future consideration
- Minimum browser versions: Chrome 89+, Edge 89+ (required for WebUSB)
- Minimum versions: PHP 8.3, Laravel 11, MariaDB 10.11, Node.js 20
- If concurrent users exceed 20, system may require horizontal scaling (future consideration)
- Multi-tenant architecture is a future architectural decision, not in scope for MVP
- All users interact through PC desktop browsers only (no mobile/tablet in MVP)
- The business has exactly one physical location with one reception desk

---

## Decisiones de Diseño

Las siguientes decisiones resuelven ambigüedades identificadas durante la revisión de requisitos (checklist CHK001–CHK098). Cada decisión se basa en el contexto del negocio y las reglas de la constitución.

### D001 — Criterio de Duplicado de Persona (CHK001–CHK002)
- **Duplicado** se define exclusivamente por `ci` (Cédula de Identidad). Nombre, teléfono y email NO son criterios de duplicado.
- Al detectar persona con misma CI: sistema muestra error `"Persona ya registrada"` y bloquea la creación. No se permite merge ni override.

### D002 — Campos Obligatorios del Wizard de Inscripción (CHK003–CHK004)
- **Paso 1 (Datos Personales)**: `first_name*`, `last_name*`, `ci*`, `phone*`, `birth_date*` (email opcional)
- **Paso 2 (Selección)**: `group_id*`, `plan_id*`
- **Paso 3 (Pago)**: `price_paid*`, `payment_method*`
- **Paso 4 (Tarjeta)**: Auto-generada (sin input requerido)
- El wizard permite retroceder entre pasos **sin perder datos** (estado preservado en frontend con Zustand).

### D003 — Rango de Tolerancia de Asistencia (CHK005–CHK006)
- Rango válido: **0–120 minutos**. Default: 15 minutos.
- Cuando tolerancia = 0: **rechazo estricto**. Escaneo fuera del horario exacto es rechazado.

### D004 — Comportamiento de Asistencia Duplicada (CHK007)
- El sistema **rechaza** con error `"Asistencia ya registrada para hoy"`. No sobrescribe ni alerta — rechazo directo.

### D005 — Alerta de Retención por Inasistencia (CHK008–CHK009)
- "Consecutivas" cuenta **solo días hábiles del horario del grupo** (no días calendario).
- Cuando el alumno asiste después de una alerta, la alerta se marca **automáticamente como resuelta**.

### D006 — Transferencia entre Grupos (CHK010–CHK011)
- Un alumno **puede estar inscrito en múltiples grupos simultáneamente**, siempre que los horarios NO se superpongan.
- La transferencia **preserva el historial de asistencia** del grupo anterior.

### D007 — Congelación de Inscripción (CHK012–CHK013)
- **Sin límite práctico** de días de congelación (R16). El dashboard muestra alerta de congelaciones > 90 días para revisión.
- Congelaciones retroactivas **pausan el cálculo de antigüedad** durante el periodo congelado.

### D008 — Visualización de Antigüedad (CHK014)
- Antigüedad se muestra en **ambos**: formulario de registro de pago Y vista de detalle del alumno.

### D009 — Ajustes de Crédito (CHK015–CHK016)
- Justificación: **mínimo 10 caracteres, máximo 500 caracteres**.
- Admin **NO puede revertir** un ajuste de crédito ya aplicado a un pago.

### D010 — Validación de Horarios Superpuestos (CHK017)
- Validación **en tiempo real** al momento de inscribir. No se permite batch/periódica.

### D011 — Variantes de Producto (CHK018–CHK019)
- Máximo **50 variantes** por producto.
- Atributos son **completamente libres** (JSON flexible). No hay conjunto predefinido de attributes.

### D012 — Confirmación de Venta (CHK020)
- "Confirmación" = **pago completado Y ticket generado**. El stock se decrementa en ese momento.

### D013 — Configuración de Stock Negativo (CHK021)
- Se configura **globalmente en Settings** (no por producto). Campo: `negative_stock_allowed`.

### D014 — Alertas de Stock Bajo (CHK022–CHK023)
- Mínimo de stock se configura **por producto** (`minimum_stock`).
- Canal de alerta: **in-app toast** al ver lista de productos o terminal POS. No email ni WhatsApp.

### D015 — Transiciones de Órdenes de Compra (CHK024)
- Transiciones válidas: `pending → received`, `pending → cancelled`. **No se permiten** `received → cancelled` ni `cancelled → pending`.

### D016 — Autorización de Descuentos (CHK025–CHK026)
- Porcentaje válido: **0–100%**. Umbral configurable en Settings (monto en Bs).
- Si el autorizador no está disponible: **el descuento no se procesa**. El usuario debe buscar autorización antes de continuar.

### D017 — Tipos de Descuento (CHK027–CHK028)
- **Un solo tipo de descuento por venta**. No se pueden combinar porcentaje + monto fijo.
- Campos logueados por transacción: `discount_type`, `discount_value`, `discount_amount`, `authorized_by`.

### D018 — Turnos de Caja (CHK029–CHK030)
- Duración por defecto: mañana 06:00–12:00, tarde 12:00–18:00, noche 18:00–00:00. **Configurable en Settings**.
- Al no haber caja abierta: sistema muestra error `"No hay caja abierta. Abra una sesión primero"` y sugiere abrir sesión.

### D019 — Cierre de Caja por Tercero (CHK031)
- Si el operador original no está disponible: usuario con permiso `can_force_close_cash` puede cerrar. Se registra `force_closed_by` y `force_close_notes` obligatorio.

### D020 — Reconciliación de Caja (CHK032–CHK033)
- **Sin umbral de discrepancia aceptable**. Cualquier diferencia ≠ 0 requiere revisión.
- **Solo Admin** puede revisar y resolver discrepancias pendientes.

### D021 — Plazo de Resolución de Discrepancias (CHK034)
- **Sin plazo límite**. Las discrepancias quedan pendientes hasta que Admin las revise. Se muestran prominentemente en el dashboard.

### D022 — Notas de Cierre Forzado (CHK035)
- **Mínimo 10 caracteres, máximo 500 caracteres**.

### D023 — Focus del BarcodeListener (CHK036)
- Después del escaneo, el focus **regresa al elemento/pantalla anterior** automáticamente.

### D024 — Código No Registrado (CHK037)
- Si el código no coincide con empleado ni estudiante: muestra `"Código no registrado en el sistema"`.

### D025 — Pausa de Jornada (CHK038–CHK039)
- Gap ≤ 30 minutos (inclusivo) = **misma jornada** (pausa). Edge case: exactamente 30 min = pausa.
- En reportes se distingue `raw_hours` vs `payable_hours`. Si no hay `teacher_schedules` configurados: `payable_hours` = "N/A".

### D026 — Redondeo de Horas Pagables (CHK040)
- Redondeo **estándar** (round half up): `payable_hours = round(raw_hours - (late_minutes / 60), 2)`.

### D027 — Búsqueda de Asistencia Manual (CHK041)
- Campos de búsqueda: **nombre, CI, teléfono**. Búsqueda case-insensitive con coincidencia parcial.

### D028 — Permisos por Rol (CHK042)
- **Admin**: Acceso total a todos los módulos, settings, empleados, backup, payroll.
- **Recepcionista**: Caja, inscripción, pagos, asistencia. Sin gestión de empleados, settings ni backup.
- **Profesor con Acceso**: Ver horarios, registrar asistencia propia, ver lista de alumnos. Sin caja, pagos ni settings.
- **Solo Asistencia**: Registrar asistencia vía barcode únicamente.

### D029 — Visibilidad de Admins (CHK043)
- Recepcionista **PUEDE ver** la lista de usuarios Admin pero **NO puede modificarlos**.

### D030 — Restricción de salary_type (CHK044)
- Al **crear** empleado: Recepcionista solo puede usar `hourly` o `daily`.
- Al **modificar** empleado existente: Recepcionista **SÍ puede** cambiar salary_type.

### D031 — Asignación Múltiple de Permisos (CHK045)
- Admin **puede asignar múltiples permisos** en una sola operación (`PUT /employees/{id}/permissions`).

### D032 — Valores por Defecto de Employee Config (CHK046)
- `attendance_required`: **false**
- `salary_type`: **'none'**
- `payment_basis`: **null**
- `hourly_rate`: **0.00**
- `fixed_salary`: **0.00**

### D033 — KPIs del Dashboard (CHK047–CHK048)
- KPIs: estudiantes activos, tasa de asistencia hoy, alumnos dentro ahora, faltantes crónicos (3+), productos bajo stock, ventas del día (count/total), cajas abiertas, ingreso total del día, discrepancias pendientes, cierres forzados pendientes.
- Frecuencia de actualización: **al cargar la página** (no real-time, no polling).

### D034 — Cache del Dashboard (CHK049)
- TTL del caché: **5 minutos**.

### D035 — Widget de Cumpleaños (CHK050–CHK051)
- Incluye **solo alumnos activos**. No incluye alumni.
- Formato: usa **templates configurables** en Settings (con placeholders: `{name}`, `{age}`, `{group}`, `{tutor_name}`).

### D036 — Rango de Vencimientos (CHK052)
- Default: **30 días** antes del vencimiento. Configurable en Settings.

### D037 — Formatos de Exportación de Reportes (CHK053)
- **Todos los reportes** soportan ambos formatos: Excel + PDF.

### D038 — Templates de WhatsApp (CHK054–CHK055)
- Longitud máxima del template: **1000 caracteres**.
- Placeholder sin valor → se reemplaza por **string vacío** (sin error).

### D039 — Contenido del Backup (CHK056–CHK057)
- Backup incluye **solo volcado SQL**. NO incluye archivos subidos (imágenes de productos, etc.).
- Si el backup excede **2GB**: se rechaza con error `"Archivo de backup excede el tamaño máximo permitido"`.

### D040 — Retención de Logs de Backup (CHK058)
- Logs se conservan **indefinidamente**. No se purgan automáticamente.

### D041 — Fallback de PDF (CHK059)
- Si la generación excede 2 segundos: muestra toast `"Generando documento..."` y **continúa procesando**. El PDF se muestra al completarse.

### D042 — Detección de Impresora (CHK060)
- Disponibilidad detectada vía **WebUSB API**. Si no hay impresora conectada, se usa PDF como fallback automáticamente.

### D043 — Retry de Base de Datos (CHK061)
- Retry automático cada 5 segundos. Usuario **PUEDE forzar retry manual** con botón.

### D044 — Límite de Ventas Offline (CHK062)
- Máximo **50 ventas offline** acumuladas. Después se bloquean nuevas ventas con mensaje `"Límite de ventas offline alcanzado. Conecte a la red para continuar."`.

### D045 — Conflicto de Sincronización Offline (CHK063)
- **Sin manejo especial de conflictos**. La venta offline se procesa normalmente. Stock puede ir negativo si `negative_stock_allowed = true`.

### D046 — Paginación por Usuario (CHK064)
- Configuración de items por página es **por usuario** (guardado en preferencias), no global. Default: 15. Opciones: 15/25/50.

### D047 — Validación de Email (CHK065)
- Acepta dominios internacionales (con ñ, tildes). Formato simplificado RFC 5322: `local@domain.tld`.

### D048 — Formato de Números de Recibo (CHK066)
- Recibos: `REC-YYYYMMDD-NNN` (secuencial por día, resetea diariamente). Tickets: `TKT-YYYYMMDD-NNN`. Máximo 999 por día por formato.

### D049 — Búsqueda de Estudiantes (CHK067)
- Soporta filtrado por **nombre, CI, teléfono y grupo**. Búsqueda case-insensitive con coincidencia parcial.

### D050 — Expiración de Sesiones (CHK068)
- Sesiones expiran después de **8 horas de inactivity**. Sesiones activas (con interacción) son refreshables.

### D051 — Concurrencia y Rendimiento (CHK069–CHK073)
- 20 usuarios concurrentes **total** (combinando todos los módulos), no por módulo.
- Tiempo de respuesta bajo carga: **≤ 2 segundos** (percentil 95).
- No hay NFR-02 (backup window) ni NFR-03 (database size) en la especificación actual. Se asume backup < 30 segundos (SC-009) y retención indefinida.
- Barcode processing: **< 100ms end-to-end** (scan → notificación en pantalla), incluyendo lookup de empleado/estudiante y grabación de asistencia.

### D052 — Criterios de Éxito (CHK074–CHK077)
- SC-001 (enrollment < 5 min): **No incluye** tiempo de búsqueda de persona existente. Asume persona nueva.
- SC-002 (barcode < 200ms): Es **end-to-end** (scan → respuesta en pantalla). El SC actualiza a < 100ms.
- SC-007 (reconciliación 100%): usa DECIMAL(10,2). **Sin tolerancia de redondeo** — cálculo siempre exacto.
- SC-004 (20 usuarios): Es **concurrente** (todos operando simultáneamente).

### D053 — Calidad de Historias de Usuario (CHK078–CHK080)
- Las 10 historias siguen formato correcto "Como... Quiero... Para que...".
- Cada historia tiene criterios de aceptación numéricos verificables (4-6 escenarios cada una).
- Cubren los 4 módulos: academia, store, attendance, dashboard.

### D054 — Cobertura de Edge Cases (CHK081–CHK084)
- 23 edge cases cubren escenarios críticos: concurrencia (#12), estados inválidos (#6, #9, #15), operaciones simultáneas (#12), datos faltantes (#10, #14).
- Cada edge case define acción del sistema (no solo describe el problema).

### D055 — Consistencia de Requisitos (CHK085–CHK095)
- Cada FR tiene al menos una US que lo referencia.
- No existen FRs que se contradigan entre sí.
- Todos los campos de FRs existen en data-model.md.
- Roles de FR-027 son los únicos definidos (4 fijos).
- Permisos `can_force_close_cash` y `can_approve_discounts` están en FR-030 y en el esquema de users.
- Tablas referenciadas existen en data-model.md.
- Mensajes de error tienen texto exacto en FRs.
- Fórmulas (FR-019, FR-025) son matemáticamente consistentes con DECIMAL(10,2).
- Tiempos límite (2s PDF, 100ms barcode, 30s backup) son mutuamente consistentes.
- No existen palabras ambiguas ("debería", "podría", "generalmente") — todos son MUST/SHALL.

### D056 — Fuera de Alcance (CHK096–CHK098)
- Data migration de planillas/papel: **fuera de scope para MVP**.
- BOGO/mixed/tiered promotions: **fuera de scope para MVP**. Solo porcentaje y monto fijo.
- Importación de datos: **fuera de scope para MVP**.

### D057 — Política de Métodos HTTP: PUT para Todas las Actualizaciones
- **Decisión**: Se usa `PUT` para todas las operaciones de actualización en la API. No se utiliza `PATCH` en ningún endpoint.
- **Justificación**: Simplifica la implementación y mantiene consistencia. `PUT` representa reemplazo completo del recurso; los clientes envían el objeto completo con todos los campos.
- **Impacto**: Todos los endpoints de actualización (employees, students, plans, products, etc.) usan `PUT`. No hay endpoints `PATCH` en los contratos.

### D058 — Excepción de Tiempo de Respuesta (Constitución §V)
- **Decisión**: El tiempo de respuesta objetivo es **≤ 2 segundos al percentil 95** bajo carga completa (20 usuarios concurrentes), no 200ms como indica la constitución.
- **Justificación**: La constitución establece "< 200ms en promedio" para todas las operaciones. Este objetivo es inviable para consultas complejas (reportes, dashboard KPIs, búsquedas con joins). El estándar de la industria para aplicaciones web internas es ≤ 2s p95. Las operaciones simples (login, scan barcode, CRUD básico) sí cumplen < 200ms.
- **Impacto**: NFR-001 y SC-005 definen ≤ 2s p95 como objetivo de rendimiento. Las operaciones de barcode scan mantienen < 100ms (SC-002, SC-006). Esta excepción está documentada como enmienda temporal a la constitución.

---

## Out of Scope

- **Data migration**: Importing data from paper records, spreadsheets, or legacy systems. A future Import Wizard may be added.
- **BOGO/mixed/tiered promotions**: Only percentage and fixed-amount discounts are supported in MVP.
- **Cloud backup**: All backups are local. Cloud backup is a future consideration.
- **Mobile/tablet interface**: MVP is desktop-only. Mobile responsive design is a future consideration.
- **Multi-tenant architecture**: Single business, single installation only.
- **Internationalization (i18n)**: Spanish only in MVP.
- **Real-time updates**: Dashboard and reports refresh on page load, not via WebSocket/polling.
- **WhatsApp message sending**: The system generates `wa.me` URLs with pre-filled messages. Actual message sending is done manually by the user through WhatsApp Web/App.
- **Automated backups**: All backups are manual (triggered by admin). Scheduling is a future consideration.
- **Advanced reporting**: Custom report builder, ad-hoc queries, and data visualization beyond the defined report types are out of scope.
