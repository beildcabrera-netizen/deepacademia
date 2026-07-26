# Data Model: Sistema Unificado Academia de Natación + Tienda (POS)

**Date**: 2026-07-25 | **Branch**: `001-academy-pos-platform`

## Overview

29 tables across 3 domains: **Shared** (core identity, cash, attendance), **Academy** (enrollment, payments, schedules), **Store** (products, sales, inventory). All monetary fields use `DECIMAL(10,2)`. Timestamps (`created_at`, `updated_at`) on every table. `registered_by` (user_id) on all movement/transaction tables.

**FK Policy**: All foreign keys use `ON DELETE RESTRICT` per constitution §VI, with 4 documented exceptions for nullable optional references that use `ON DELETE SET NULL`:
- `employees.user_id` → `users.id` (not all employees have login)
- `academic_groups.professor_id` → `employees.id` (group may have no professor assigned)
- `store_sale_items.variant_id` → `store_product_variants.id` (sale item may not have variant)
- `store_inventory_movement.variant_id` → `store_product_variants.id` (movement may not have variant)

---

## Shared Domain

### people

Core identity table. One physical person = one record. Shared across Academy and Store.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| ci | VARCHAR(20) | UNIQUE, NULLABLE | Cédula de Identidad |
| first_name | VARCHAR(100) | NOT NULL | |
| last_name | VARCHAR(100) | NOT NULL | |
| phone | VARCHAR(20) | NULLABLE | |
| whatsapp_phone | VARCHAR(20) | NULLABLE | For WhatsApp messages |
| birth_date | DATE | NULLABLE | For birthday widget |
| emergency_contact | VARCHAR(200) | NULLABLE | |
| gender | ENUM('M','F','O') | NULLABLE | |
| address | TEXT | NULLABLE | |
| photo_url | VARCHAR(500) | NULLABLE | |
| is_active | BOOLEAN | DEFAULT TRUE | Soft-delete alternative |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `ci` (UNIQUE)

**Notes**: Constitution §VI: "Una persona física = un registro único." No soft deletes — use `is_active` flag.

---

### users

Login credentials linked to a person.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| person_id | BIGINT UNSIGNED | FK → people.id, NOT NULL, ON DELETE RESTRICT | |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Login email |
| password | VARCHAR(255) | NOT NULL | Hashed |
| role | ENUM('admin','receptionist','professor_with_access','attendance_only') | NOT NULL | Fixed roles per constitution |
| is_active | BOOLEAN | DEFAULT TRUE | |
| can_login | BOOLEAN | DEFAULT TRUE | |
| can_force_close_cash | BOOLEAN | DEFAULT FALSE | Granular permission |
| can_approve_discounts | BOOLEAN | DEFAULT FALSE | Granular permission |
| last_login_at | TIMESTAMP | NULLABLE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `email` (UNIQUE), `person_id`

**Notes**: Constitution §VII: 4 fixed roles only. No role assignment by Receptionist (R12).

---

### employees

Person who works at the academy or store.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| person_id | BIGINT UNSIGNED | FK → people.id, NOT NULL, ON DELETE RESTRICT | |
| user_id | BIGINT UNSIGNED | FK → users.id, NULLABLE, ON DELETE SET NULL | Not all employees have login |
| attendance_required | BOOLEAN | DEFAULT FALSE | Whether to track attendance |
| salary_type | ENUM('none','hourly','daily','weekly','biweekly','monthly') | DEFAULT 'none' | |
| payment_basis | ENUM('per_hour','per_day','fixed') | NULLABLE | Per R15 |
| hourly_rate | DECIMAL(10,2) | NULLABLE | When salary_type = hourly |
| fixed_salary | DECIMAL(10,2) | NULLABLE | When salary_type = monthly/etc |
| attendance_policy | ENUM('hourly_professor','fixed_staff') | NULLABLE | Per R14 |
| hire_date | DATE | NOT NULL | |
| termination_date | DATE | NULLABLE | |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `person_id`, `user_id`

---

### cards

Barcode cards linked to a person. Used for attendance scanning.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| person_id | BIGINT UNSIGNED | FK → people.id, NOT NULL, ON DELETE RESTRICT | |
| barcode | VARCHAR(50) | UNIQUE, NOT NULL | CI or generated ACAD-XXXXXX |
| barcode_type | ENUM('ci','generated') | NOT NULL | Whether based on CI or generated |
| is_active | BOOLEAN | DEFAULT TRUE | |
| issued_at | TIMESTAMP | NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `barcode` (UNIQUE), `person_id`

**Notes**: Constitution §VI: "El código de barras es siempre el CI (con fallback a código único generado)." Code128 symbology (R10).

---

### cash_sessions

One per shift. Operator opens and closes.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| user_id | BIGINT UNSIGNED | FK → users.id, NOT NULL, ON DELETE RESTRICT | Operator who opened |
| shift | ENUM('morning','afternoon','night') | NOT NULL | |
| opening_amount | DECIMAL(10,2) | NOT NULL | Physical cash at open |
| closing_amount | DECIMAL(10,2) | NULLABLE | Physical cash counted at close |
| status | ENUM('open','closed') | DEFAULT 'open' | |
| opened_at | TIMESTAMP | NOT NULL | |
| closed_at | TIMESTAMP | NULLABLE | |
| discrepancy_amount | DECIMAL(10,2) | NULLABLE | closing_amount - expected |
| discrepancy_pending_review | BOOLEAN | DEFAULT FALSE | Per FR-020 |
| force_closed_by | BIGINT UNSIGNED | FK → users.id, NULLABLE | Different user than operator |
| force_close_notes | TEXT | NULLABLE | Mandatory when force-closed (FR-021) |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `status`, `user_id`, `(user_id, shift, status)` — unique constraint: one open session per operator per shift

**Notes**: R1: "Una sesión de caja por turno." FR-017: One active session per operator at a time. FR-018: Only operator can close unless `can_force_close_cash`.

---

### cash_movements

Withdrawals, expenses, and adjustments during a cash session.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| cash_session_id | BIGINT UNSIGNED | FK → cash_sessions.id, NOT NULL, ON DELETE RESTRICT | |
| type | ENUM('withdrawal','expense','adjustment') | NOT NULL | |
| module | ENUM('academy','store','general') | NOT NULL | Which module the movement belongs to |
| amount | DECIMAL(10,2) | NOT NULL | Positive = income, negative = expense |
| description | TEXT | NOT NULL | Justification |
| reference_type | VARCHAR(100) | NULLABLE | Morphable (payment, sale, etc.) |
| reference_id | BIGINT UNSIGNED | NULLABLE | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `cash_session_id`, `module`

---

### staff_attendance

Employee entry/exit records.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| employee_id | BIGINT UNSIGNED | FK → employees.id, NOT NULL, ON DELETE RESTRICT | |
| date | DATE | NOT NULL | |
| entry_time | TIMESTAMP | NOT NULL | |
| exit_time | TIMESTAMP | NULLABLE | NULL if still inside |
| status | ENUM('inside','completed','auto_closed','paused') | DEFAULT 'inside' | |
| pause_started_at | TIMESTAMP | NULLABLE | When status = paused |
| pause_minutes | INT UNSIGNED | DEFAULT 0 | Total pause minutes |
| raw_hours | DECIMAL(5,2) | NULLABLE | Calculated: (exit - entry) - pause |
| payable_hours | DECIMAL(5,2) | NULLABLE | After policy rules applied |
| late_minutes | INT UNSIGNED | DEFAULT 0 | Minutes late vs schedule block |
| policy_applied | VARCHAR(50) | NULLABLE | 'hourly_professor' or 'fixed_staff' |
| method | ENUM('barcode','manual') | NOT NULL | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| notes | TEXT | NULLABLE | For manual entries |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `(employee_id, date)` UNIQUE — one attendance record per employee per day

**Notes**: R8: Employee priority over student in scanning. R13: Variable schedules by block. R14: Fixed policies.

---

### student_attendance

Student entry records (entry only).

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| student_id | BIGINT UNSIGNED | FK → students.id, NOT NULL, ON DELETE RESTRICT | |
| date | DATE | NOT NULL | |
| entry_time | TIMESTAMP | NOT NULL | |
| schedule_window_start | TIME | NOT NULL | Expected start time |
| schedule_window_end | TIME | NOT NULL | Expected end time |
| minutes_late | INT UNSIGNED | DEFAULT 0 | Minutes after window start |
| is_within_window | BOOLEAN | NOT NULL | Whether scan was within tolerance |
| method | ENUM('barcode','manual') | NOT NULL | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| notes | TEXT | NULLABLE | For manual entries |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `(student_id, date)` UNIQUE — one attendance per student per day (FR-004)

**Notes**: R6: "Alumnos solo registran entrada (dentro de su horario ± tolerancia)."

---

### teacher_schedules

Employee schedule blocks with variable hours.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| employee_id | BIGINT UNSIGNED | FK → employees.id, NOT NULL, ON DELETE RESTRICT | |
| day_of_week | TINYINT UNSIGNED | NOT NULL | 0=Sunday, 6=Saturday |
| start_time | TIME | NOT NULL | |
| end_time | TIME | NOT NULL | |
| group_id | BIGINT UNSIGNED | FK → academic_groups.id, NULLABLE | Assigned group (nullable for general staff) |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `(employee_id, day_of_week)`, `group_id`

**Notes**: R13: "Horarios variables por bloque (múltiples bloques por día, huecos)." Gap ≤ 30 min = same shift (FR-024).

---

### reminder_messages

WhatsApp message templates by type.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| type | ENUM('birthday','expiration','promotion','custom') | NOT NULL | |
| name | VARCHAR(100) | NOT NULL | Template name |
| message_template | TEXT | NOT NULL | With placeholders: {name}, {group}, {days_remaining}, {amount}, {age}, {tutor_name}, {business_name} |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `type`, `is_active`

---

### settings

Global system settings (key-value or structured).

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| key | VARCHAR(100) | UNIQUE, NOT NULL | Setting identifier |
| value | TEXT | NOT NULL | JSON-encoded value |
| group | VARCHAR(50) | NOT NULL | 'academy', 'store', 'cash', 'general' |
| description | TEXT | NULLABLE | Human-readable description |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `key` (UNIQUE), `group`

**Notes**: Contains global discount threshold (Q1), negative stock config (FR-013), WhatsApp templates, tolerance minutes, etc.

---

### backup_log

Export/import operations log.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| action | ENUM('export','import') | NOT NULL | |
| file_name | VARCHAR(255) | NOT NULL | |
| file_size | BIGINT UNSIGNED | NOT NULL | Bytes |
| notes | TEXT | NULLABLE | User-provided notes |
| status | ENUM('success','failed') | NOT NULL | |
| error_message | TEXT | NULLABLE | If failed |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `action`, `created_at`

---

## Academy Domain

### students

Person who attends classes.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| person_id | BIGINT UNSIGNED | FK → people.id, NOT NULL, ON DELETE RESTRICT | |
| tutor_person_id | BIGINT UNSIGNED | FK → people.id, NULLABLE, ON DELETE RESTRICT | Tutor (parent) for minors |
| tutor_name | VARCHAR(200) | NULLABLE | Denormalized for quick display |
| tutor_phone | VARCHAR(20) | NULLABLE | Denormalized |
| enrollment_date | DATE | NOT NULL | First enrollment date |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `person_id`, `tutor_person_id`, `is_active`

**Notes**: Constitution §VI: Students are "tipos de persona" not separate entities. Students are minors managed through tutors.

---

### academic_plans

Pricing, duration, and description of enrollment plans.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| name | VARCHAR(100) | NOT NULL | e.g., "Mensual Regular", "Intensivo Verano" |
| type | ENUM('regular','special') | NOT NULL | |
| subtype | VARCHAR(50) | NULLABLE | 'monthly','quarterly','semester' (regular) or 'intensive','summer','private','therapeutic' (special) |
| price | DECIMAL(10,2) | NOT NULL | |
| duration_days | INT UNSIGNED | NOT NULL | Plan duration in days |
| description | TEXT | NULLABLE | |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `is_active`, `type`

---

### academic_groups

Schedule and capacity for class groups.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| name | VARCHAR(100) | NOT NULL | e.g., "Natación Kids A" |
| professor_id | BIGINT UNSIGNED | FK → employees.id, NULLABLE, ON DELETE SET NULL | Assigned professor |
| capacity | INT UNSIGNED | NOT NULL | Max students |
| enrolled_count | INT UNSIGNED | DEFAULT 0 | Denormalized count |
| start_time | TIME | NOT NULL | Class start time |
| end_time | TIME | NOT NULL | Class end time |
| days_of_week | VARCHAR(20) | NOT NULL | Comma-separated: "1,3,5" (Mon,Wed,Fri) |
| tolerance_minutes | INT UNSIGNED | DEFAULT 15 | Attendance window tolerance |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `professor_id`, `is_active`

**Notes**: Permanent groups (not cyclical). R13: Variable schedules by block.

---

### academic_enrollments

Links student to group and plan.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| student_id | BIGINT UNSIGNED | FK → students.id, NOT NULL, ON DELETE RESTRICT | |
| group_id | BIGINT UNSIGNED | FK → academic_groups.id, NOT NULL, ON DELETE RESTRICT | |
| plan_id | BIGINT UNSIGNED | FK → academic_plans.id, NOT NULL, ON DELETE RESTRICT | |
| start_date | DATE | NOT NULL | |
| end_date | DATE | NOT NULL | Extended by freezes |
| price_paid | DECIMAL(10,2) | NOT NULL | Amount paid at enrollment |
| status | ENUM('active','frozen','completed','cancelled') | DEFAULT 'active' | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `(student_id, status)`, `group_id`, `plan_id`

**Notes**: FR-010: One student cannot be enrolled in two groups with overlapping schedules.

---

### academic_freezes

Records freeze periods for enrollments.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| enrollment_id | BIGINT UNSIGNED | FK → academic_enrollments.id, NOT NULL, ON DELETE RESTRICT | |
| start_date | DATE | NOT NULL | Freeze start |
| end_date | DATE | NULLABLE | NULL = open-ended |
| reason | TEXT | NULLABLE | Mandatory for retroactive freezes |
| is_retroactive | BOOLEAN | DEFAULT FALSE | Per R16 |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `enrollment_id`

**Notes**: R16: "Congelación simple sin límite de días, permite retroactividad con justificación."

---

### academic_payments

Student payments linked to cash session and enrollment.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| student_id | BIGINT UNSIGNED | FK → students.id, NOT NULL, ON DELETE RESTRICT | |
| enrollment_id | BIGINT UNSIGNED | FK → academic_enrollments.id, NOT NULL, ON DELETE RESTRICT | |
| cash_session_id | BIGINT UNSIGNED | FK → cash_sessions.id, NOT NULL, ON DELETE RESTRICT | |
| amount | DECIMAL(10,2) | NOT NULL | Amount paid |
| original_amount | DECIMAL(10,2) | NOT NULL | Before discount |
| discount_amount | DECIMAL(10,2) | DEFAULT 0 | Discount applied |
| payment_method | ENUM('cash','card','transfer','other') | NOT NULL | |
| promotion_id | BIGINT UNSIGNED | FK → academic_promotions.id, NULLABLE | Applied promotion |
| receipt_number | VARCHAR(50) | UNIQUE, NOT NULL | Auto-generated |
| notes | TEXT | NULLABLE | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `student_id`, `enrollment_id`, `cash_session_id`, `receipt_number` (UNIQUE)

**Notes**: R7: "Antigüedad visible al momento del cobro (sin descuento automático)."

---

### academic_promotions

Event-based promotions with manual application.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| name | VARCHAR(100) | NOT NULL | |
| code | VARCHAR(50) | UNIQUE, NULLABLE | Optional promo code |
| type | ENUM('percentage','fixed') | NOT NULL | Q4: No BOGO/mixed |
| value | DECIMAL(10,2) | NOT NULL | Percentage or fixed amount |
| applies_to | ENUM('enrollment','plan','product') | NOT NULL | What the discount applies to |
| valid_from | DATE | NOT NULL | |
| valid_until | DATE | NOT NULL | |
| max_uses | INT UNSIGNED | NULLABLE | NULL = unlimited |
| current_uses | INT UNSIGNED | DEFAULT 0 | |
| min_seniority_months | INT UNSIGNED | NULLABLE | Minimum student seniority |
| max_seniority_months | INT UNSIGNED | NULLABLE | Maximum student seniority |
| conditions | JSON | NULLABLE | Additional conditions (bring friend, etc.) |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `is_active`, `valid_from`, `valid_until`, `code` (UNIQUE)

**Notes**: R9: "Promociones manuales configurables por evento." Q4: Only percentage and fixed types.

---

### credit_adjustments

Admin-only exceptional credits (negative amounts).

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| student_id | BIGINT UNSIGNED | FK → students.id, NOT NULL, ON DELETE RESTRICT | |
| amount | DECIMAL(10,2) | NOT NULL | Always negative |
| reason | TEXT | NOT NULL | Mandatory justification (R17) |
| applied_to_payment_id | BIGINT UNSIGNED | FK → academic_payments.id, NULLABLE | Payment it was deducted from |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | Must be Admin |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `student_id`, `registered_by`

**Notes**: R17: "Ajuste de Crédito Excepcional (solo Admin, con justificación obligatoria)."

---

## Store Domain

### store_categories

Product categories for classification.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| name | VARCHAR(100) | UNIQUE, NOT NULL | Category name |
| description | TEXT | NULLABLE | |
| sort_order | INT | DEFAULT 0 | Display ordering |
| is_active | BOOLEAN | DEFAULT TRUE | Soft delete |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `name` (UNIQUE), `is_active`

---

### store_products

Product catalog with variants.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| code | VARCHAR(50) | UNIQUE, NOT NULL | Product SKU |
| name | VARCHAR(200) | NOT NULL | |
| category_id | BIGINT UNSIGNED | FK → store_categories.id, NOT NULL | Product category |
| description | TEXT | NULLABLE | |
| sale_price | DECIMAL(10,2) | NOT NULL | Default price |
| cost_price | DECIMAL(10,2) | NULLABLE | For profit calculation |
| stock | INT | DEFAULT 0 | Current stock (can be negative if configured) |
| minimum_stock | INT | DEFAULT 0 | Low-stock alert threshold |
| image_url | VARCHAR(500) | NULLABLE | |
| has_variants | BOOLEAN | DEFAULT FALSE | |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `code` (UNIQUE), `category`, `stock`, `is_active`

**Notes**: FR-013: Negative stock behavior configurable. FR-014: Alert when stock ≤ minimum_stock.

---

### store_product_variants

Product variant with independent stock and price.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| product_id | BIGINT UNSIGNED | FK → store_products.id, NOT NULL, ON DELETE RESTRICT | |
| sku | VARCHAR(50) | UNIQUE, NOT NULL | Variant SKU |
| name | VARCHAR(200) | NOT NULL | e.g., "Talla M, Rojo" |
| attributes | JSON | NOT NULL | {"size": "M", "color": "Rojo"} |
| sale_price | DECIMAL(10,2) | NOT NULL | Variant-specific price |
| cost_price | DECIMAL(10,2) | NULLABLE | |
| stock | INT | DEFAULT 0 | Independent stock |
| minimum_stock | INT | DEFAULT 0 | |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `product_id`, `sku` (UNIQUE)

---

### store_sales

Sales record linked to cash session.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| cash_session_id | BIGINT UNSIGNED | FK → cash_sessions.id, NOT NULL, ON DELETE RESTRICT | |
| ticket_number | VARCHAR(50) | UNIQUE, NOT NULL | Auto-generated |
| subtotal | DECIMAL(10,2) | NOT NULL | Sum of items before discount |
| discount_amount | DECIMAL(10,2) | DEFAULT 0 | Total discount |
| discount_type | ENUM('percentage','fixed') | NULLABLE | |
| discount_value | DECIMAL(10,2) | NULLABLE | |
| discount_authorized_by | BIGINT UNSIGNED | FK → users.id, NULLABLE | Required when > threshold |
| discount_justification | TEXT | NULLABLE | Required for custom discounts |
| total | DECIMAL(10,2) | NOT NULL | Final amount |
| payment_method | ENUM('cash','card','transfer','other') | NOT NULL | |
| notes | TEXT | NULLABLE | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `cash_session_id`, `ticket_number` (UNIQUE), `created_at`

**Notes**: FR-016: Authorization required when discount exceeds global threshold. FR-016b: Only percentage and fixed discounts.

---

### store_sale_items

Individual items within a sale.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| sale_id | BIGINT UNSIGNED | FK → store_sales.id, NOT NULL, ON DELETE RESTRICT | |
| product_id | BIGINT UNSIGNED | FK → store_products.id, NOT NULL, ON DELETE RESTRICT | |
| variant_id | BIGINT UNSIGNED | FK → store_product_variants.id, NULLABLE, ON DELETE SET NULL | |
| quantity | INT UNSIGNED | NOT NULL | |
| unit_price | DECIMAL(10,2) | NOT NULL | Price at time of sale |
| discount_amount | DECIMAL(10,2) | DEFAULT 0 | Line-item discount |
| total | DECIMAL(10,2) | NOT NULL | quantity × unit_price - discount |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `sale_id`, `product_id`, `variant_id`

---

### store_suppliers

Supplier contact information.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| name | VARCHAR(200) | NOT NULL | |
| contact_person | VARCHAR(200) | NULLABLE | |
| phone | VARCHAR(20) | NULLABLE | |
| email | VARCHAR(255) | NULLABLE | |
| address | TEXT | NULLABLE | |
| notes | TEXT | NULLABLE | |
| is_active | BOOLEAN | DEFAULT TRUE | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `is_active`

---

### store_purchase_orders

Purchase orders to suppliers with status tracking.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| supplier_id | BIGINT UNSIGNED | FK → store_suppliers.id, NOT NULL, ON DELETE RESTRICT | |
| order_number | VARCHAR(50) | UNIQUE, NOT NULL | Auto-generated |
| status | ENUM('pending','received','cancelled') | DEFAULT 'pending' | |
| total_amount | DECIMAL(10,2) | NOT NULL | |
| expected_date | DATE | NULLABLE | |
| received_at | TIMESTAMP | NULLABLE | |
| notes | TEXT | NULLABLE | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `supplier_id`, `status`, `order_number` (UNIQUE)

**Notes**: FR-015: Status tracking. Stock auto-updates on receipt.

---

### store_inventory_movement

Complete history of stock entries and exits.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| product_id | BIGINT UNSIGNED | FK → store_products.id, NOT NULL, ON DELETE RESTRICT | |
| variant_id | BIGINT UNSIGNED | FK → store_product_variants.id, NULLABLE, ON DELETE SET NULL | |
| type | ENUM('sale','purchase','adjustment','return') | NOT NULL | |
| quantity | INT | NOT NULL | Positive = stock in, negative = stock out |
| previous_stock | INT | NOT NULL | Stock before this movement |
| new_stock | INT | NOT NULL | Stock after this movement |
| reason | TEXT | NULLABLE | For adjustments |
| reference_type | VARCHAR(100) | NULLABLE | Morphable (sale, purchase order) |
| reference_id | BIGINT UNSIGNED | NULLABLE | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `product_id`, `variant_id`, `type`, `created_at`

---

### payroll_record

Manual payroll payments with employee config snapshot.

| Field | Type | Constraints | Notes |
|-------|------|-------------|-------|
| id | BIGINT UNSIGNED | PK, AUTO_INCREMENT | |
| employee_id | BIGINT UNSIGNED | FK → employees.id, NOT NULL, ON DELETE RESTRICT | |
| period_start | DATE | NOT NULL | Payment period start |
| period_end | DATE | NOT NULL | Payment period end |
| raw_hours | DECIMAL(5,2) | NULLABLE | Total hours worked |
| payable_hours | DECIMAL(5,2) | NULLABLE | After policy rules |
| hourly_rate_snapshot | DECIMAL(10,2) | NULLABLE | Rate at time of payment |
| fixed_salary_snapshot | DECIMAL(10,2) | NULLABLE | Salary at time of payment |
| suggested_amount | DECIMAL(10,2) | NOT NULL | Calculated amount |
| paid_amount | DECIMAL(10,2) | NOT NULL | Actual amount paid |
| payment_method | ENUM('cash','transfer','other') | NOT NULL | |
| justification | TEXT | NULLABLE | When paid_amount ≠ suggested_amount |
| notes | TEXT | NULLABLE | |
| registered_by | BIGINT UNSIGNED | FK → users.id, NOT NULL | Must be Admin or authorized |
| created_at | TIMESTAMP | NOT NULL | |
| updated_at | TIMESTAMP | NOT NULL | |

**Indexes**: `employee_id`, `(period_start, period_end)`

**Notes**: Snapshot preserves employee config at payment time for audit trail.

---

## Entity Relationship Summary

```
people ──1:1── users
people ──1:1── employees
people ──1:1── students
people ──1:N── cards

employees ──1:N── teacher_schedules
employees ──1:N── staff_attendance
employees ──1:N── payroll_record

students ──1:N── academic_enrollments
students ──1:N── academic_payments
students ──1:N── credit_adjustments

academic_enrollments ──1:N── academic_freezes
academic_groups ──1:N── academic_enrollments
academic_plans ──1:N── academic_enrollments

academic_payments ──N:1── cash_sessions
academic_payments ──N:1── academic_promotions

cash_sessions ──1:N── cash_movements
cash_sessions ──1:N── academic_payments
cash_sessions ──1:N── store_sales

store_categories ──1:N── store_products
store_products ──1:N── store_product_variants
store_products ──1:N── store_sale_items
store_products ──1:N── store_inventory_movement

store_sales ──1:N── store_sale_items
store_suppliers ──1:N── store_purchase_orders
```
