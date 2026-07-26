# Tasks: Sistema Unificado Academia de Natación + Tienda (POS)

**Input**: Design documents from `/specs/001-academy-pos-platform/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Tests are NOT explicitly requested in the feature specification. Test tasks are omitted.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `- [ ] TXXX [P?] [Story?] Description with file path`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., US1, US2, US3). Omitted in Setup/Foundational/Polish phases.
- Include exact file paths in descriptions

## Path Conventions

- **Backend**: `app/Academy/`, `app/Store/`, `app/Shared/`, `app/Http/`
- **Frontend**: `resources/js/`, `resources/css/`
- **Database**: `database/migrations/`, `database/seeders/`, `database/factories/`
- **Config**: `config/`
- **Routes**: `routes/api.php`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Project initialization, dependencies, configuration, and base structure

- [x] T001 Initialize Laravel 11 project with `composer create-project laravel/laravel` in `composer.json` (Laravel 11, PHP 8.3+)
- [x] T002 Install and configure Laravel Octane with RoadRunner (`laravel/octane`, `spiral/roadrunner-laravel`) in `config/octane.php` (warm=True, server='roadrunner')
- [x] T003 Configure Sanctum for SPA cookie-based authentication (`laravel/sanctum`) in `config/sanctum.php` and `config/cors.php`
- [x] T004 Configure `.env.example` with MariaDB settings, `CACHE_DRIVER=file`, `QUEUE_CONNECTION=sync`, Octane/RoadRunner settings, `SESSION_DRIVER=cookie`
- [x] T005 [P] Configure Vite with React 18, TypeScript 5.x, Tailwind CSS 3.x, Zustand 4.x in `vite.config.ts` and `package.json`
- [x] T006 [P] Configure ESLint + Prettier for TypeScript/React in `.eslintrc.cjs` and `.prettierrc`
- [x] T007 Create base directory structure: `app/Academy/Models/`, `app/Academy/Services/`, `app/Academy/Repositories/`, `app/Academy/Controllers/`, `app/Academy/Policies/`, `app/Store/Models/`, `app/Store/Services/`, `app/Store/Repositories/`, `app/Store/Controllers/`, `app/Store/Policies/`, `app/Shared/Models/`, `app/Shared/Services/`, `app/Shared/Repositories/`, `app/Shared/Controllers/`, `app/Shared/Policies/`, `app/Shared/Events/`, `app/Shared/Listeners/`
- [x] T008 [P] Download and bundle Inter font files (woff2) into `resources/fonts/inter/` per constitution §Design System
- [x] T009 [P] Download and bundle Font Awesome 6 icons locally into `resources/fonts/fontawesome/` (no CDN) per constitution §Design System
- [x] T010 Configure Laravel routing: `routes/api.php` (API group with sanctum middleware), `routes/web.php` (SPA catch-all to React), `app/Providers/RouteServiceProvider.php`
- [x] T011 Create database seeders skeleton: `database/seeders/RoleSeeder.php`, `database/seeders/AdminSeeder.php`, `database/seeders/PlanSeeder.php`, `database/seeders/CategorySeeder.php`, `database/seeders/DemoSeeder.php`
- [x] T012 [P] Create config/academy.php with tolerance defaults, enrollment rules, plan types, seniority thresholds
- [x] T013 [P] Create config/store.php with negative stock config, discount threshold, category defaults
- [x] T014 [P] Create config/cash.php with shift definitions, reconciliation rules, force-close settings

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure that MUST be complete before ANY user story can be implemented

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

### Database Migrations — Shared Domain

- [x] T015 Create migration for `people` table (id, ci unique, name, phone, whatsapp_phone, birth_date, gender, is_active, timestamps) in `database/migrations/2024_01_01_000001_create_people_table.php`
- [x] T016 [P] Create migration for `users` table (id, person_id FK→people, email unique, password, role enum [admin,receptionist,professor_with_access,attendance_only], is_active, can_login, can_force_close_cash, can_approve_discounts, timestamps) in `database/migrations/2024_01_01_000002_create_users_table.php`
- [x] T017 [P] Create migration for `employees` table (id, person_id FK→people, user_id FK→users nullable, attendance_required, salary_type enum [hourly_professor,fixed_staff], payment_basis, hourly_rate, fixed_salary, attendance_policy enum [flexible,strict,no_deduction], hire_date, is_active, timestamps) in `database/migrations/2024_01_01_000003_create_employees_table.php`
- [x] T018 [P] Create migration for `cards` table (id, person_id FK→people, barcode unique, barcode_type enum [code128,qr], is_active, issued_at, timestamps) in `database/migrations/2024_01_01_000004_create_cards_table.php`
- [x] T019 [P] Create migration for `cash_sessions` table (id, user_id FK→users, shift enum [morning,afternoon,evening], opening_amount, closing_amount nullable, status enum [open,closed,force_closed], opened_at, closed_at nullable, expected_amount nullable, discrepancy_amount nullable, discrepancy_justification nullable, force_close_notes nullable, timestamps) in `database/migrations/2024_01_01_000005_create_cash_sessions_table.php`
- [x] T020 [P] Create migration for `cash_movements` table (id, cash_session_id FK→cash_sessions, type enum [income,outcome], module enum [academy,store,payroll], amount, description, reference_type nullable, reference_id nullable, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000006_create_cash_movements_table.php`
- [x] T021 [P] Create migration for `staff_attendance` table (id, employee_id FK→employees, date, entry_time, exit_time nullable, status enum [inside,completed,paused], pause_start nullable, pause_end nullable, total_pause_minutes default 0, raw_hours nullable, payable_hours nullable, late_minutes default 0, policy_applied nullable, method enum [barcode,manual], registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000007_create_staff_attendance_table.php`
- [x] T022 [P] Create migration for `student_attendance` table (id, student_id FK→students, date, entry_time, schedule_start_time nullable, schedule_end_time nullable, tolerance_minutes nullable, minutes_late default 0, is_within_window, method enum [barcode,manual], registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000008_create_student_attendance_table.php`
- [x] T023 [P] Create migration for `teacher_schedules` table (id, employee_id FK→employees, day_of_week, start_time, end_time, group_id FK→academic_groups nullable, timestamps) in `database/migrations/2024_01_01_000009_create_teacher_schedules_table.php`
- [x] T024 [P] Create migration for `reminder_messages` table (id, type enum [payment_due,birthday,expiration,custom], name, message_template text, is_active, timestamps) in `database/migrations/2024_01_01_000010_create_reminder_messages_table.php`
- [x] T025 [P] Create migration for `settings` table (id, `key` unique, value text, `group`, description nullable, timestamps) in `database/migrations/2024_01_01_000011_create_settings_table.php`

### Database Migrations — Academy Domain

- [x] T026 [P] Create migration for `students` table (id, person_id FK→people, tutor_person_id FK→people nullable, tutor_name nullable, tutor_phone nullable, enrollment_date, is_active, timestamps) in `database/migrations/2024_01_01_000012_create_students_table.php`
- [x] T027 [P] Create migration for `academic_plans` table (id, name, type enum [monthly,quarterly,annual,custom], subtype nullable, price decimal, duration_days, description nullable, is_active, timestamps) in `database/migrations/2024_01_01_000013_create_academic_plans_table.php`
- [x] T028 [P] Create migration for `academic_groups` table (id, name, professor_id FK→employees nullable, capacity, enrolled_count default 0, start_time, end_time, days_of_week json, tolerance_minutes default 15, is_active, timestamps) in `database/migrations/2024_01_01_000014_create_academic_groups_table.php`
- [x] T029 [P] Create migration for `academic_enrollments` table (id, student_id FK→students, group_id FK→academic_groups, plan_id FK→academic_plans, start_date, end_date, price_paid decimal, status enum [active,frozen,transferred,cancelled,expired], timestamps) in `database/migrations/2024_01_01_000015_create_academic_enrollments_table.php`
- [x] T030 [P] Create migration for `academic_freezes` table (id, enrollment_id FK→academic_enrollments, start_date, end_date nullable, reason text, is_retroactive boolean, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000016_create_academic_freezes_table.php`
- [x] T031 [P] Create migration for `academic_payments` table (id, student_id FK→students, enrollment_id FK→academic_enrollments nullable, cash_session_id FK→cash_sessions nullable, amount decimal, original_amount decimal, discount_amount decimal default 0, payment_method enum [cash,card,transfer,other], promotion_id FK→academic_promotions nullable, receipt_number unique, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000017_create_academic_payments_table.php`
- [x] T032 [P] Create migration for `academic_promotions` table (id, name, code nullable unique, type enum [percentage,fixed], value decimal, applies_to enum [enrollment,payment,all], valid_from date, valid_until date, max_uses nullable, current_uses default 0, seniority_months nullable, conditions json nullable, is_active, timestamps) in `database/migrations/2024_01_01_000018_create_academic_promotions_table.php`
- [x] T033 [P] Create migration for `credit_adjustments` table (id, student_id FK→students, amount decimal, reason text, applied_to_payment_id FK→academic_payments nullable, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000019_create_credit_adjustments_table.php`

### Database Migrations — Store Domain

- [x] T034 [P] Create migration for `store_categories` table (id, name unique, description nullable, sort_order default 0, is_active default true, timestamps) in `database/migrations/2024_01_01_000020_create_store_categories_table.php`
- [x] T035 [P] Create migration for `store_products` table (id, code unique, name, category_id FK→store_categories, description nullable, sale_price decimal, cost_price decimal, stock default 0, minimum_stock default 0, image_url nullable, has_variants boolean default false, is_active, timestamps) in `database/migrations/2024_01_01_000021_create_store_products_table.php`
- [x] T036 [P] Create migration for `store_product_variants` table (id, product_id FK→store_products, sku unique, name, attributes json nullable, sale_price decimal, cost_price decimal, stock default 0, minimum_stock default 0, is_active, timestamps) in `database/migrations/2024_01_01_000022_create_store_product_variants_table.php`
- [x] T037 [P] Create migration for `store_sales` table (id, cash_session_id FK→cash_sessions, ticket_number unique, subtotal decimal, discount_amount decimal default 0, discount_percent decimal default 0, total decimal, payment_method enum [cash,card,transfer,other], registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000023_create_store_sales_table.php`
- [x] T038 [P] Create migration for `store_sale_items` table (id, sale_id FK→store_sales, product_id FK→store_products, variant_id FK→store_product_variants nullable, quantity decimal, unit_price decimal, discount_amount decimal default 0, total decimal, timestamps) in `database/migrations/2024_01_01_000024_create_store_sale_items_table.php`
- [x] T039 [P] Create migration for `store_suppliers` table (id, name, contact_person nullable, phone nullable, email nullable, address nullable, notes nullable, is_active, timestamps) in `database/migrations/2024_01_01_000025_create_store_suppliers_table.php`
- [x] T040 [P] Create migration for `store_purchase_orders` table (id, supplier_id FK→store_suppliers, order_number unique, status enum [pending,partially_received,received,cancelled], total_amount decimal, expected_date nullable, received_at nullable, notes nullable, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000026_create_store_purchase_orders_table.php`
- [x] T041 [P] Create migration for `store_inventory_movement` table (id, product_id FK→store_products, variant_id FK→store_product_variants nullable, type enum [sale_entry,purchase_entry,adjustment_entry,manual_entry], quantity decimal, previous_stock decimal, new_stock decimal, reason text, reference_type nullable, reference_id nullable, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000027_create_store_inventory_movement_table.php`
- [x] T042 [P] Create migration for `payroll_record` table (id, employee_id FK→employees, period_start date, period_end date, raw_hours decimal, payable_hours decimal, hourly_rate_snapshot decimal nullable, fixed_salary_snapshot decimal nullable, suggested_amount decimal, paid_amount decimal, payment_method enum [cash,transfer,other] nullable, justification text nullable, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000028_create_payroll_record_table.php`
- [x] T043 [P] Create migration for `backup_log` table (id, action enum [export,import], file_name, file_size bigint nullable, notes nullable, status enum [success,failed,pending], error_message nullable, registered_by FK→users, timestamps) in `database/migrations/2024_01_01_000029_create_backup_log_table.php`

### Eloquent Models — Shared Domain

- [x] T043 [P] Create Person model with HasFactory, relationships (hasOne user/employee/student, hasMany cards,casts) in `app/Shared/Models/Person.php`
- [x] T044 [P] Create User model with HasFactory, HasRoles, relationships (belongsTo person, hasOne employee) in `app/Shared/Models/User.php`
- [x] T045 [P] Create Employee model with HasFactory, relationships (belongsTo person/user, hasMany teacherSchedules/staffAttendances, hasMany payrollRecords) in `app/Shared/Models/Employee.php`
- [x] T046 [P] Create Card model with HasFactory, relationships (belongsTo person) in `app/Shared/Models/Card.php`
- [x] T047 [P] Create CashSession model with HasFactory, relationships (belongsTo user, hasMany movements, hasMany payments via academic_payments, hasMany sales via store_sales), accessors for isOpen in `app/Shared/Models/CashSession.php`
- [x] T048 [P] Create CashMovement model with HasFactory, relationships (belongsTo cashSession, belongsTo user, morphTo reference) in `app/Shared/Models/CashMovement.php`
- [x] T049 [P] Create StaffAttendance model with HasFactory, relationships (belongsTo employee, belongsTo registeredBy as user), casts for timestamps in `app/Shared/Models/StaffAttendance.php`
- [x] T050 [P] Create Student model with HasFactory, relationships (belongsTo person, belongsTo tutorPerson, hasMany enrollments/payments/creditAdjustments/attendances) in `app/Shared/Models/Student.php`
- [x] T051 [P] Create StudentAttendance model with HasFactory, relationships (belongsTo student, belongsTo registeredBy as user) in `app/Shared/Models/StudentAttendance.php`
- [x] T052 [P] Create TeacherSchedule model with HasFactory, relationships (belongsTo employee, belongsTo group) in `app/Shared/Models/TeacherSchedule.php`
- [x] T053 [P] Create ReminderMessage model with HasFactory in `app/Shared/Models/ReminderMessage.php`
- [x] T054 [P] Create Setting model with HasFactory, static get/set helpers in `app/Shared/Models/Setting.php`
- [x] T055 [P] Create PayrollRecord model with HasFactory, relationships (belongsTo employee, belongsTo registeredBy as user), casts for decimal fields in `app/Shared/Models/PayrollRecord.php`
- [x] T056 [P] Create BackupLog model with HasFactory, relationships (belongsTo registeredBy as user) in `app/Shared/Models/BackupLog.php`

### Eloquent Models — Academy Domain

- [x] T057 [P] Create AcademicPlan model with HasFactory, relationships (hasMany enrollments) in `app/Academy/Models/AcademicPlan.php`
- [x] T058 [P] Create AcademicGroup model with HasFactory, relationships (belongsTo professor as employee, hasMany enrollments/teacherSchedules) in `app/Academy/Models/AcademicGroup.php`
- [x] T059 [P] Create AcademicEnrollment model with HasFactory, relationships (belongsTo student/group/plan, hasMany freezes), accessor for isActive in `app/Academy/Models/AcademicEnrollment.php`
- [x] T060 [P] Create AcademicFreeze model with HasFactory, relationships (belongsTo enrollment, belongsTo registeredBy as user) in `app/Academy/Models/AcademicFreeze.php`
- [x] T061 [P] Create AcademicPayment model with HasFactory, relationships (belongsTo student/enrollment/cashSession/promotion, belongsTo registeredBy as user) in `app/Academy/Models/AcademicPayment.php`
- [x] T062 [P] Create AcademicPromotion model with HasFactory, relationships (hasMany payments), accessor for isCurrentlyValid in `app/Academy/Models/AcademicPromotion.php`
- [x] T063 [P] Create CreditAdjustment model with HasFactory, relationships (belongsTo student, belongsTo appliedToPayment, belongsTo registeredBy as user) in `app/Academy/Models/CreditAdjustment.php`

### Eloquent Models — Store Domain

- [x] T064 [P] Create StoreProduct model with HasFactory, relationships (hasMany variants/saleItems/inventoryMovements), accessor for isLowStock in `app/Store/Models/StoreProduct.php`
- [x] T065 [P] Create StoreProductVariant model with HasFactory, relationships (belongsTo product), accessor for isLowStock in `app/Store/Models/StoreProductVariant.php`
- [x] T066 [P] Create StoreSale model with HasFactory, relationships (belongsTo cashSession, belongsTo registeredBy as user, hasMany items) in `app/Store/Models/StoreSale.php`
- [x] T067 [P] Create StoreSaleItem model with HasFactory, relationships (belongsTo sale/product/variant) in `app/Store/Models/StoreSaleItem.php`
- [x] T068 [P] Create StoreSupplier model with HasFactory, relationships (hasMany purchaseOrders) in `app/Store/Models/StoreSupplier.php`
- [x] T069 [P] Create StorePurchaseOrder model with HasFactory, relationships (belongsTo supplier, belongsTo registeredBy as user, hasMany items) in `app/Store/Models/StorePurchaseOrder.php`
- [x] T070 [P] Create StoreInventoryMovement model with HasFactory, relationships (belongsTo product/variant, belongsTo registeredBy as user, morphTo reference) in `app/Store/Models/StoreInventoryMovement.php`

### Authentication & Authorization

- [x] T071 Implement Sanctum cookie-based SPA authentication controller: POST /login, POST /logout, GET /user in `app/Http/Controllers/Api/AuthController.php`
- [x] T072 Create auth middleware in `app/Http/Middleware/Authenticate.php` (Sanctum token verification, redirect unauthenticated to login)
- [x] T073 Create role-based authorization middleware in `app/Http/Middleware/CheckRole.php` (admin, receptionist, professor_with_access, attendance_only)
- [x] T074 Create policies: `app/Shared/Policies/CashPolicy.php`, `app/Shared/Policies/EmployeePolicy.php`, `app/Academy/Policies/EnrollmentPolicy.php`, `app/Academy/Policies/AttendancePolicy.php`, `app/Academy/Policies/PaymentPolicy.php`, `app/Store/Policies/ProductPolicy.php`, `app/Store/Policies/SalePolicy.php`
- [x] T075 Create database seeders: `database/seeders/RoleSeeder.php` (4 roles), `database/seeders/AdminSeeder.php` (default admin user), `database/seeders/PlanSeeder.php` (sample plans), `database/seeders/CategorySeeder.php` (sample categories), `database/seeders/DemoSeeder.php` (full demo data)

### API Routes

- [x] T076 Define complete API route structure in `routes/api.php`: auth routes (login, logout, user), academy routes, store routes, shared routes, report routes — all with middleware groups (auth:sanctum, role-based). Covers all 108 endpoints from contracts.

### Frontend Foundation

- [x] T077 [P] Create Tailwind CSS configuration with constitution design system colors (#6236FF, #DBCFFF, #FF4D4D, #36D99C, #80CFFF) and Inter font in `resources/css/app.css` and `tailwind.config.js`
- [x] T078 [P] Create main layout with sidebar (270px, #6236FF background, logo, navigation links) and header (user info, logout) in `resources/js/components/Layout.tsx`
- [x] T079 [P] Create Zustand auth store (user, token, login, logout, permissions, role checks) in `resources/js/stores/authStore.ts`
- [x] T080 [P] Create API client service with Axios, Sanctum cookie interceptor, base URL, error handling in `resources/js/services/api.ts`
- [x] T081 [P] Create comprehensive TypeScript type definitions for all entities (Person, User, Employee, Student, Card, CashSession, CashMovement, StaffAttendance, StudentAttendance, TeacherSchedule, AcademicPlan, AcademicGroup, AcademicEnrollment, AcademicFreeze, AcademicPayment, AcademicPromotion, CreditAdjustment, StoreProduct, StoreProductVariant, StoreSale, StoreSaleItem, StoreSupplier, StorePurchaseOrder, StoreInventoryMovement, PayrollRecord, BackupLog, Setting, ReminderMessage) in `resources/js/lib/types.ts`
- [x] T082 [P] Create reusable UI components: Button, Card, Modal, Toast, Spinner, Input, Select, Table, Badge in `resources/js/components/ui/`
- [x] T083 [P] Create React Router setup with protected routes, role-based route guards in `resources/js/App.tsx` and `resources/js/router.tsx`

### Barcode Listener (Global)

- [x] T084 Create useBarcodeListener hook: keydown event capture from any screen, debounce 300ms, employee > student priority per FR-023, dispatch custom events in `resources/js/hooks/useBarcodeListener.ts`
- [ ] T085 [P] Create barcode audio files (success.mp3, error.mp3) in `resources/audio/` and integrate with BarcodeListener for sound feedback in `resources/js/hooks/useBarcodeListener.ts`

### Shared Services (Phase 2 — Blocking for US3 and Others)

- [x] T086 Implement StaffAttendanceService: check-in, check-out, pause, resume, get active status, mass checkout, overtime calculation in `app/Shared/Services/StaffAttendanceService.php`
- [x] T087 Implement StaffAttendanceController: POST /staff-attendance/check-in, POST /staff-attendance/check-out, POST /staff-attendance/pause, POST /staff-attendance/resume, GET /staff-attendance, GET /staff-attendance/status/{employee_id}, POST /attendance/mass-checkout, POST /access/validate in `app/Http/Controllers/Api/StaffAttendanceController.php`
- [x] T088 Implement EmployeeService: CRUD, search by name/CI, assign roles, update permissions in `app/Shared/Services/EmployeeService.php`
- [x] T089 Implement EmployeeController: GET /employees, POST /employees, GET /employees/{id}, PUT /employees/{id}, PUT /employees/{id}/permissions in `app/Http/Controllers/Api/EmployeeController.php`
- [x] T090 Implement ProfileService: get profile, update profile, change password, get personal attendance, get personal schedules in `app/Shared/Services/ProfileService.php`
- [x] T091 Implement ProfileController: GET /profile, PUT /profile, POST /profile/change-password, GET /profile/attendance, GET /profile/schedules in `app/Http/Controllers/Api/ProfileController.php`
- [x] T092 Implement ReminderMessageService: CRUD, template management, overdue detection in `app/Shared/Services/ReminderMessageService.php`
- [x] T093 Implement ReminderMessageController: GET /reminder-messages, POST /reminder-messages, PUT /reminder-messages/{id}, DELETE /reminder-messages/{id}, GET /reminder-messages/overdue in `app/Http/Controllers/Api/ReminderMessageController.php`
- [x] T094 Implement SettingService: get all settings by group, update settings in `app/Shared/Services/SettingService.php`
- [x] T095 Implement SettingController: GET /settings, PUT /settings in `app/Http/Controllers/Api/SettingController.php`

**Checkpoint**: Foundation ready — all migrations, models, auth, routes, shared services, and frontend shell complete. User story implementation can now begin.

---

## Phase 3: User Story 1 — Apertura y Gestión de Caja por Turno (Priority: P1) 🎯 MVP

**Goal**: Receptionist can open cash session, register payments and sales during shift, close with automatic reconciliation

**Independent Test**: Open cash, register an academy payment and a store sale, close cash with reconciliation, verify history shows income by module correctly

**Backend endpoints covered**: POST /cash/open, POST /cash/close, POST /cash/force-close, GET /cash/sessions, GET /cash/sessions/{id}, POST /cash-sessions/{id}/movements

### Backend Implementation

- [x] T096 [US1] Implement CashService: open session (validate no open session exists), close session (calculate expected from movements, compute discrepancy), force-close (admin override with notes), getMovements (by module), calculateExpected in `app/Shared/Services/CashService.php`
- [x] T097 [US1] Implement CashController: POST /cash/open, POST /cash/close, POST /cash/force-close, GET /cash/sessions, GET /cash/sessions/{id}, POST /cash-sessions/{id}/movements in `app/Http/Controllers/Api/CashController.php`
- [x] T098 [US1] Add CashSessionActive middleware: block payments/sales when no open session (FR-017) in `app/Http/Middleware/CashSessionActive.php`
- [x] T099 [US1] Implement ReceiptService: receipt number generation (REC-YYYYMMDD-NNN format, FR-046), ticket number generation (TKT-YYYYMMDD-NNN format) in `app/Shared/Services/ReceiptService.php`
- [x] T100 [US1] Implement CashPolicy: operator-only close, can_force_close_cash override, admin can view all sessions in `app/Shared/Policies/CashPolicy.php`

### Frontend Implementation

- [x] T101 [US1] Create Zustand cash store: currentSession, movements, open/close actions, refreshSession in `resources/js/stores/cashStore.ts`
- [x] T102 [US1] Create CashSession page: opening amount input, shift selection, close with reconciliation display, force_close_notes textarea, session history list in `resources/js/pages/CashSession.tsx`
- [x] T103 [US1] Add cash session status indicator to main layout: open/closed badge, current shift, operator name in `resources/js/components/Layout.tsx`
- [x] T104 [US1] Create API client functions for cash endpoints in `resources/js/services/api.ts` (extend with cashOpen, cashClose, cashForceClose, getCashSessions, getCashSession, getCashMovements, addCashMovement)

**Checkpoint**: Cash open/close cycle functional. Payments and sales can be registered against an open session.

---

## Phase 4: User Story 2 — Inscripción de Alumno con Tarjeta (Priority: P1)

**Goal**: Receptionist enrolls new student through 4-step wizard, generates barcode card

**Independent Test**: Enroll a complete student through wizard, verify enrollment is active, card has valid barcode, student can scan card at reception

**Backend endpoints covered**: GET /students, POST /students, GET /students/{id}, POST /enrollments/{id}/freeze, POST /enrollments/{id}/unfreeze, POST /enrollments/{id}/transfer, GET /cards/{person_id}, POST /cards/reprint, GET /plans, POST /plans, PUT /plans/{id}, DELETE /plans/{id}, GET /schedules, POST /schedules

### Backend Implementation

- [x] T105 [US2] Implement StudentService: CRUD, search by name/CI/phone (FR-047), get student with enrollments and payments summary in `app/Academy/Services/StudentService.php`
- [x] T106 [US2] Implement StudentRepository: query building for students with eager loading, search filters, pagination in `app/Academy/Repositories/StudentRepository.php`
- [x] T107 [US2] Implement StudentController: GET /students, POST /students, GET /students/{id} in `app/Academy/Controllers/StudentController.php`
- [x] T108 [US2] Implement EnrollmentService: 4-step enrollment wizard logic, freeze (FR-011), unfreeze (recalculate end_date), transfer (validate capacity, update group), validate no overlap (FR-010) in `app/Academy/Services/EnrollmentService.php`
- [x] T109 [US2] Implement EnrollmentController: POST /enrollments/{id}/freeze, POST /enrollments/{id}/unfreeze, POST /enrollments/{id}/transfer in `app/Academy/Controllers/EnrollmentController.php`
- [x] T110 [US2] Implement PlanService: CRUD for academic plans, validate type/price/duration in `app/Academy/Services/PlanService.php`
- [x] T111 [US2] Implement PlanController: GET /plans, POST /plans, PUT /plans/{id}, DELETE /plans/{id} in `app/Academy/Controllers/PlanController.php`
- [x] T112 [US2] Implement GroupService: CRUD, capacity validation, schedule overlap check, enrolled_count management in `app/Academy/Services/GroupService.php`
- [x] T113 [US2] Implement CardService: generate barcode from CI or unique ACAD-XXXXXX code, collision handling, reprint with same barcode in `app/Shared/Services/CardService.php`
- [x] T114 [US2] Implement CardController: GET /cards/{person_id}, POST /cards/reprint in `app/Http/Controllers/Api/CardController.php`
- [x] T115 [US2] Implement CardPdfService: DomPDF card generation with barcode image, student data, layout per constitution in `app/Shared/Services/CardPdfService.php`
- [x] T116 [US2] Implement EnrollmentPolicy: check permissions for enrollment operations in `app/Academy/Policies/EnrollmentPolicy.php`

### Frontend Implementation

- [x] T117 [US2] Create enrollment wizard page: 4 steps (person data, plan/group selection with capacity check, payment, card print) with step navigation in `resources/js/pages/Enrollment.tsx`
- [x] T118 [US2] Create student list/search page: search by name/CI/phone, filter by status, pagination per FR-044, quick actions (view, freeze, transfer) in `resources/js/pages/Students.tsx`
- [x] T119 [US2] Create student detail page: enrollments list, payment history, attendance summary, credit balance, card management in `resources/js/pages/StudentDetail.tsx`
- [x] T120 [US2] Create Zustand students store: students list, search, current student, enrollment actions in `resources/js/stores/studentsStore.ts`
- [x] T121 [US2] Create API client functions for student/enrollment/plan/card endpoints in `resources/js/services/api.ts` (extend with students CRUD, enrollments, plans, cards)

**Checkpoint**: Student enrollment wizard functional. Students can be enrolled, cards generated, groups managed.

---

## Phase 5: User Story 3 — Control de Asistencia por Escaneo de CI (Priority: P1)

**Goal**: All users (students and employees) register attendance via barcode scan with automatic validation

**Independent Test**: Scan student card within schedule, verify entry recorded; scan employee card, verify entry/exit with hours calculation; scan outside schedule, verify rejection with notification

**Backend endpoints covered**: POST /attendance/scan, POST /attendance/bulk-close, GET /attendance/report, POST /staff-attendance/check-in (manual), POST /staff-attendance/check-out (manual), POST /staff-attendance/pause, POST /staff-attendance/resume, GET /staff-attendance, GET /staff-attendance/status/{employee_id}, POST /attendance/mass-checkout, POST /access/validate

### Backend Implementation

- [x] T122 [US3] Implement AttendanceService: processScan dispatch (employee > student priority per FR-023), student schedule validation (FR-003), entry/exit toggle, manual registration with audit trail (registered_by, method='manual') in `app/Shared/Services/AttendanceService.php`
- [x] T123 [US3] Implement StudentAttendanceService: entry with schedule window validation, duplicate prevention (FR-004), minutes_late calculation, retention alert trigger (3 consecutive absences, FR-005) in `app/Academy/Services/StudentAttendanceService.php`
- [x] T124 [US3] Implement AttendanceController: POST /attendance/scan (barcode-based, dispatches to student or employee), POST /attendance/bulk-close (close all open student attendances for day), GET /attendance/report (date range, filters) in `app/Http/Controllers/Api/AttendanceController.php`
- [x] T125 [US3] Implement AttendancePolicy: check permissions for attendance operations in `app/Academy/Policies/AttendancePolicy.php`

### Frontend Implementation

- [x] T126 [US3] Create Zustand attendance store: recentScans, notifications, activeAttendances in `resources/js/stores/attendanceStore.ts`
- [x] T127 [US3] Create AttendanceToast component: success/error sounds, visual feedback <100ms, scan result display with student/employee name and status in `resources/js/components/AttendanceToast.tsx`
- [x] T128 [US3] Integrate BarcodeListener with AttendanceService: global scan handler, employee > student routing, toast notification dispatch in `resources/js/hooks/useBarcodeListener.ts` (extend)
- [x] T129 [US3] Create attendance report page: date range selector, student/employee filter, export to Excel in `resources/js/pages/AttendanceReport.tsx`
- [x] T130 [US3] Create API client functions for attendance endpoints in `resources/js/services/api.ts` (extend with attendanceScan, attendanceBulkClose, attendanceReport)

**Checkpoint**: Barcode scanning functional from any screen. Student and employee attendance recorded with proper validation.

---

## Phase 6: User Story 4 — Gestión de Productos e Inventario (Priority: P2)

**Goal**: Product catalog with variants, stock management, purchase orders, low-stock alerts

**Independent Test**: Create product with variants, register stock entry via purchase order, verify stock updated, verify low-stock alert generated

**Backend endpoints covered**: GET /products, POST /products, PUT /products/{id}, DELETE /products/{id}, POST /products/{id}/variants, POST /products/{id}/stock/adjust, GET /suppliers, POST /suppliers, GET /suppliers/{id}, POST /purchase-orders, PUT /purchase-orders/{id}/receive, GET /purchase-orders, PUT /purchase-orders/{id}/cancel, GET /inventory/movements, GET /categories, POST /categories, PUT /categories/{id}, DELETE /categories/{id}

### Backend Implementation

- [x] T131 [US4] Implement ProductService: CRUD, variant management, stock adjust (with inventory movement creation), low-stock detection (FR-014) in `app/Store/Services/ProductService.php`
- [x] T132 [US4] Implement ProductRepository: query building for products with variants, stock filters, category filters, search in `app/Store/Repositories/ProductRepository.php`
- [x] T133 [US4] Implement ProductController: GET /products, POST /products, PUT /products/{id}, DELETE /products/{id}, POST /products/{id}/variants, POST /products/{id}/stock/adjust in `app/Store/Controllers/ProductController.php`
- [x] T134 [US4] Implement InventoryService: stock movements logging, purchase order receipt (update stock, create movements), negative stock config (FR-013), inventory turnover calculation in `app/Store/Services/InventoryService.php`
- [x] T135 [US4] Implement InventoryController: GET /inventory/movements in `app/Store/Controllers/InventoryController.php`
- [x] T136 [US4] Implement SupplierService: CRUD suppliers in `app/Store/Services/SupplierService.php`
- [x] T137 [US4] Implement SupplierController: GET /suppliers, POST /suppliers, GET /suppliers/{id} in `app/Store/Controllers/SupplierController.php`
- [x] T138 [US4] Implement PurchaseOrderService: create PO, receive (update stock per item, create inventory movements, update PO status), cancel (status transition FR-015) in `app/Store/Services/PurchaseOrderService.php`
- [x] T139 [US4] Implement PurchaseOrderController: POST /purchase-orders, PUT /purchase-orders/{id}/receive, GET /purchase-orders, PUT /purchase-orders/{id}/cancel in `app/Store/Controllers/PurchaseOrderController.php`
- [x] T140 [US4] Implement CategoryService: CRUD categories, validate no products before delete in `app/Store/Services/CategoryService.php`
- [x] T141 [US4] Implement CategoryController: GET /categories, POST /categories, PUT /categories/{id}, DELETE /categories/{id} in `app/Store/Controllers/CategoryController.php`
- [x] T142 [US4] Implement ProductPolicy: check permissions for product operations in `app/Store/Policies/ProductPolicy.php`
- [x] T143 [US4] Implement low-stock alert event: dispatch when stock ≤ minimum_stock, trigger in-app toast in `app/Shared/Events/LowStockDetected.php` and `app/Shared/Listeners/NotifyLowStock.php`

### Frontend Implementation

- [x] T144 [US4] Create product catalog page: list with search/filter by category, create/edit modal, variant management, stock display, low-stock badge in `resources/js/pages/Products.tsx`
- [x] T145 [US4] Create purchase order page: list, create form with supplier selection and item entries, receive/cancel actions, status tracking in `resources/js/pages/PurchaseOrders.tsx`
- [x] T146 [US4] Create category management page: list, create/edit/delete with validation in `resources/js/pages/Categories.tsx`
- [x] T147 [US4] Create Zustand products store: products list, categories, suppliers, stock alerts in `resources/js/stores/productsStore.ts`
- [x] T148 [US4] Create API client functions for product/supplier/purchase-order/category/inventory endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Product catalog, inventory, and purchase orders functional. Stock alerts working.

---

## Phase 7: User Story 5 — Pago de Mensualidad de Alumno (Priority: P2)

**Goal**: Register student payments during open cash session, apply promotions, generate PDF receipt

**Independent Test**: Register a student payment, apply a promotion, verify receipt shows original price, promotion applied and final total; verify student balance updated

**Backend endpoints covered**: POST /payments, GET /payments/{id}/receipt, GET /payments, GET /students/{id}/payments, POST /payments/{id}/apply-promotion, GET /payments/overdue, GET /credit-adjustments, POST /credit-adjustments, GET /students/{id}/credit-balance

### Backend Implementation

- [x] T149 [US5] Implement PaymentService: register payment (validate open cash session, create cash movement, generate receipt number REC-YYYYMMDD-NNN), apply promotion (validate eligibility, update amounts), link to enrollment, overdue detection in `app/Academy/Services/PaymentService.php`
- [x] T150 [US5] Implement PaymentRepository: query payments with filters (student, date range, status), overdue payments query in `app/Academy/Repositories/PaymentRepository.php`
- [x] T151 [US5] Implement PaymentController: POST /payments, GET /payments, GET /payments/{id}/receipt (PDF), GET /students/{id}/payments, POST /payments/{id}/apply-promotion, GET /payments/overdue in `app/Academy/Controllers/PaymentController.php`
- [x] T152 [US5] Implement seniority calculation (FR-008: months since first enrollment, display at payment time) in `app/Academy/Services/StudentService.php` (extend)
- [x] T153 [US5] Implement CreditAdjustmentService: register adjustment (Admin only, mandatory justification), apply to student balance, calculate credit balance in `app/Academy/Services/CreditAdjustmentService.php`
- [x] T154 [US5] Implement CreditAdjustmentController: GET /credit-adjustments, POST /credit-adjustments, GET /students/{id}/credit-balance in `app/Academy/Controllers/CreditAdjustmentController.php`
- [x] T155 [US5] Implement ReceiptPdfService: DomPDF receipt generation (REC-YYYYMMDD-NNN, student data, payment details, promotion applied, original/final amounts) in `app/Shared/Services/ReceiptPdfService.php`
- [x] T156 [US5] Integrate PaymentService with CashService: payment creates income cash movement linked to active session in `app/Shared/Services/CashService.php` (extend)
- [x] T157 [US5] Implement PaymentPolicy: check permissions for payment operations in `app/Academy/Policies/PaymentPolicy.php`

### Frontend Implementation

- [x] T158 [US5] Create payment registration page: student search, amount input, promotion dropdown (filtered by seniority), credit display/balance, receipt PDF download button in `resources/js/pages/Payments.tsx`
- [x] T159 [US5] Create payment history page for student: list with date range filter, receipt download, status indicators in `resources/js/pages/StudentPayments.tsx`
- [x] T160 [US5] Create credit adjustment page: form with amount, reason (mandatory), student search, history list in `resources/js/pages/CreditAdjustments.tsx`
- [x] T161 [US5] Create Zustand payments store: payments list, current payment, credit balance, overdue list in `resources/js/stores/paymentsStore.ts`
- [x] T162 [US5] Create API client functions for payment/credit endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Payment processing functional with promotions, credits, and PDF receipts.

---

## Phase 8: User Story 6 — Gestión de Horarios Variables de Personal (Priority: P2)

**Goal**: Configure variable employee schedules with blocks, calculate shifts with pause/resume logic

**Independent Test**: Configure schedule blocks for a professor, verify system calculates continuous shifts with pauses correctly, verify policies apply correctly

**Backend endpoints covered**: GET /schedules, POST /schedules, GET /employees/{id}/schedules, POST /employees/{id}/schedules, PUT /employees/{id}/schedules/{schedule_id}, DELETE /employees/{id}/schedules/{schedule_id}, POST /expenses, GET /expenses (academy)

### Backend Implementation

- [ ] T163 [US6] Implement ScheduleService: CRUD schedule blocks, validate no overlaps per employee, calculate continuous shifts with ≤30min gap rule (FR-024), get schedules by employee in `app/Shared/Services/ScheduleService.php`
- [ ] T164 [US6] Implement ScheduleController: GET /schedules, POST /schedules, GET /employees/{id}/schedules, POST /employees/{id}/schedules, PUT /employees/{id}/schedules/{schedule_id}, DELETE /employees/{id}/schedules/{schedule_id} in `app/Academy/Controllers/ScheduleController.php`
- [ ] T165 [US6] Update payable hours calculation with policy rules (hourly_professor: deduct late_minutes/60, fixed_staff: no deduction, FR-025) in `app/Shared/Services/StaffAttendanceService.php` (extend T086)
- [ ] T166 [US6] Implement AcademyExpenseService: CRUD expenses, categorize, link to cash session in `app/Academy/Services/ExpenseService.php`
- [ ] T167 [US6] Implement AcademyExpenseController: POST /expenses, GET /expenses (academy module) in `app/Academy/Controllers/ExpenseController.php`

### Frontend Implementation

- [ ] T168 [US6] Create schedule configuration page: employee selector, weekly block editor (form-based with day/time inputs), create/edit/delete blocks, conflict warnings in `resources/js/pages/Schedules.tsx`
- [ ] T169 [US6] Create API client functions for schedule/expense endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Variable schedules configured. Payroll calculation uses correct policy.

---

## Phase 9: User Story 7 — Liquidación Manual de Pago a Personal (Priority: P2)

**Goal**: Admin registers manual payroll payments with suggested amount calculation and audit snapshot

**Independent Test**: Register a payroll payment to a professor, verify suggested amount calculated correctly, verify snapshot preserves employee config at payment time

**Backend endpoints covered**: GET /payroll, GET /payroll/employee/{id}/period, POST /payroll, GET /payroll/history

### Backend Implementation

- [ ] T170 [US7] Implement PayrollService: calculateSuggested (hourly: payable_hours × hourly_rate, fixed: fixed_salary/4 weeks), registerPayment with snapshot (preserve hourly_rate/fixed_salary at payment time), getHistory with period filters in `app/Shared/Services/PayrollService.php`
- [ ] T171 [US7] Implement PayrollController: GET /payroll (list), GET /payroll/employee/{id}/period (calculate suggested for period), POST /payroll (register payment), GET /payroll/history in `app/Http/Controllers/Api/PayrollController.php`

### Frontend Implementation

- [ ] T172 [US7] Create payroll page: employee selector, period range (start/end dates), hours display (raw/payable), suggested vs actual amount input, justification field, payment history table in `resources/js/pages/Payroll.tsx`
- [ ] T173 [US7] Create payroll PDF report service: employee data, hours breakdown, payment details in `app/Shared/Services/PayrollPdfService.php`
- [ ] T174 [US7] Create Zustand payroll store: payroll list, current period, employee periods in `resources/js/stores/payrollStore.ts`
- [ ] T175 [US7] Create API client functions for payroll endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Payroll processing functional with audit trail and snapshots.

---

## Phase 10: User Story 8 — Dashboard Ejecutivo Consolidado (Priority: P2)

**Goal**: Consolidated read-only KPIs from both Academy and Store modules

**Independent Test**: Open dashboard, verify all widgets show correct data from both modules, verify WhatsApp buttons open with correct message

**Backend endpoints covered**: GET /dashboard, POST /dashboard/whatsapp, GET /dashboard/birthdays, GET /dashboard/expirations, GET /employees (list for dashboard), GET /employees/{id}

### Backend Implementation

- [ ] T176 [US8] Implement DashboardService: getKPIs (active students, attendance rate, low stock count, arrears total, cash discrepancy count, active inside count), getBirthdays (next 7 days), getExpirations (next 7 days), getLowStockProducts, getCashDiscrepancies, getActiveInside in `app/Shared/Services/DashboardService.php`
- [ ] T177 [US8] Implement DashboardController: GET /dashboard (all KPIs), POST /dashboard/whatsapp (generate wa.me link with template), GET /dashboard/birthdays, GET /dashboard/expirations in `app/Http/Controllers/Api/DashboardController.php`
- [ ] T178 [US8] Implement WhatsApp service: wa.me link generation with configurable message templates, placeholder substitution ({name}, {group}, {days_remaining}, {amount}, {age}, {tutor_name}, {business_name}, FR-036) in `app/Shared/Services/WhatsAppService.php`

### Frontend Implementation

- [ ] T179 [US8] Create dashboard page with widgets: active students count, attendance rate ring, low stock alerts list, arrears summary, cash sessions today, birthdays with WhatsApp button, expirations with WhatsApp button, active inside count, cash discrepancies in `resources/js/pages/Dashboard.tsx`
- [ ] T180 [US8] Create WhatsApp integration service: open wa.me with pre-filled message, template rendering with placeholders in `resources/js/services/whatsapp.ts`
- [ ] T181 [US8] Create settings page: WhatsApp templates editor with placeholder preview, system configuration (tolerance minutes, discount thresholds, etc.) in `resources/js/pages/Settings.tsx`
- [ ] T182 [US8] Add loading spinners and cached data display for all dashboard widgets (FR-032a) in `resources/js/pages/Dashboard.tsx`
- [ ] T183 [US8] Create Zustand dashboard store: KPIs, birthdays, expirations, settings in `resources/js/stores/dashboardStore.ts`
- [ ] T184 [US8] Create API client functions for dashboard/settings endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Dashboard fully functional with all widgets, WhatsApp integration, and settings.

---

## Phase 11: User Story 9 — Gestión de Promociones Manuales (Priority: P3)

**Goal**: Admin configures event-based promotions, receptionist applies manually at payment time

**Independent Test**: Create a promotion with seniority condition, verify it only appears in dropdown for students meeting the condition, verify usage is tracked and limit is respected

**Backend endpoints covered**: GET /promotions, POST /promotions, PUT /promotions/{id}, DELETE /promotions/{id}

### Backend Implementation

- [ ] T185 [US9] Implement PromotionService: CRUD, validate conditions (seniority_months, enrollment status), check usage limits (max_uses), auto-deactivate at limit, filter eligible promotions for student in `app/Academy/Services/PromotionService.php`
- [ ] T186 [US9] Implement PromotionController: GET /promotions, POST /promotions, PUT /promotions/{id}, DELETE /promotions/{id} in `app/Academy/Controllers/PromotionController.php`
- [ ] T187 [US9] Implement discount authorization workflow: FR-016 can_approve_discounts permission check, global threshold from settings for store discounts in `app/Store/Services/SaleService.php` and `app/Academy/Services/PaymentService.php` (extend)

### Frontend Implementation

- [ ] T188 [US9] Create promotions management page: list, create/edit form with type/value/conditions/validity, activate/deactivate toggle, usage counter in `resources/js/pages/Promotions.tsx`
- [ ] T189 [US9] Integrate promotion dropdown in Payments.tsx: filter active promotions by student seniority (FR-008), show discount preview before apply in `resources/js/pages/Payments.tsx` (extend T158)
- [ ] T190 [US9] Create Zustand promotions store: promotions list, eligible promotions for student in `resources/js/stores/promotionsStore.ts`
- [ ] T191 [US9] Create API client functions for promotion endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Promotions configurable and applicable at payment/POS time with authorization rules.

---

## Phase 12: User Story 10 — Backup y Restauración Manual (Priority: P3)

**Goal**: Admin can export and import database backups with operation logging

**Independent Test**: Export a backup, verify ZIP contains complete SQL dump, import backup into clean database, verify all data restored correctly

**Backend endpoints covered**: POST /backup/export, POST /backup/import, GET /backup/logs

### Backend Implementation

- [ ] T192 [US10] Implement BackupService: export (mysqldump via Process, create ZIP, log to backup_logs), import (restore via Process, validate file, log), getLogs with pagination in `app/Shared/Services/BackupService.php`
- [ ] T193 [US10] Implement BackupController: POST /backup/export, POST /backup/import (multipart file upload), GET /backup/logs in `app/Http/Controllers/Api/BackupController.php`
- [ ] T194 [US10] Create Artisan commands: `app:backup:export` (CLI export), `app:backup:import {file}` (CLI import) in `app/Console/Commands/BackupExportCommand.php` and `app/Console/Commands/BackupImportCommand.php`
- [ ] T195 [US10] Create reset-demo command: clean attendance/payments/sales, keep students/products/config in `app/Console/Commands/ResetDemoCommand.php`

### Frontend Implementation

- [ ] T196 [US10] Create backup management page: export button (download ZIP), import with file upload + progress, operation history table with status/error in `resources/js/pages/Backup.tsx`
- [ ] T197 [US10] Create API client functions for backup endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: Backup export/import functional with logging and CLI commands.

---

## Phase 13: POS Terminal — Sales & Cashier UI (Priority: P1 — Core Store Module)

**Goal**: Complete POS terminal for product sales with barcode scanning, stock validation, receipt generation

**Independent Test**: Open POS, scan product, process sale with payment, verify stock decremented, receipt generated, linked to cash session

**Backend endpoints covered**: POST /sales, GET /sales/{id}/ticket, GET /sales, POST /expenses (store), GET /expenses (store)

### Backend Implementation

- [ ] T198 Implement SaleService: create sale (validate open cash session, validate stock FR-013, decrement stock, create inventory movements, link to cash session), getTicket (format for receipt), list sales with filters in `app/Store/Services/SaleService.php`
- [ ] T199 Implement SaleController: POST /sales, GET /sales, GET /sales/{id}/ticket (PDF ticket) in `app/Store/Controllers/SaleController.php`
- [ ] T200 Implement StoreExpenseService: CRUD store expenses, categorize, link to cash session in `app/Store/Services/ExpenseService.php`
- [ ] T201 Implement StoreExpenseController: POST /expenses, GET /expenses (store module) in `app/Store/Controllers/ExpenseController.php`
- [ ] T202 Implement SalePolicy: check permissions for sale operations, discount authorization (can_approve_discounts) in `app/Store/Policies/SalePolicy.php`

### Frontend Implementation

- [ ] T203 Create POS terminal page: product search (by code/name), product barcode scan, cart with quantity/discount, payment method selection, discount authorization dialog, sale total, confirm button in `resources/js/pages/PosTerminal.tsx`
- [ ] T204 Create sale receipt Blade template: ticket format with business name, items, total, payment method, date/time in `resources/views/receipts/sale-receipt.blade.php`
- [ ] T205 Implement thermal printing service via WebUSB + ESC/POS (primary) with PDF fallback (FR-040) in `resources/js/services/printer.ts`
- [ ] T206 Create sale history page: list with date range filter, ticket download, void action in `resources/js/pages/SaleHistory.tsx`
- [ ] T207 Create Zustand POS store: cart items, current sale, payment processing in `resources/js/stores/posStore.ts`
- [ ] T208 Create API client functions for sale/expense endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: POS terminal fully functional with sales, stock management, and printing.

---

## Phase 14: Employee Attendance Management UI (Priority: P1)

**Goal**: Complete employee attendance tracking with schedule display, manual registration, mass checkout

**Independent Test**: Configure employee schedule, verify attendance records show correct status indicators, test manual registration with audit trail, test mass checkout

**Note**: Backend endpoints for this phase were implemented in Phase 2 (T086-T087). This phase adds the frontend UI.

### Frontend Implementation

- [ ] T209 Create employee attendance list page: status indicators (inside/completed/paused per FR-048), real-time refresh, employee search by name/CI/phone in `resources/js/pages/StaffAttendance.tsx`
- [ ] T210 Create manual employee attendance modal: search by name/CI/phone, check-in/check-out buttons, audit trail display (who registered, method) in `resources/js/components/ManualAttendanceModal.tsx`
- [ ] T211 Create mass checkout feature: button to close all "inside" employees at once, confirmation dialog, audit trail in `resources/js/components/MassCheckoutButton.tsx` (backend already in T087)
- [ ] T212 Create employee attendance history page: date range filter, per-employee view, hours summary, export in `resources/js/pages/StaffAttendanceHistory.tsx`
- [ ] T213 Create Zustand staff attendance store: current attendances, active statuses, history in `resources/js/stores/staffAttendanceStore.ts`

**Checkpoint**: Employee attendance management complete with all features.

---

## Phase 15: Reports & Export (Priority: P2)

**Goal**: Generate all reports with Excel and PDF export capability

**Independent Test**: Generate attendance, sales, inventory, and payroll reports, verify exports contain correct data

**Backend endpoints covered**: GET /reports/group-occupancy, GET /reports/overdue-payments, GET /reports/attendance-by-group, GET /reports/top-products, GET /reports/inventory-turnover, GET /reports/net-profit

### Backend Implementation

- [ ] T214 Implement ReportService: group-occupancy (capacity % per group), overdue-payments (students with unpaid > 30 days), attendance-by-group (attendance rate per group/date range), top-products (by revenue/quantity), inventory-turnover (stock movement frequency), net-profit (income - expenses - payroll) in `app/Shared/Services/ReportService.php`
- [ ] T215 Implement ReportController: GET /reports/group-occupancy, GET /reports/overdue-payments, GET /reports/attendance-by-group, GET /reports/top-products, GET /reports/inventory-turnover, GET /reports/net-profit in `app/Http/Controllers/Api/ReportController.php`
- [ ] T216 Implement Excel export classes using Laravel Excel: AttendanceExport, SalesExport, InventoryExport, PayrollExport, GroupOccupancyExport in `app/Shared/Exports/`
- [ ] T217 Implement PDF report generation using DomPDF for all report types in `app/Shared/Services/ReportPdfService.php`

### Frontend Implementation

- [ ] T218 Create reports page: report type selector (tabs or dropdown), date range picker, data preview table, export buttons (Excel, PDF) in `resources/js/pages/Reports.tsx`
- [ ] T219 Create Zustand reports store: report data, loading states, export actions in `resources/js/stores/reportsStore.ts`
- [ ] T220 Create API client functions for report endpoints in `resources/js/services/api.ts` (extend)

**Checkpoint**: All reports functional with Excel and PDF export.

---

## Phase 16: Polish & Cross-Cutting Concerns

**Purpose**: Improvements that affect multiple user stories

- [ ] T221 [P] Add comprehensive error handling and logging for all critical operations (cash open/close, credit adjustments, force closes, backup operations) per constitution §Manejo de Errores in `app/Shared/Services/` (all services)
- [ ] T222 [P] Implement database unreachability handling (FR-041: full-screen error, retry every 5 seconds) in `resources/js/components/DatabaseError.tsx`
- [ ] T223 [P] Implement offline sale queue (FR-042/043: complete sale locally, sync when network restored) in `resources/js/services/offlineQueue.ts`
- [ ] T224 [P] Add loading spinners to all list views and dashboard widgets (FR-032a) in `resources/js/components/ui/Spinner.tsx` and all page components
- [ ] T225 [P] Implement pagination component (configurable items per page: 15/25/50, FR-044) in `resources/js/components/ui/Pagination.tsx` and integrate into all list pages
- [ ] T226 [P] Implement session expiry (8 hours inactivity, FR-048) in `app/Http/Middleware/SessionExpiry.php`
- [ ] T227 [P] Add debounce to all search inputs and BarcodeListener (constitution §Frontend) in `resources/js/hooks/useDebounce.ts`
- [ ] T228 [P] Implement global error boundary for React in `resources/js/components/ErrorBoundary.tsx`
- [ ] T229 [P] Add responsive design adjustments for tablet/mobile in all page components
- [ ] T230 [P] Verify all ON DELETE RESTRICT constraints are enforced in all migration files
- [ ] T231 [P] Verify constitution compliance: no cross-module service calls, DB::transaction on all money/stock operations, file cache, sync queue across all services
- [ ] T232 [P] Add PHPDoc to all public methods in Services and Repositories per constitution §IX
- [ ] T233 Run quickstart.md validation scenarios (10 scenarios) to verify end-to-end functionality

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — can start immediately
- **Foundational (Phase 2)**: Depends on Setup completion — BLOCKS all user stories
- **User Stories (Phase 3-15)**: All depend on Foundational phase completion
  - US1 (Cash) can start immediately after Foundational
  - US2 (Enrollment) can start immediately after Foundational
  - US3 (Attendance) can start immediately after Foundational
  - US4 (Products) can start after Foundational (no dependency on US1-US3)
  - US5 (Payments) depends on US1 (Cash) + US2 (Enrollment)
  - US6 (Schedules) depends on US3 (Attendance)
  - US7 (Payroll) depends on US6 (Schedules)
  - US8 (Dashboard) depends on US1 + US2 + US3 + US4 (needs data from all modules)
  - US9 (Promotions) depends on US5 (Payments)
  - US10 (Backup) depends on Foundational only
  - POS Terminal depends on US4 (Products) + US1 (Cash)
  - Employee Attendance UI depends on US3 (Attendance)
  - Reports depends on US1-US8 (needs data from all modules)
- **Polish (Phase 16)**: Depends on all desired user stories being complete

### User Story Dependencies

- **US1 (Cash, P1)**: Can start after Foundational — No dependencies on other stories
- **US2 (Enrollment, P1)**: Can start after Foundational — No dependencies on other stories
- **US3 (Attendance, P1)**: Can start after Foundational — No dependencies on other stories
- **US4 (Products, P2)**: Can start after Foundational — No dependencies on other stories
- **US5 (Payments, P2)**: Depends on US1 (Cash session required for cash movements) + US2 (Enrollment required for payment linking)
- **US6 (Schedules, P2)**: Depends on US3 (Attendance service integration)
- **US7 (Payroll, P2)**: Depends on US6 (Schedule service needed for payable hours)
- **US8 (Dashboard, P2)**: Depends on US1 + US2 + US3 + US4 (data from all modules)
- **US9 (Promotions, P3)**: Depends on US5 (Payment service needed for promotion application)
- **US10 (Backup, P3)**: Can start after Foundational — No dependencies on other stories

### Within Each User Story

- Models/Migrations before Services
- Services before Controllers
- Controllers before Frontend UI
- Core implementation before integration
- Story complete before moving to next priority

### Parallel Opportunities

- All Setup tasks marked [P] (T005, T006, T008, T009, T012, T013, T014) can run in parallel
- All Foundational migration tasks (T016-T043) can run in parallel
- All Foundational model tasks (T043-T070) can run in parallel
- All Foundational frontend tasks (T077-T083) can run in parallel
- Once Foundational phase completes, US1, US2, US3, US4, and US10 can start in parallel
- US5 can start as soon as US1 and US2 are complete (even if US3/US4 are still running)
- Frontend tasks within a story can often be parallelized with backend tasks (different files)
- Phase 14 (Employee Attendance UI) and Phase 15 (Reports) can run in parallel since they affect different pages

---

## Implementation Strategy

### MVP First (US1 + US2 + US3)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL — blocks all stories)
3. Complete Phase 3: US1 (Cash) — core operational dependency for all financial transactions
4. Complete Phase 4: US2 (Enrollment) — student entry point
5. Complete Phase 5: US3 (Attendance) — most frequent operation (barcode scan)
6. **STOP and VALIDATE**: Test cash cycle, enrollment, and attendance independently
7. Deploy/demo if ready

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add US1 (Cash) → Test independently → Deploy/Demo
3. Add US2 (Enrollment) + US3 (Attendance) → Test independently → Deploy/Demo (MVP!)
4. Add US4 (Products) + POS Terminal → Test independently → Deploy/Demo
5. Add US5 (Payments) + US9 (Promotions) → Test independently → Deploy/Demo
6. Add US6 (Schedules) + US7 (Payroll) → Test independently → Deploy/Demo
7. Add US8 (Dashboard) + Reports → Test independently → Deploy/Demo
8. Add US10 (Backup) → Final delivery
9. Polish Phase → Quality assurance pass
10. Each story adds value without breaking previous stories

### Parallel Team Strategy

With multiple developers:

1. Team completes Setup + Foundational together
2. Once Foundational is done:
   - **Developer A**: US1 (Cash) → US5 (Payments) → US9 (Promotions) → US8 (Dashboard)
   - **Developer B**: US2 (Enrollment) → US3 (Attendance) → Employee Attendance UI → US6 (Schedules) → US7 (Payroll)
   - **Developer C**: US4 (Products) → POS Terminal → Reports → US10 (Backup)
   - **Developer D**: Frontend polish, shared components, integration testing
3. Stories complete and integrate independently
4. Merge and validate at each checkpoint

---

## Notes

- [P] tasks = different files, no dependencies between them
- [US?] label maps task to specific user story for traceability; omitted in Setup/Foundational/Polish phases
- Each user story should be independently completable and testable
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Constitution compliance must be verified throughout (no cross-module calls, DB::transaction on money/stock operations, file cache, sync queue)
- Total tasks: **234** (T001–T234)
- Total backend endpoints covered: **108** (all endpoints from auth.md, academy.md, shared.md, store.md)
- Total database tables: **27** (11 shared + 8 academy + 8 store)
