# API Contract: Academy Module

**Base URL**: `api/v1/academy`
**Auth**: Sanctum session, role-based middleware

**Format Standards**:
- All timestamps in responses are ISO 8601: `YYYY-MM-DDTHH:MM:SS`
- Date-only fields (birth_date, start_date, etc.) return as `YYYY-MM-DDTHH:MM:SS` with time `00:00:00`
- Amounts are decimal numbers (e.g., `100.00`) without currency symbol in JSON. "Bs" only in user messages
- All list endpoints return paginated format: `{ success, data: { data: [...], current_page, last_page, per_page, total } }`
- Default `per_page`: 15

---

## Common Error Responses

All endpoints may return the following error formats:

### 422 — Validation Error
```json
{
  "success": false,
  "message": "Error de validación",
  "errors": {
    "field_name": ["El campo es obligatorio"]
  }
}
```

### 403 — Authorization Error
```json
{
  "success": false,
  "message": "No tiene permisos para realizar esta acción"
}
```

### 404 — Not Found
```json
{
  "success": false,
  "message": "Recurso no encontrado"
}
```

### 409 — Conflict
```json
{
  "success": false,
  "message": "Asistencia ya registrada para hoy"
}
```

### 500 — Server Error
```json
{
  "success": false,
  "message": "Error interno del servidor"
}
```

---

## Students

### GET /students

List students with pagination and filters.

**Query params**: `page`, `per_page` (default 15), `search` (name/CI), `is_active`, `group_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "person": { "id": 1, "first_name": "Carlos", "last_name": "Perez", "ci": "12345678" },
        "tutor_name": "Maria Perez",
        "tutor_phone": "+584121234567",
        "enrollment_date": "2026-01-15T00:00:00",
        "is_active": true,
        "active_enrollment": {
          "id": 1,
          "group": { "id": 1, "name": "Natación Kids A" },
          "plan": { "id": 1, "name": "Mensual Regular", "price": 50.00 },
          "status": "active",
          "end_date": "2026-08-15T00:00:00"
        }
      }
    ],
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 72
  }
}
```

---

### POST /students

Create student via enrollment wizard (4 steps).

**Request**:
```json
{
  "person": {
    "first_name": "Carlos",
    "last_name": "Perez",
    "ci": "12345678",
    "phone": "+584121234567",
    "whatsapp_phone": "+584121234567",
    "birth_date": "2015-06-20T00:00:00",
    "gender": "M",
    "emergency_contact": "+584129876543",
    "photo_url": null
  },
  "tutor": {
    "person_id": 5,
    "name": "Maria Perez",
    "phone": "+584121234567"
  },
  "enrollment": {
    "group_id": 1,
    "plan_id": 1,
    "start_date": "2026-07-25T00:00:00",
    "price_paid": 50.00,
    "payment_method": "cash"
  }
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "student": { "id": 12, "person": { "first_name": "Carlos", "ci": "12345678" } },
    "enrollment": { "id": 12, "status": "active", "group": { "name": "Natación Kids A" } },
    "card": { "barcode": "12345678", "barcode_type": "ci" },
    "receipt_url": "/api/v1/academy/enrollments/12/receipt"
  },
  "message": "Alumno inscrito exitosamente"
}
```

**Validations**:
- Person CI must be unique in `people` table
- Group must have available capacity
- Student cannot have overlapping schedule enrollment (FR-010)
- Price must match plan price (unless admin override)

---

### GET /students/{id}

Get student detail with active enrollment, attendance history, and payment history.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "person": { "id": 1, "first_name": "Carlos", "last_name": "Perez", "ci": "12345678", "birth_date": "2015-06-20T00:00:00", "emergency_contact": "+584129876543", "photo_url": null },
    "tutor": { "person_id": 5, "name": "Maria Perez", "phone": "+584121234567" },
    "enrollment_date": "2026-01-15T00:00:00",
    "seniority_months": 6,
    "active_enrollment": { "id": 1, "group": {}, "plan": {}, "status": "active", "end_date": "2026-08-15T00:00:00" },
    "recent_payments": [ { "id": 1, "amount": 50.00, "receipt_number": "REC-20260701-001", "created_at": "2026-07-01T00:00:00" } ],
    "attendance_summary": { "total_days": 120, "present_days": 115, "absent_days": 5, "consecutive_absences": 0 }
  }
}
```

---

### POST /enrollments/{id}/freeze

Freeze an enrollment (FR-007, R16).

**Request**:
```json
{
  "start_date": "2026-08-01T00:00:00",
  "end_date": "2026-08-15T00:00:00",
  "reason": "Vacaciones familiares",
  "is_retroactive": false
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "enrollment": { "id": 1, "student": "Carlos Perez", "group": "Natación Kids A" },
    "start_date": "2026-08-01T00:00:00",
    "end_date": "2026-08-15T00:00:00",
    "reason": "Vacaciones familiares",
    "is_retroactive": false,
    "registered_by": { "id": 1, "name": "Ana Garcia" },
    "new_end_date": "2026-08-30T00:00:00"
  },
  "message": "Inscripción congelada hasta 2026-08-15"
}
```

**Validations**:
- Enrollment must have status "active"
- `start_date` must be ≤ `end_date`
- If `is_retroactive = true`, `reason` is mandatory (min 10 characters)
- If `is_retroactive = false`, `start_date` must be ≥ today
- `end_date` can be null for open-ended freeze (admin only)

---

### POST /enrollments/{id}/unfreeze

Unfreeze a frozen enrollment (FR-007).

**Response 200**:
```json
{
  "success": true,
  "data": {
    "enrollment": { "id": 1, "status": "active", "end_date": "2026-08-30T00:00:00" },
    "freeze": { "id": 1, "start_date": "2026-08-01T00:00:00", "end_date": "2026-08-15T00:00:00" },
    "days_frozen": 15,
    "new_end_date": "2026-08-30T00:00:00"
  },
  "message": "Inscripción reactivada. Nueva fecha de vencimiento: 2026-08-30"
}
```

**Validations**:
- Enrollment must have status "active" (frozen)

---

### POST /enrollments/{id}/transfer

Transfer student to a different group (FR-006).

**Request**:
```json
{
  "to_group_id": 2,
  "reason": "Cambio de horario solicitado por tutor"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "from_group": { "id": 1, "name": "Natación Kids A" },
    "to_group": { "id": 2, "name": "Natación Kids B" },
    "enrollment": { "id": 1, "group_id": 2, "status": "active" }
  },
  "message": "Alumno transferido a Natación Kids B"
}
```

**Validations**:
- Current enrollment must be "active"
- Target group must have available capacity
- Target group schedule must not overlap with student's other active enrollments (FR-010)

---

## Attendance

### POST /attendance/scan

Process barcode scan for attendance (students and employees).

**Request**:
```json
{
  "barcode": "12345678"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "type": "student",
    "person": { "id": 1, "first_name": "Carlos", "last_name": "Perez" },
    "action": "entry",
    "is_within_window": true,
    "minutes_late": 0,
    "message": "Entrada registrada exitosamente",
    "sound": "success"
  }
}
```

**Response 422** (out of schedule window):
```json
{
  "success": false,
  "data": {
    "type": "student",
    "person": { "id": 1, "first_name": "Carlos" },
    "action": "rejected",
    "is_within_window": false,
    "message": "Fuera del horario de clase. Horario: 08:00-09:00",
    "sound": "error"
  }
}
```

**Response 200** (employee):
```json
{
  "success": true,
  "data": {
    "type": "employee",
    "person": { "id": 10, "first_name": "Pedro", "last_name": "Lopez" },
    "action": "entry",
    "status": "inside",
    "schedule": { "next_block": "09:00-10:00", "gap_minutes": 30 },
    "message": "Entrada registrada. Jornada activa.",
    "sound": "success"
  }
}
```

**Notes**:
- Employee lookup prioritized over student (FR-023)
- Student validated against assigned schedule ± tolerance (FR-003)
- Employee pause/resume logic when gap ≤ 30 min (FR-024)
- Returns sound type for BarcodeListener (success/error/info)

---

### POST /attendance/bulk-close

Mass close attendance for all students currently inside.

**Request**:
```json
{
  "notes": "Cierre masivo de turno"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "closed_count": 15,
    "students": [
      { "id": 1, "name": "Carlos Perez", "entry_time": "2026-07-25T08:05:00", "exit_time": "2026-07-25T09:00:00" }
    ],
    "message": "15 alumnos registrados salida exitosamente"
  }
}
```

---

### GET /attendance/report

Generate attendance report with filters.

**Query params**: `date_from`, `date_to`, `group_id`, `student_id`, `format` (json/pdf/excel)

**Response 200** (json):
```json
{
  "success": true,
  "data": {
    "summary": { "total_students": 72, "average_attendance": 85.5, "chronic_absentees": 3 },
    "details": [ ... ],
    "export_url": "/api/v1/academy/attendance/report?format=pdf&date_from=2026-07-01&date_to=2026-07-25"
  }
}
```

---

## Payments

### POST /payments

Register student payment during open cash session.

**Request**:
```json
{
  "student_id": 1,
  "enrollment_id": 1,
  "cash_session_id": 5,
  "amount": 50.00,
  "payment_method": "cash",
  "promotion_id": null,
  "notes": null
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "payment": {
      "id": 101,
      "receipt_number": "REC-20260725-001",
      "student": { "name": "Carlos Perez" },
      "amount": 50.00,
      "original_amount": 50.00,
      "discount_amount": 0,
      "payment_method": "cash",
      "created_at": "2026-07-25T10:30:00"
    },
    "receipt_url": "/api/v1/academy/payments/101/receipt",
    "student_balance": { "credit": 0, "pending_months": 0 }
  },
  "message": "Pago registrado. Recibo: REC-20260725-001"
}
```

**Validations**:
- Cash session must be open and belong to current user (FR-017, FR-018)
- Student must have active enrollment
- Amount must be > 0
- If promotion applied, validate validity dates, usage limits, and conditions

---

### GET /payments/{id}/receipt

Generate PDF receipt for payment.

**Response**: PDF binary (Content-Type: application/pdf)

---

### GET /payments

List payments with filters.

**Query params**: `page`, `per_page` (default 15), `student_id`, `date_from`, `date_to`, `payment_method`, `cash_session_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 101,
        "receipt_number": "REC-20260725-001",
        "student": { "id": 1, "name": "Carlos Perez" },
        "enrollment": { "id": 1, "group": { "name": "Natación Kids A" }, "plan": { "name": "Mensual Regular" } },
        "amount": 50.00,
        "original_amount": 50.00,
        "discount_amount": 0,
        "payment_method": "cash",
        "promotion": null,
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-07-25T10:30:00"
      }
    ],
    "summary": {
      "total_paid": 3500.00,
      "total_discounts": 125.00,
      "total_count": 72
    },
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 72
  }
}
```

---

## Schedules

### GET /schedules

List teacher schedules with filters.

**Query params**: `page`, `per_page` (default 15), `employee_id`, `day_of_week`, `group_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "employee": { "id": 10, "person": { "first_name": "Pedro", "last_name": "Lopez" } },
        "day_of_week": 1,
        "day_name": "Lunes",
        "start_time": "08:00",
        "end_time": "09:00",
        "group": { "id": 1, "name": "Natación Kids A" }
      }
    ],
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 28
  }
}
```

---

### POST /schedules

Create or update schedule blocks for an employee.

**Request**:
```json
{
  "employee_id": 10,
  "blocks": [
    { "day_of_week": 1, "start_time": "08:00", "end_time": "09:00", "group_id": 1 },
    { "day_of_week": 1, "start_time": "09:15", "end_time": "10:15", "group_id": 2 },
    { "day_of_week": 3, "start_time": "08:00", "end_time": "10:00", "group_id": 1 }
  ]
}
```

**Validations**:
- No overlapping blocks for same employee on same day
- Gap between blocks < 30 min flagged as continuous shift

---

## Payments (Extended)

### GET /students/{id}/payments

Get payment history for a specific student.

**Query params**: `page`, `per_page`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 101,
        "receipt_number": "REC-20260701-001",
        "amount": 50.00,
        "original_amount": 50.00,
        "discount_amount": 0,
        "payment_method": "cash",
        "promotion": null,
        "enrollment": { "id": 1, "group": { "name": "Natación Kids A" }, "plan": { "name": "Mensual Regular" } },
        "created_at": "2026-07-01T10:30:00"
      }
    ],
    "summary": {
      "total_paid": 300.00,
      "total_discounts": 25.00,
      "total_credit_applied": 10.00
    },
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 12
  }
}
```

---

### POST /payments/{id}/apply-promotion

Apply a promotion to an existing payment (admin only).

**Request**:
```json
{
  "promotion_id": 3
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "payment": {
      "id": 101,
      "original_amount": 50.00,
      "discount_amount": 5.00,
      "amount": 45.00,
      "promotion": { "id": 3, "name": "Descuento Antigüedad", "type": "percentage", "value": 10 }
    }
  },
  "message": "Promoción aplicada. Descuento: 5.00 Bs"
}
```

**Validations**:
- Payment must not already have a promotion applied
- Promotion must be active and within validity dates
- Promotion conditions must be met (seniority, etc.)
- Only Admin or user with `can_approve_discounts` can apply promotions retroactively

---

### GET /payments/overdue

Get list of overdue payments (students with pending balances).

**Query params**: `page`, `per_page` (default 15), `days_overdue` (default 30), `group_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "student_id": 5,
        "student_name": "Laura Martinez",
        "tutor_name": "Rosa Martinez",
        "tutor_phone": "+584123334444",
        "group": { "id": 2, "name": "Natación Kids B" },
        "plan": { "name": "Mensual Regular", "price": 50.00 },
        "last_payment_date": "2026-06-01T00:00:00",
        "months_overdue": 2,
        "amount_due": 100.00
      }
    ],
    "current_page": 1,
    "last_page": 3,
    "per_page": 15,
    "total": 42
  }
}
```

---

## Credit Adjustments (FR-009, R17)

### GET /credit-adjustments

List credit adjustments with filters.

**Query params**: `page`, `per_page` (default 15), `student_id`, `date_from`, `date_to`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "student": { "id": 5, "name": "Laura Martinez" },
        "amount": 10.00,
        "reason": "Exceso de pago en inscripción anterior",
        "applied_to_payment": { "id": 45, "receipt_number": "REC-20260701-012" },
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-07-25T10:00:00"
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 3
  }
}
```

---

### POST /credit-adjustments

Register a credit adjustment (admin only, mandatory justification — FR-009).

**Request**:
```json
{
  "student_id": 5,
  "amount": 10.00,
  "reason": "Exceso de pago en inscripción anterior",
  "applied_to_payment_id": 45
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "student": { "id": 5, "name": "Laura Martinez" },
    "amount": 10.00,
    "reason": "Exceso de pago en inscripción anterior",
    "applied_to_payment": { "id": 45, "receipt_number": "REC-20260701-012" },
    "registered_by": { "id": 1, "name": "Ana Garcia" },
    "created_at": "2026-07-25T10:00:00"
  },
  "message": "Ajuste de crédito registrado. Monto: 10.00 Bs"
}
```

**Validations**:
- Only Admin can register credit adjustments
- `reason` is mandatory
- `amount` must be > 0
- `student_id` must exist and be active
- `applied_to_payment_id` is optional (if not provided, credit is applied to next payment)

---

### GET /students/{id}/credit-balance

Get current credit balance for a student.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "student_id": 5,
    "credit_balance": 10.00,
    "adjustments_count": 3
  }
}
```

---

## Plans

### GET /plans

List academic plans with filters.

**Query params**: `page`, `per_page` (default 15), `type` (regular/special), `is_active`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Mensual Regular",
        "type": "regular",
        "subtype": "monthly",
        "price": 50.00,
        "duration_days": 30,
        "description": "Acceso a clases grupales regulares",
        "is_active": true,
        "enrollments_count": 45
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 8
  }
}
```

---

### POST /plans

Create new academic plan (admin only).

**Request**:
```json
{
  "name": "Intensivo Verano",
  "type": "special",
  "subtype": "intensive",
  "price": 120.00,
  "duration_days": 60,
  "description": "Programa intensivo de verano, 3 sesiones por semana"
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 8, "name": "Intensivo Verano", "price": 120.00 },
  "message": "Plan creado exitosamente"
}
```

**Validations**:
- Only Admin can create/edit plans
- `type` must be "regular" or "special"
- `price` must be > 0
- `duration_days` must be > 0

---

### PUT /plans/{id}

Update academic plan (admin only).

**Request**:
```json
{
  "name": "Intensivo Verano 2026",
  "type": "special",
  "subtype": "intensive",
  "price": 130.00,
  "duration_days": 60,
  "description": "Programa intensivo de verano actualizado"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": { "id": 8, "name": "Intensivo Verano 2026", "price": 130.00 },
  "message": "Plan actualizado exitosamente"
}
```

**Validations**:
- Only Admin can create/edit plans
- `type` must be "regular" or "special"
- `price` must be > 0
- `duration_days` must be > 0

---

### DELETE /plans/{id}

Deactivate plan (soft delete — set is_active = false).

**Response 200**:
```json
{
  "success": true,
  "message": "Plan desactivado"
}
```

**Validations**:
- Cannot deactivate if there are active enrollments using this plan

---

## Promotions

### GET /promotions

List promotions with filters.

**Query params**: `page`, `per_page` (default 15), `is_active`, `type` (percentage/fixed), `applies_to` (enrollment/plan/product)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 3,
        "name": "Descuento Antigüedad 6 meses",
        "code": "ANTI6",
        "type": "percentage",
        "value": 10,
        "applies_to": "enrollment",
        "valid_from": "2026-07-01T00:00:00",
        "valid_until": "2026-12-31T00:00:00",
        "max_uses": 50,
        "current_uses": 12,
        "min_seniority_months": 6,
        "max_seniority_months": null,
        "is_active": true
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 8
  }
}
```

---

### POST /promotions

Create new promotion (admin only).

**Request**:
```json
{
  "name": "Descuento Antigüedad 6 meses",
  "code": "ANTI6",
  "type": "percentage",
  "value": 10,
  "applies_to": "enrollment",
  "valid_from": "2026-07-01T00:00:00",
  "valid_until": "2026-12-31T00:00:00",
  "max_uses": 50,
  "min_seniority_months": 6,
  "max_seniority_months": null,
  "conditions": null
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 3, "name": "Descuento Antigüedad 6 meses", "code": "ANTI6" },
  "message": "Promoción creada exitosamente"
}
```

**Validations**:
- Only Admin can create/edit promotions
- `type` must be "percentage" or "fixed" (no BOGO/mixed — FR-016b)
- `value` must be > 0
- If `type` = "percentage", `value` must be ≤ 100
- `valid_from` must be ≤ `valid_until`
- If `max_uses` set, must be > 0

---

### PUT /promotions/{id}

Update promotion (admin only).

**Request**:
```json
{
  "name": "Descuento Antigüedad 6 meses",
  "code": "ANTI6",
  "type": "percentage",
  "value": 15,
  "applies_to": "enrollment",
  "valid_from": "2026-07-01T00:00:00",
  "valid_until": "2026-12-31T00:00:00",
  "max_uses": 100,
  "min_seniority_months": 6,
  "max_seniority_months": null,
  "conditions": null
}
```

**Response 200**:
```json
{
  "success": true,
  "data": { "id": 3, "name": "Descuento Antigüedad 6 meses", "value": 15 },
  "message": "Promoción actualizada exitosamente"
}
```

**Validations**:
- Only Admin can create/edit promotions
- `type` must be "percentage" or "fixed" (no BOGO/mixed — FR-016b)
- `value` must be > 0
- If `type` = "percentage", `value` must be ≤ 100
- `valid_from` must be ≤ `valid_until`
- If `max_uses` set, must be > 0

---

### DELETE /promotions/{id}

Deactivate promotion (set is_active = false).

**Response 200**:
```json
{
  "success": true,
  "message": "Promoción desactivada"
}
```

---

## Teacher Schedules (Detailed)

### GET /employees/{id}/schedules

List schedule blocks for a specific employee.

**Query params**: `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "day_of_week": 1,
        "day_name": "Lunes",
        "start_time": "08:00",
        "end_time": "09:00",
        "group": { "id": 1, "name": "Natación Kids A" }
      },
      {
        "id": 2,
        "day_of_week": 1,
        "day_name": "Lunes",
        "start_time": "09:15",
        "end_time": "10:15",
        "group": { "id": 2, "name": "Natación Kids B" }
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 8
  }
}
```

---

### POST /employees/{id}/schedules

Create a new schedule block for an employee.

**Request**:
```json
{
  "day_of_week": 1,
  "start_time": "14:00",
  "end_time": "15:00",
  "group_id": 3
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 5, "day_of_week": 1, "start_time": "14:00", "end_time": "15:00", "group": { "id": 3, "name": "Natación Kids C" } },
  "message": "Bloque horario creado"
}
```

**Validations**:
- No overlapping blocks for same employee on same day
- `group_id` must exist and be active (nullable for general staff)

---

### PUT /employees/{id}/schedules/{schedule_id}

Update a specific schedule block.

---

### DELETE /employees/{id}/schedules/{schedule_id}

Delete a specific schedule block.

**Response 200**:
```json
{
  "success": true,
  "message": "Bloque horario eliminado"
}
```

**Validations**:
- Cannot delete if attendance records reference this schedule for today

---

## Academy Expenses

### POST /expenses

Register an operational expense for the academy.

**Request**:
```json
{
  "cash_session_id": 1,
  "category": "mantenimiento",
  "amount": 35.00,
  "description": "Reparación de desagüe pileta",
  "notes": null
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 20,
    "cash_session_id": 1,
    "category": "mantenimiento",
    "amount": 35.00,
    "description": "Reparación de desagüe pileta",
    "registered_by": { "id": 1, "name": "Ana Garcia" },
    "created_at": "2026-07-25T14:00:00"
  },
  "message": "Gasto registrado"
}
```

**Validations**:
- Cash session must be open
- Amount must be > 0 (stored as negative in cash_movements)

---

### GET /expenses

List academy expenses with filters.

**Query params**: `page`, `per_page` (default 15), `category`, `date_from`, `date_to`, `cash_session_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 20,
        "category": "mantenimiento",
        "amount": 35.00,
        "description": "Reparación de desagüe pileta",
        "cash_session": { "id": 1, "shift": "morning" },
        "registered_by": { "name": "Ana Garcia" },
        "created_at": "2026-07-25T14:00:00"
      }
    ],
    "summary": { "total_expenses": 250.00, "by_category": { "mantenimiento": 35.00, "suministros": 120.00, "servicios": 95.00 } },
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 15
  }
}
```
