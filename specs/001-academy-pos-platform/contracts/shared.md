# API Contract: Shared Module (Cash, Dashboard, Settings, Backup)

**Base URL**: `api/v1/shared`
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
  "message": "Ya existe una sesión de caja abierta para este turno"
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

## Cash Sessions

### POST /cash/open

Open a new cash session.

**Request**:
```json
{
  "shift": "morning",
  "opening_amount": 100.00
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "shift": "morning",
    "opening_amount": 100.00,
    "status": "open",
    "opened_at": "2026-07-25T08:00:00",
    "operator": { "id": 1, "name": "Ana Garcia" }
  },
  "message": "Caja abierta. Turno: mañana"
}
```

**Validations**:
- User cannot have another open session (FR-017)
- Opening amount must be ≥ 0

---

### POST /cash/close

Close current cash session with reconciliation.

**Request**:
```json
{
  "cash_session_id": 1,
  "closing_amount": 250.00,
  "notes": null
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "session": { "id": 1, "status": "closed", "closed_at": "2026-07-25T14:00:00" },
    "reconciliation": {
      "opening_amount": 100.00,
      "expected_amount": 265.50,
      "closing_amount": 250.00,
      "discrepancy_amount": -15.50,
      "discrepancy_pending_review": true,
      "breakdown": {
        "academy_payments": 150.00,
        "store_sales": 115.50,
        "withdrawals": 0.00,
        "expenses": 0.00
      }
    }
  },
  "message": "Caja cerrada. Discrepancia: -15.50 Bs pendiente de revisión"
}
```

**Validations**:
- Only the operator who opened can close (FR-018), unless user has `can_force_close_cash`
- Closing amount is physical cash counted (not system total)
- Discrepancy auto-calculated and flagged for review if non-zero

---

### POST /cash/force-close

Force-close another user's cash session (admin only).

**Request**:
```json
{
  "cash_session_id": 1,
  "closing_amount": 250.00,
  "force_close_notes": "Operador ausente, caja necesita cerrar para cambio de turno"
}
```

**Validations**:
- User must have `can_force_close_cash` permission (FR-030)
- `force_close_notes` is mandatory (FR-021)

---

### GET /cash/sessions

List cash sessions with filters.

**Query params**: `page`, `per_page` (default 15), `status`, `shift`, `date_from`, `date_to`, `user_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "operator": { "id": 1, "name": "Ana Garcia" },
        "shift": "morning",
        "opening_amount": 100.00,
        "closing_amount": 250.00,
        "status": "closed",
        "discrepancy_amount": -15.50,
        "opened_at": "2026-07-25T08:00:00",
        "closed_at": "2026-07-25T14:00:00"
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

### GET /cash/sessions/{id}

Get cash session detail with all movements, payments, and sales.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "operator": { "id": 1, "name": "Ana Garcia" },
    "shift": "morning",
    "opening_amount": 100.00,
    "closing_amount": 250.00,
    "status": "closed",
    "discrepancy_amount": -15.50,
    "discrepancy_pending_review": true,
    "academy_payments": [
      { "id": 1, "student": "Carlos Perez", "amount": 50.00, "receipt_number": "REC-001" }
    ],
    "store_sales": [
      { "id": 1, "ticket_number": "TKT-001", "total": 34.20 }
    ],
    "cash_movements": [],
    "reconciliation": {
      "academy_total": 150.00,
      "store_total": 115.50,
      "expected": 265.50,
      "physical": 250.00,
      "discrepancy": -15.50
    }
  }
}
```

---

## Dashboard

### GET /dashboard

Get consolidated dashboard data (read-only).

**Response 200**:
```json
{
  "success": true,
  "data": {
    "academy": {
      "active_students": 72,
      "attendance_rate_today": 85.5,
      "students_inside_now": 15,
      "chronic_absentees": 3
    },
    "store": {
      "products_low_stock": 5,
      "today_sales_count": 12,
      "today_sales_total": 180.50
    },
    "cash": {
      "open_sessions": 1,
      "today_total": 330.00,
      "discrepancies_pending": 2,
      "force_closes_pending": 1
    },
    "birthdays_this_week": [
      { "id": 1, "name": "Carlos Perez", "age": 11, "birth_date": "2015-07-28T00:00:00", "group": "Natación Kids A", "tutor_phone": "+584121234567" }
    ],
    "expiring_enrollments": [
      { "id": 1, "student": "Carlos Perez", "end_date": "2026-08-01T00:00:00", "days_remaining": 7, "group": "Natación Kids A", "tutor_phone": "+584121234567" }
    ],
    "employees_inside": [
      { "id": 10, "name": "Pedro Lopez", "entry_time": "2026-07-25T08:00:00", "status": "inside" }
    ]
  }
}
```

---

### POST /dashboard/whatsapp

Open WhatsApp with pre-filled message.

**Request**:
```json
{
  "type": "birthday",
  "person_id": 1,
  "template_id": 1
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "whatsapp_url": "https://wa.me/584121234567?text=Hola%20Maria%2C%20...",
    "message": "Feliz cumpleaños Carlos! Tendrá 11 años el 28 de julio..."
  }
}
```

---

### GET /dashboard/birthdays

Get students with birthdays in the next 7 days (FR-033).

**Query params**: `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Carlos Perez",
        "age": 11,
        "birth_date": "2015-07-28T00:00:00",
        "group": "Natación Kids A",
        "tutor_name": "Maria Perez",
        "tutor_phone": "+584121234567",
        "days_until_birthday": 2
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 3
  }
}
```

**Notes**: Only active students included. Data is cached for 5 minutes (FR-032a).

---

### GET /dashboard/expirations

Get enrollments expiring within configurable days (default 30 — FR-034).

**Query params**: `days` (default 30), `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "student_id": 1,
        "student_name": "Carlos Perez",
        "end_date": "2026-08-01T00:00:00",
        "days_remaining": 7,
        "group": "Natación Kids A",
        "plan": "Mensual Regular",
        "tutor_name": "Maria Perez",
        "tutor_phone": "+584121234567"
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 5
  }
}
```

**Notes**: Only active enrollments included. Data is cached for 5 minutes (FR-032a).

---

## Settings

### GET /settings

Get all settings grouped by category.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "academy": {
      "tolerance_minutes": 15,
      "retention_absence_threshold": 3,
      "attendance_required_default": true
    },
    "store": {
      "negative_stock_allowed": false,
      "low_stock_alert_enabled": true
    },
    "cash": {
      "global_discount_threshold": 20,
      "shifts": ["morning", "afternoon", "night"]
    },
    "general": {
      "business_name": "Academia de Natación Excellence",
      "business_phone": "+584121234567",
      "whatsapp_default_message": "Hola {name}..."
    }
  }
}
```

---

### PUT /settings

Update settings (admin only).

**Request**:
```json
{
  "group": "cash",
  "settings": {
    "global_discount_threshold": 25
  }
}
```

**Validations**:
- Only Admin role can modify settings
- Values validated per setting type

---

## Employees

### GET /employees

List employees with filters.

**Query params**: `page`, `per_page` (default 15), `search`, `is_active`, `salary_type`, `attendance_required`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 10,
    "person": { "id": 10, "first_name": "Pedro", "last_name": "Lopez", "ci": "87654321", "emergency_contact": "+584121112233", "photo_url": null },
        "attendance_required": true,
        "salary_type": "hourly",
        "attendance_policy": "hourly_professor",
        "hire_date": "2026-07-25T00:00:00",
        "is_active": true,
        "user": { "id": 3, "email": "pedro@academia.local", "role": "professor_with_access", "can_login": true, "last_login_at": "2026-07-25T08:30:00" }
      }
    ],
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 25
  }
}
```

---

### POST /employees

Create new employee.

**Request**:
```json
{
  "person": {
    "first_name": "Pedro",
    "last_name": "Lopez",
    "ci": "87654321",
    "phone": "+584127654321",
    "whatsapp_phone": "+584127654321",
    "birth_date": "1990-03-15T00:00:00",
    "gender": "M",
    "emergency_contact": "+584121112233",
    "photo_url": null
  },
  "employment": {
    "attendance_required": true,
    "salary_type": "hourly",
    "payment_basis": "per_hour",
    "hourly_rate": 5.00,
    "attendance_policy": "hourly_professor",
    "hire_date": "2026-07-25T00:00:00"
  },
  "user_account": {
    "create_login": true,
    "email": "pedro@academia.local",
    "password": "temp1234",
    "role": "professor_with_access",
    "can_login": true
  }
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 10,
        "person": { "id": 10, "first_name": "Pedro", "last_name": "Lopez", "ci": "87654321", "emergency_contact": "+584121112233", "photo_url": null },
    "employment": {
      "attendance_required": true,
      "salary_type": "hourly",
      "hourly_rate": 5.00,
      "attendance_policy": "hourly_professor",
      "hire_date": "2026-07-25T00:00:00"
    },
        "user": { "id": 3, "email": "pedro@academia.local", "role": "professor_with_access", "can_login": true, "last_login_at": "2026-07-25T08:30:00" }
  },
  "message": "Empleado registrado exitosamente"
}
```

**Validations**:
- Receptionist cannot create employees with `salary_type` other than hourly/daily (FR-029)
- Receptionist cannot assign Admin role (FR-028)
- Person CI must be unique in `people` table

---

### GET /employees/{id}

Get employee detail with full configuration.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 10,
    "person": {
      "id": 10,
      "first_name": "Pedro",
      "last_name": "Lopez",
      "ci": "87654321",
      "phone": "+584127654321",
      "whatsapp_phone": "+584127654321",
      "birth_date": "1990-03-15T00:00:00",
      "gender": "M",
      "emergency_contact": "+584121112233",
      "photo_url": null
    },
    "employment": {
      "attendance_required": true,
      "salary_type": "hourly",
      "payment_basis": "per_hour",
      "hourly_rate": 5.00,
      "fixed_salary": 0.00,
      "attendance_policy": "hourly_professor",
      "hire_date": "2026-01-15T00:00:00",
      "is_active": true
    },
    "user": {
      "id": 3,
      "email": "pedro@academia.local",
      "role": "professor_with_access",
      "can_force_close_cash": false,
      "can_approve_discounts": false,
      "can_login": true,
      "last_login_at": "2026-07-25T08:30:00",
      "is_active": true
    },
    "today_attendance": {
      "status": "inside",
      "entry_time": "2026-07-25T08:00:00",
      "raw_hours_so_far": 2.50
    },
    "schedules_count": 8
  }
}
```

---

### PUT /employees/{id}

Update employee details (salary config, attendance settings).

**Request**:
```json
{
  "employment": {
    "attendance_required": true,
    "salary_type": "hourly",
    "payment_basis": "per_hour",
    "hourly_rate": 6.00,
    "attendance_policy": "hourly_professor"
  }
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 10,
    "employment": {
      "attendance_required": true,
      "salary_type": "hourly",
      "hourly_rate": 6.00,
      "attendance_policy": "hourly_professor"
    }
  },
  "message": "Empleado actualizado exitosamente"
}
```

**Validations**:
- Only Admin or Receptionist can update employee details
- Receptionist cannot change `salary_type` to values other than hourly/daily (FR-029)

---

### PUT /employees/{id}/permissions

Update employee permissions (admin only — R11, FR-030).

**Request**:
```json
{
  "can_force_close_cash": true,
  "can_approve_discounts": false
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "employee_id": 10,
    "user_id": 3,
    "can_force_close_cash": true,
    "can_approve_discounts": false
  },
  "message": "Permisos actualizados"
}
```

**Validations**:
- Only Admin can modify permissions
- Employee must have a linked user account (`user_id` not null)
- Only `can_force_close_cash` and `can_approve_discounts` can be set

---

## Payroll

### GET /payroll

List payroll records.

**Query params**: `page`, `per_page` (default 15), `employee_id`, `date_from`, `date_to`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "employee": { "id": 10, "name": "Pedro Lopez" },
        "period": { "start": "2026-07-01T00:00:00", "end": "2026-07-31T00:00:00" },
        "raw_hours": 160.00,
        "payable_hours": 155.50,
        "suggested_amount": 777.50,
        "paid_amount": 750.00,
        "payment_method": "transfer",
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-08-01T10:00:00"
      }
    ],
    "summary": {
      "total_paid": 15000.00,
      "total_count": 12
    },
    "current_page": 1,
    "last_page": 3,
    "per_page": 15,
    "total": 42
  }
}
```

---

### GET /payroll/employee/{id}/period

Calculate suggested payroll amount for an employee in a date range.

**Query params**: `period_start`, `period_end`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "employee": { "id": 10, "name": "Pedro Lopez" },
    "period": { "start": "2026-07-01T00:00:00", "end": "2026-07-31T00:00:00" },
    "raw_hours": 160.00,
    "payable_hours": 155.50,
    "hourly_rate": 5.00,
    "suggested_amount": 777.50,
    "attendance_summary": {
      "days_worked": 22,
      "days_with_penalties": 2,
      "total_late_minutes": 45,
      "policy_applied": "hourly_professor"
    },
    "snapshot": {
      "salary_type": "hourly",
      "hourly_rate": 5.00,
      "attendance_policy": "hourly_professor"
    }
  }
}
```

**Notes**: Pre-calculates suggested amount before registration. Uses current employee config (snapshot at registration time, read-only here).

---

### POST /payroll

Register manual payroll payment.

**Request**:
```json
{
  "employee_id": 10,
  "period_start": "2026-07-01T00:00:00",
  "period_end": "2026-07-31T00:00:00",
  "paid_amount": 250.00,
  "payment_method": "transfer",
  "justification": null,
  "notes": "Pago mensual julio"
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "employee": { "id": 10, "name": "Pedro Lopez" },
    "period": { "start": "2026-07-01T00:00:00", "end": "2026-07-31T00:00:00" },
    "raw_hours": 160.00,
    "payable_hours": 155.50,
    "hourly_rate_snapshot": 5.00,
    "suggested_amount": 777.50,
    "paid_amount": 250.00,
    "snapshot": {
      "salary_type": "hourly",
      "hourly_rate": 5.00,
      "attendance_policy": "hourly_professor"
    }
  },
  "message": "Pago registrado. Monto sugerido: 777.50 Bs, Pagado: 250.00 Bs"
}
```

**Validations**:
- Employee must exist and be active
- Period must not overlap with existing payroll record
- Snapshot preserves employee config at payment time

---

### GET /payroll/history

List payroll records with full details and filters (admin view — T132).

**Query params**: `page`, `per_page` (default 15), `employee_id`, `date_from`, `date_to`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "employee": { "id": 10, "name": "Pedro Lopez" },
        "period": { "start": "2026-07-01T00:00:00", "end": "2026-07-31T00:00:00" },
        "raw_hours": 160.00,
        "payable_hours": 155.50,
        "hourly_rate_snapshot": 5.00,
        "suggested_amount": 777.50,
        "paid_amount": 750.00,
        "payment_method": "transfer",
        "justification": null,
        "snapshot": {
          "salary_type": "hourly",
          "hourly_rate": 5.00,
          "attendance_policy": "hourly_professor"
        },
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-08-01T10:00:00"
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

## Backup

### POST /backup/export

Generate backup ZIP with SQL dump.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "file_name": "academia-backup-20260725-140000.zip",
    "file_size": 5242880,
    "download_url": "/api/v1/shared/backup/download/academia-backup-20260725-140000.zip"
  },
  "message": "Backup generado exitosamente"
}
```

**Notes**: FR-037: ZIP with SQL dump via `mysqldump` native via Laravel Process. FR-038: Logged in `backup_log`.

---

### POST /backup/import

Restore database from backup ZIP.

**Request**: Multipart form with `backup_file`

**Response 200**:
```json
{
  "success": true,
  "message": "Base de datos restaurada exitosamente. Reinicie el servidor."
}
```

**Validations**:
- Only Admin can import backups
- Confirmation required (destructive operation)

---

### GET /backup/logs

List backup operation history.

**Query params**: `page`, `per_page` (default 15), `action` (export/import)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "action": "export",
        "file_name": "academia-backup-20260725-140000.zip",
        "file_size": 5242880,
        "status": "success",
        "error_message": null,
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-07-25T14:00:00"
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

## Staff Attendance

### POST /staff-attendance/check-in

Register employee entry (barcode or manual).

**Request**:
```json
{
  "employee_id": 10,
  "method": "barcode",
  "notes": null
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 101,
    "employee": { "id": 10, "name": "Pedro Lopez" },
    "date": "2026-07-25T00:00:00",
    "entry_time": "2026-07-25T08:00:00",
    "status": "inside",
    "schedule_match": {
      "matched_block": { "start_time": "08:00", "end_time": "09:00", "group": "Natación Kids A" },
      "late_minutes": 0
    }
  },
  "message": "Entrada registrada exitosamente"
}
```

**Validations**:
- Employee must be active with `attendance_required` = true
- One attendance record per employee per day (unique index)
- If employee has no teacher_schedules configured, allow scanning and track raw_hours only (FR-024)

---

### POST /staff-attendance/check-out

Register employee exit with pause/resume logic.

**Request**:
```json
{
  "employee_id": 10,
  "notes": null
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 101,
    "status": "completed",
    "entry_time": "2026-07-25T08:00:00",
    "exit_time": "2026-07-25T17:00:00",
    "raw_hours": 8.50,
    "payable_hours": 8.00,
    "pause_minutes": 30,
    "late_minutes": 0,
    "policy_applied": "hourly_professor"
  },
  "message": "Jornada completada. Horas pagables: 8.00"
}
```

**Validations**:
- Employee must have status "inside" or "paused"
- If gap to next block ≤ 30 min, system switches to "paused" instead of closing (FR-024)
- Payable hours calculated per policy: hourly_professor deducts late_minutes/60, fixed_staff no deduction (FR-025)

---

### POST /staff-attendance/pause

Pause an active employee shift (gap between blocks ≤ 30 min).

**Request**:
```json
{
  "employee_id": 10
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 101,
    "status": "paused",
    "pause_started_at": "2026-07-25T09:00:00",
    "next_block_start": "2026-07-25T09:30:00",
    "gap_minutes": 30
  },
  "message": "Jornada pausada. Reingreso: 09:30"
}
```

**Validations**:
- Employee must have status "inside"
- Gap to next schedule block must be ≤ 30 minutes (FR-024)

---

### POST /staff-attendance/resume

Resume a paused employee shift.

**Request**:
```json
{
  "employee_id": 10
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 101,
    "status": "inside",
    "pause_minutes": 30,
    "resume_time": "2026-07-25T09:30:00"
  },
  "message": "Jornada reanudada"
}
```

**Validations**:
- Employee must have status "paused"
- Pause minutes accumulated and added to total (FR-024)

---

### GET /staff-attendance

List employee attendance records with filters.

**Query params**: `page`, `per_page`, `employee_id`, `date_from`, `date_to`, `status` (inside/completed/auto_closed/paused)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 101,
        "employee": { "id": 10, "name": "Pedro Lopez" },
        "date": "2026-07-25T00:00:00",
        "entry_time": "2026-07-25T08:00:00",
        "exit_time": "2026-07-25T17:00:00",
        "status": "completed",
        "raw_hours": 8.50,
        "payable_hours": 8.00,
        "pause_minutes": 30,
        "late_minutes": 0,
        "policy_applied": "hourly_professor",
        "method": "barcode"
      }
    ],
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 150
  }
}
```

---

### GET /staff-attendance/status/{employee_id}

Get current attendance status for an employee.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "employee_id": 10,
    "name": "Pedro Lopez",
    "today_status": "inside",
    "entry_time": "2026-07-25T08:00:00",
    "pause_started_at": null,
    "pause_minutes": 0,
    "raw_hours_so_far": 2.50,
    "current_schedule_block": { "start_time": "08:00", "end_time": "09:00", "group": "Natación Kids A" },
    "next_block": { "start_time": "09:15", "end_time": "10:15", "group": "Natación Kids B" },
    "can_checkout": true
  }
}
```

---

### POST /attendance/mass-checkout

Force checkout for all employees currently inside (admin only).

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
    "closed_count": 5,
    "employees": [
      { "id": 10, "name": "Pedro Lopez", "entry_time": "2026-07-25T08:00:00", "exit_time": "2026-07-25T17:00:00", "raw_hours": 9.00 }
    ],
    "message": "5 empleados registrados salida exitosamente"
  }
}
```

---

## Barcode Access

### POST /access/validate

Process barcode scan with employee > student priority (FR-023).

**Request**:
```json
{
  "barcode": "12345678"
}
```

**Response 200** (employee found):
```json
{
  "success": true,
  "data": {
    "type": "employee",
    "person": { "id": 10, "first_name": "Pedro", "last_name": "Lopez" },
    "action": "check_in",
    "status": "inside",
    "message": "Entrada registrada. Jornada activa.",
    "sound": "success"
  }
}
```

**Response 200** (student found):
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

**Response 404** (not found):
```json
{
  "success": false,
  "message": "Código no registrado en el sistema",
  "sound": "error"
}
```

**Notes**:
- Employee lookup prioritized over student (FR-023)
- Returns `sound` type for BarcodeListener frontend feedback
- If employee has no teacher_schedules, allow scan without schedule validation (FR-024)

---

## Cash Movements

### POST /cash-sessions/{id}/movements

Register a withdrawal, expense, or adjustment during an open cash session.

**Request**:
```json
{
  "type": "expense",
  "module": "store",
  "amount": -25.00,
  "description": "Compra de material de limpieza"
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 50,
    "cash_session_id": 1,
    "type": "expense",
    "module": "store",
    "amount": -25.00,
    "description": "Compra de material de limpieza",
    "registered_by": { "id": 1, "name": "Ana Garcia" },
    "created_at": "2026-07-25T11:30:00"
  },
  "message": "Movimiento registrado"
}
```

**Validations**:
- Cash session must be open
- Amount must be negative for expenses/withdrawals, positive for adjustments
- `type` must be one of: withdrawal, expense, adjustment
- `module` must be one of: academy, store, general

---

## Cards

### GET /cards/{person_id}

Get active card information for a person.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 5,
    "person_id": 1,
    "barcode": "12345678",
    "barcode_type": "ci",
    "is_active": true,
    "issued_at": "2026-07-25T10:00:00"
  }
}
```

---

### POST /cards/reprint

Reprint card for a person (generates new PDF).

**Request**:
```json
{
  "person_id": 1
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "card": { "barcode": "12345678", "barcode_type": "ci" },
    "pdf_url": "/api/v1/cards/1/pdf"
  },
  "message": "Tarjeta lista para imprimir"
}
```

---

## Profile

### GET /profile

Get authenticated user's profile.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "email": "admin@academia.local",
    "role": "admin",
    "can_force_close_cash": true,
    "can_approve_discounts": true,
    "person": {
      "id": 1,
      "first_name": "Ana",
      "last_name": "Garcia",
      "ci": "1234567",
      "phone": "+584121234567",
      "whatsapp_phone": "+584121234567",
      "address": "Av. Principal, Caracas",
      "birth_date": "1990-05-15T00:00:00"
    }
  }
}
```

---

### PUT /profile

Update authenticated user's personal data.

**Request**:
```json
{
  "phone": "+584129999999",
  "whatsapp_phone": "+584129999999",
  "address": "Nueva dirección"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "person": { "phone": "+584129999999", "whatsapp_phone": "+584129999999", "address": "Nueva dirección" }
  },
  "message": "Perfil actualizado"
}
```

---

### POST /profile/change-password

Change authenticated user's password.

**Request**:
```json
{
  "current_password": "oldpass123",
  "new_password": "newpass456",
  "new_password_confirmation": "newpass456"
}
```

**Response 200**:
```json
{
  "success": true,
  "message": "Contraseña actualizada exitosamente"
}
```

**Validations**:
- `current_password` must match stored hash
- `new_password` must be ≥ 8 characters
- `new_password` must match confirmation

---

### GET /profile/attendance

Get attendance history for authenticated user.

**Query params**: `date_from`, `date_to`, `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "date": "2026-07-25T00:00:00",
        "entry_time": "2026-07-25T08:00:00",
        "exit_time": "2026-07-25T17:00:00",
        "status": "completed",
        "raw_hours": 8.50,
        "payable_hours": 8.00,
        "late_minutes": 0
      }
    ],
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 65
  }
}
```

---

### GET /profile/schedules

Get schedule blocks assigned to authenticated user.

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

## Reminder Messages (WhatsApp Templates)

### GET /reminder-messages

List WhatsApp message templates.

**Query params**: `page`, `per_page` (default 15), `type` (birthday/expiration/promotion/custom), `is_active`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "type": "birthday",
        "name": "Cumpleaños Infantil",
        "message_template": "Hola {name}! Te deseamos un feliz cumpleaños. Tendrás {age} años. ¡Te esperamos en la academia!",
        "is_active": true,
        "created_at": "2026-07-25T00:00:00"
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 4
  }
}
```

---

### POST /reminder-messages

Create new WhatsApp template.

**Request**:
```json
{
  "type": "expiration",
  "name": "Vencimiento 7 días",
  "message_template": "Hola {tutor_name}, la inscripción de {name} vence en {days_remaining} días. Plan: {group}. Renueva para continuar disfrutando de nuestras clases."
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 5, "type": "expiration", "name": "Vencimiento 7 días" },
  "message": "Plantilla creada exitosamente"
}
```

**Validations**:
- Only Admin can manage templates
- `type` must be one of: birthday, expiration, promotion, custom
- Placeholders must be from allowed set: {name}, {group}, {days_remaining}, {amount}, {age}, {tutor_name}, {business_name}

---

### PUT /reminder-messages/{id}

Update WhatsApp template.

---

### DELETE /reminder-messages/{id}

Deactivate WhatsApp template (soft delete — set `is_active = false`).

**Response 200**:
```json
{
  "success": true,
  "message": "Plantilla desactivada"
}
```

---

### GET /reminder-messages/overdue

Get overdue payment reminder messages sent via WhatsApp.

**Query params**: `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "type": "payment_reminder",
        "recipient": "+584123334444",
        "message": "Estimado(a) Rosa Martinez...",
        "sent_at": "2026-07-25T09:00:00",
        "status": "sent"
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

## Reports (Specific)

### GET /reports/group-occupancy

Get occupancy report for all groups (capacity vs enrolled).

**Query params**: `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "group_id": 1,
        "group_name": "Natación Kids A",
        "capacity": 20,
        "enrolled_count": 18,
        "occupancy_percentage": 90.0,
        "professor": "Pedro Lopez",
        "schedule": "Lun/Mie/Vie 08:00-09:00"
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 6
  }
}
```

---

### GET /reports/overdue-payments

Get list of students with overdue payments.

**Query params**: `page`, `per_page` (default 15)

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
        "group": "Natación Kids B",
        "plan": "Mensual Regular",
        "amount_due": 50.00,
        "due_date": "2026-07-01T00:00:00",
        "days_overdue": 24
      }
    ],
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 22
  }
}
```

---

### GET /reports/attendance-by-group

Get attendance percentages by group for a date range.

**Query params**: `date_from`, `date_to`, `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "group_id": 1,
        "group_name": "Natación Kids A",
        "total_sessions": 12,
        "avg_attendance": 85.5,
        "students_count": 18,
        "chronic_absentees": 1
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 6
  }
}
```

---

### GET /reports/top-products

Get top-selling products by quantity and revenue.

**Query params**: `date_from`, `date_to`, `limit` (default 10), `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "product_id": 1,
        "product_name": "Gafas de Natación",
        "category": "Accesorios",
        "total_quantity_sold": 45,
        "total_revenue": 675.00,
        "total_cost": 360.00,
        "profit": 315.00
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 10
  }
}
```

---

### GET /reports/inventory-turnover

Get inventory turnover rate by product.

**Query params**: `date_from`, `date_to`, `page`, `per_page` (default 15)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "product_id": 1,
        "product_name": "Gafas de Natación",
        "current_stock": 25,
        "total_sold": 45,
        "total_purchased": 50,
        "turnover_rate": 1.8,
        "days_of_stock_remaining": 14
      }
    ],
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 20
  }
}
```

---

### GET /reports/net-profit

Get consolidated net profit report (income - operational costs).

**Query params**: `date_from`, `date_to`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "period": { "from": "2026-07-01T00:00:00", "to": "2026-07-31T00:00:00" },
    "academy_income": 3500.00,
    "store_income": 2800.00,
    "total_income": 6300.00,
    "store_cost_of_goods": 1400.00,
    "operational_expenses": 850.00,
    "payroll_expenses": 2200.00,
    "total_expenses": 4450.00,
    "net_profit": 1850.00,
    "margin_percentage": 29.4
  }
}
```
