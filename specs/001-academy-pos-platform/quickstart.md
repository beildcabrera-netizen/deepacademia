# Quickstart Validation Guide

**Date**: 2026-07-25 | **Branch**: `001-academy-pos-platform`

## Prerequisites

- PHP 8.3+ with extensions: pdo_mysql, mbstring, openssl, tokenizer, bcmath, gd, pcntl
- MariaDB 10.11+ running on localhost
- Node.js 20+ and npm
- Composer 2.x
- File cache (default, compatible with RoadRunner — APCu NOT used)

## Setup

```bash
# 1. Clone and install
cd academia-laravel
composer install
npm ci

# 2. Environment
cp .env.example .env
php artisan key:generate

# 3. Configure database
# Edit .env:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=academia
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Run migrations and seeders
php artisan migrate --seed

# 5. Build frontend
npm run build

# 6. Start Octane (RoadRunner)
php artisan octane:install --server=roadrunner
php artisan octane:start --server=roadrunner --port=8000

# 7. Open browser
# http://localhost:8000
# Login: admin@academia.local / password
```

## Validation Scenarios

### V1: Cash Session Lifecycle (FR-017, FR-018, FR-019, FR-020, FR-021)

**Prerequisites**: Logged in as Receptionist

1. Navigate to Cash module
2. Click "Abrir Caja" → Enter opening amount (100.00) → Select shift (morning)
3. **Verify**: Session status = "open", opening_amount = 100.00
4. Register a payment (navigate to Academy → Payments → New Payment)
5. Register a sale (navigate to Store → POS → New Sale)
6. Click "Cerrar Caja" → Enter closing_amount (250.00)
7. **Verify**: Reconciliation shows expected vs physical, discrepancy flagged if non-zero
8. **Verify**: Session status = "closed"

**Edge case**: Try opening a second session → **Verify**: Error "Ya tiene una sesión abierta"

---

### V2: Student Enrollment Wizard (FR-001, FR-002, FR-010)

**Prerequisites**: Logged in as Admin or Receptionist

1. Navigate to Academy → Students → New Enrollment
2. Step 1: Enter student data (name, CI, birth date, tutor info)
3. Step 2: Select plan and group → **Verify**: Groups show available capacity
4. Step 3: Enter payment (amount, method)
5. Step 4: Card generated with barcode
6. **Verify**: Student appears in student list with active enrollment
7. **Verify**: Card barcode matches student CI

**Edge case**: Try enrolling student in group with overlapping schedule → **Verify**: Error "Horario superpuesto"

---

### V3: Barcode Attendance (FR-003, FR-004, FR-022, FR-023, FR-026)

**Prerequisites**: Student enrolled, employee configured, within schedule window

1. Open any screen (Dashboard, Attendance, etc.)
2. Scan student barcode → **Verify**: Toast notification "Entrada registrada" with success sound
3. Scan same barcode again → **Verify**: Error "Ya registró entrada hoy" (FR-004)
4. Scan employee barcode → **Verify**: Employee lookup prioritized over student (FR-023)
5. Scan barcode outside schedule window → **Verify**: Error "Fuera del horario" with error sound
6. Navigate to Reception → Click "Registro Manual" → Search by name → Register attendance
7. **Verify**: Audit trail shows "manual" method

---

### V4: Product CRUD and Inventory (FR-011, FR-012, FR-013, FR-014, FR-015)

**Prerequisites**: Logged in as Admin

1. Navigate to Store → Products → New Product
2. Enter product data (code, name, price, stock, minimum_stock)
3. **Verify**: Product appears in product list
4. Create variant (size/color) with independent stock
5. Navigate to Store → Purchase Orders → New Order
6. Create PO with items → Mark as received
7. **Verify**: Product stock incremented automatically (FR-012)
8. Set product stock below minimum → **Verify**: Low-stock alert generated (FR-014)

**Edge case**: Try selling product with stock = 0 (negative_stock_allowed = false) → **Verify**: Error "Stock insuficiente"

---

### V5: Discount Authorization (FR-016, FR-016b)

**Prerequisites**: Logged in as Receptionist, global_discount_threshold = 20

1. Navigate to Store → POS → New Sale
2. Add items totaling 100.00
3. Apply 15% discount → **Verify**: Discount applied, no authorization needed
4. Apply 25% discount → **Verify**: Authorization required field appears
5. Enter admin credentials for authorization → **Verify**: Sale completes
6. **Verify**: discount_authorized_by recorded in sale record

**Edge case**: Try applying BOGO discount → **Verify**: Not available (Q4: only percentage and fixed)

---

### V6: WhatsApp Messages (FR-033, FR-034, FR-036)

**Prerequisites**: Student with birthday this week or expiring enrollment

1. Navigate to Dashboard
2. Find birthday widget → Click WhatsApp button
3. **Verify**: wa.me URL opens with pre-filled message using template placeholders
4. Find expiration widget → Click WhatsApp button
5. **Verify**: Message includes student name, group, days remaining

---

### V7: Backup Export/Import (FR-037, FR-038)

**Prerequisites**: Logged in as Admin

1. Navigate to Settings → Backup
2. Click "Exportar Backup"
3. **Verify**: ZIP file downloads containing SQL dump
4. **Verify**: backup_log entry created with file_name, file_size, status
5. Click "Importar Backup" → Select the ZIP
6. **Verify**: Database restored, confirmation message shown

---

### V8: Payroll with Snapshot (FR-025, User Story 7)

**Prerequisites**: Employee with attendance records

1. Navigate to Payroll → New Payment
2. Select employee and period
3. **Verify**: System shows raw_hours, payable_hours, suggested_amount
4. Enter paid_amount different from suggested → **Verify**: Justification required
5. Save payment
6. Navigate to Payroll history → View the payment
7. **Verify**: Snapshot shows employee config (hourly_rate, salary_type, policy) at payment time

---

### V9: Settings - Global Discount Threshold (Q1)

**Prerequisites**: Logged in as Admin

1. Navigate to Settings → Cash
2. Find "global_discount_threshold" → Set to 25
3. Navigate to Store POS → Apply 20% discount → **Verify**: No authorization needed
4. Apply 30% discount → **Verify**: Authorization required
5. **Verify**: Threshold applies to all products and sales (not per-product)

---

### V10: Employee Without Schedule (Q3)

**Prerequisites**: Employee with attendance_required = TRUE but no teacher_schedules

1. Scan employee barcode
2. **Verify**: Entry registered without schedule validation
3. **Verify**: raw_hours tracked, payable_hours = null (no schedule to calculate against)
4. **Verify**: No error or rejection

---

### V11: Employee Management — CRUD, Restrictions, Permissions (FR-028, FR-029, FR-030, FR-031)

**Prerequisites**: Logged in as Admin

1. Navigate to Employees → New Employee
2. Enter person data (name, CI, phone) + employment config (salary_type: hourly, hourly_rate: 5.00, attendance_required: true)
3. Optionally create login account with role "professor_with_access"
4. **Verify**: Employee appears in employee list
5. Edit employee → Change hourly_rate to 6.00 → **Verify**: Changes saved
6. Assign `can_force_close_cash` permission to employee → **Verify**: Permission toggled
7. Navigate to Employees → Deactivate an employee → **Verify**: Employee marked inactive, not deleted

**Receptionist restriction test**:
8. Log out → Log in as Receptionist
9. Try creating employee with salary_type = "monthly" → **Verify**: Error "Solo puede crear empleados con pago por hora o día"
10. Try assigning role "admin" to new employee → **Verify**: Error "No puede asignar rol Admin"

**Edge case**: Try deactivating employee with active attendance records → **Verify**: Employee deactivated but records preserved (ON DELETE RESTRICT)

---

### V12: Variable Professor Schedules — Block Configuration, Gap Validation (FR-024, R13, R14)

**Prerequisites**: Logged in as Admin, employee configured as professor

1. Navigate to Employees → Select professor → Schedules
2. Add block: Monday 08:00-09:00, Group "Natación Kids A"
3. Add block: Monday 09:15-10:15, Group "Natación Kids B"
4. **Verify**: Both blocks saved, gap = 15 min (continuous shift flagged)
5. Try adding overlapping block: Monday 08:30-09:30 → **Verify**: Error "Horario superpuesto"
6. Add block: Wednesday 14:00-16:00, Group "Natación Kids C"
7. **Verify**: Professor has 3 blocks across 2 days
8. Navigate to Attendance → Scan professor barcode at 08:05 → **Verify**: Entry registered, matched to Monday 08:00-09:00 block

**Edge case**: Try adding block with end_time < start_time → **Verify**: Validation error "Hora de fin debe ser posterior a hora de inicio"

---

### V13: Attendance with Pause — Professor Scans in Gap ≤30 min (FR-024, FR-025)

**Prerequisites**: Professor with blocks 08:00-09:00 and 09:15-10:15, currently inside

1. Scan professor barcode at 08:00 → **Verify**: Entry registered, status = "inside"
2. Scan professor barcode at 09:00 (end of first block, next block starts at 09:15)
3. **Verify**: System switches status to "paused" (gap = 15 min ≤ 30 min)
4. **Verify**: pause_started_at recorded
5. Scan professor barcode again at 09:15 (reingreso)
6. **Verify**: Status returns to "inside", pause_minutes accumulated
7. Scan professor barcode at 10:15 (end of second block)
8. **Verify**: Status = "completed", raw_hours calculated, payable_hours calculated per hourly_professor policy
9. Navigate to Payroll → Verify hours: raw_hours includes pause time, payable_hours deducts late_minutes/60

**Edge case**: Professor with gap = 31 min between blocks → **Verify**: System closes shift (not paused) because gap > 30 min

---

### V14: Expense Registration — Academy and Store, Categorization, Reporting (R4)

**Prerequisites**: Open cash session, logged in as Admin or Receptionist

**Academy expenses**:
1. Navigate to Academy → Expenses → New Expense
2. Enter: category = "mantenimiento", amount = 35.00, description = "Reparación de desagüe pileta"
3. **Verify**: Expense registered, linked to current cash session
4. Navigate to Academy → Expenses → List → **Verify**: Expense appears with category filter

**Store expenses**:
5. Navigate to Store → Expenses → New Expense
6. Enter: category = "suministros", amount = 15.00, description = "Bolsas plásticas"
7. **Verify**: Expense registered, linked to current cash session

**Reporting**:
8. Navigate to Reports → Net Profit
9. **Verify**: Operational expenses included in total_expenses
10. Navigate to Reports → Net Profit → Filter by date range
11. **Verify**: Expenses by category shown (mantenimiento: 35.00, suministros: 15.00)

**Edge case**: Try registering expense with amount = 0 → **Verify**: Validation error "El monto debe ser mayor a 0"

---

### V15: Payroll — Suggested Amount, Snapshot, Justification (FR-025, User Story 7)

**Prerequisites**: Employee (professor, hourly, rate=5.00) with attendance records for the period

1. Navigate to Payroll → New Payment
2. Select employee and period (July 1-31)
3. **Verify**: System displays:
   - raw_hours: 160.00
   - payable_hours: 155.50 (after policy deduction)
   - hourly_rate_snapshot: 5.00
   - suggested_amount: 777.50 (155.50 × 5.00)
4. Accept suggested amount → Save
5. **Verify**: Snapshot保存 salary_type, hourly_rate, attendance_policy at payment time

**Override test**:
6. Create another payment for same employee, different period
7. suggested_amount = 777.50, enter paid_amount = 600.00
8. **Verify**: Justification field becomes mandatory
9. Enter justification: "Horas no verificadas por sistema"
10. Save → **Verify**: Both suggested_amount (777.50) and paid_amount (600.00) recorded

**History test**:
11. Navigate to Payroll → History
12. **Verify**: Snapshot shows employee config (salary_type, hourly_rate, attendance_policy) at time of each payment
13. Change employee hourly_rate to 7.00 → **Verify**: Old payments still show snapshot with 5.00

---

### V16: Card Reprint — Lost Card (FR-002, R10)

**Prerequisites**: Student enrolled with active card

1. Navigate to Students → Select student → Card section
2. Click "Reimprimir Tarjeta"
3. **Verify**: PDF generated with barcode matching student CI
4. **Verify**: Same barcode as original card (not a new barcode generated)
5. **Verify**: Audit trail shows reprint action

**Edge case**: Student without CI (barcode_type = "generated") → **Verify**: Reprint shows ACAD-XXXXXX code, not CI

**Edge case**: Student with inactive card → **Verify**: System offers to reactivate card before reprint

---

### V17: Mass Checkout — Close All Students Inside (FR-022, R6)

**Prerequisites**: Multiple students currently inside (attendance recorded), logged in as Receptionist or Admin

1. Navigate to Attendance → Click "Cierre Masivo"
2. **Verify**: Confirmation dialog "¿Registrar salida de todos los alumnos dentro?"
3. Confirm → **Verify**: All students with status "inside" get exit_time recorded
4. **Verify**: Counter shows "15 alumnos registrados salida exitosamente"
5. Navigate to Attendance → History → **Verify**: All records show exit_time and method = "mass_checkout"

**Edge case**: No students inside → **Verify**: Button disabled or message "No hay alumnos dentro actualmente"

**Edge case**: Student entered 5 minutes ago → **Verify**: Exit recorded even for very short stays (system doesn't filter by duration)

---

## Architecture Compliance Checklist

| Check | Status | Notes |
|-------|--------|-------|
| Academy/Store modules completely separated | ✅ | `app/Academy/` and `app/Store/` with no cross-service calls |
| All money/stock operations in DB::transaction() | ✅ | CashService, SaleService, PaymentService wrap transactions |
| No CDN references in frontend | ✅ | All assets from `public/build/`, fonts from `public/fonts/` |
| 4 fixed roles enforced | ✅ | RoleSeeder creates admin, receptionist, professor_with_access, attendance_only |
| Global BarcodeListener from any screen | ✅ | `useBarcodeScanner` hook attached to document keydown |
| PDF receipts via DomPDF | ✅ | Fallback when WebUSB unavailable |
| Offline-first architecture | ✅ | Octane + sync queue, file cache, no external API calls |
