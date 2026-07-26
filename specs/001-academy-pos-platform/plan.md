# Implementation Plan: Sistema Unificado Academia de Natación + Tienda (POS)

**Branch**: `001-academy-pos-platform` | **Date**: 2026-07-25 | **Spec**: [spec.md](./spec.md)

**Input**: Feature specification from `/specs/001-academy-pos-platform/spec.md`

## Summary

Build a unified web platform that manages two businesses under one system: a Swimming Academy (enrollment, attendance, schedules, payroll) and a POS Store (products, inventory, sales, suppliers). Single Laravel 11 backend with React+TypeScript frontend, MariaDB database, and file cache. The system must operate 100% offline on a local network with ≤20 concurrent users. Academy and Store modules are completely separated with no shared business logic, communicating only via events or an external report service.

## Technical Context

**Language/Version**: PHP 8.3+ (with JIT), TypeScript 5.x

**Primary Dependencies**: Laravel 11, Laravel Octane (RoadRunner), React 18, Vite 5.x, Zustand 4.x, Tailwind CSS 3.x, Laravel DomPDF 2.0+, Laravel Excel 3.1+ (PhpSpreadsheet)

**Storage**: MariaDB 10.11+ (InnoDB), file (default, compatible con RoadRunner)

**Testing**: PHPUnit (Laravel default), Pest (preferred for readability)

**Target Platform**: Local network, Windows/Linux desktop, Chrome/Edge browsers only

**Project Type**: web application (backend API + SPA frontend)

**Performance Goals**: All operations <200ms average, barcode scan-to-notification <100ms, 20 concurrent users without degradation

**Constraints**: 100% offline (all assets bundled locally), single-tenant, one physical location, USB barcode scanners (HID), USB thermal printers (ESC/POS)

**Scale/Scope**: 27+ database tables, 10 major screens (Dashboard, Attendance, Cash, Enrollment, Schedules, Payments, Payroll, Store POS, Inventory, Settings), 4 fixed roles, 48 functional requirements

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Status | Notes |
|-----------|--------|-------|
| I. Un Sistema, Dos Negocios | ✅ PASS | Single system, Academy and Store completely separated |
| II. Modularidad Estricta | ✅ PASS | `app/Academy/` and `app/Store/` with no cross-module service calls |
| III. Patrones de Diseño | ✅ PASS | Repositories, Services, Controllers, Policies enforced |
| IV. Transacciones SQL | ✅ PASS | DB::transaction() for all money/stock operations |
| V. Velocidad Local | ✅ PASS | Octane/RoadRunner, file cache, sync queues, <200ms target |
| VI. Filosofía de Datos | ✅ PASS | One person = one record, barcode=CI, ON DELETE RESTRICT, no soft deletes |
| VII. Control de Acceso | ✅ PASS | 4 fixed roles, granular permissions, Policies |
| VIII. Experiencia de Usuario | ✅ PASS | BarcodeListener, WebUSB+ESC/POS, manual registration |
| IX. Mantenibilidad | ✅ PASS | PSR-12, ESLint+Prettier, snake_case tables, PascalCase models |
| X. Design System | ✅ PASS | Color palette, typography, layout all defined |
| XI. Business Rules R1-R18 | ✅ PASS | All 18 rules mapped to functional requirements |

**Gate Result**: PASS — no violations. Proceeding to Phase 0.

## Project Structure

### Documentation (this feature)

```text
specs/001-academy-pos-platform/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/           # Phase 1 output
└── tasks.md             # Phase 2 output (/speckit.tasks - NOT created by /speckit.plan)
```

### Source Code (repository root)

```text
app/
├── Academy/
│   ├── Models/          # AcademicPlan, AcademicGroup, AcademicEnrollment, etc.
│   ├── Services/        # EnrollmentService, AttendanceService, ScheduleService, etc.
│   ├── Repositories/    # EnrollmentRepository, AttendanceRepository, etc.
│   ├── Controllers/     # EnrollmentController, AttendanceController, etc.
│   └── Policies/        # EnrollmentPolicy, AttendancePolicy, etc.
├── Store/
│   ├── Models/          # StoreProduct, StoreSale, StoreSupplier, etc.
│   ├── Services/        # ProductService, SaleService, InventoryService, etc.
│   ├── Repositories/    # ProductRepository, SaleRepository, etc.
│   ├── Controllers/     # ProductController, SaleController, etc.
│   └── Policies/        # ProductPolicy, SalePolicy, etc.
├── Shared/
│   ├── Models/          # Person, User, Employee, Student, Card, CashSession, etc.
│   ├── Services/        # CashService, BarcodeService, BackupService, etc.
│   ├── Repositories/    # PersonRepository, CashRepository, etc.
│   ├── Controllers/     # CashController, DashboardController, SettingsController, etc.
│   ├── Policies/        # CashPolicy, UserPolicy, etc.
│   ├── Events/          # Cross-module events (PaymentReceived, SaleCompleted, etc.)
│   └── Listeners/       # Event listeners
├── Http/
│   ├── Middleware/       # Authenticate, CashSessionActive, etc.
│   └── Kernel.php
├── Console/
│   └── Commands/        # ResetDemoCommand, BackupExportCommand, BackupImportCommand
└── Providers/           # AppServiceProvider, EventServiceProvider

config/
├── academy.php          # Academy-specific config (tolerance, policies, etc.)
├── store.php            # Store-specific config (negative stock, etc.)
└── cash.php             # Cash config (shifts, reconciliation, etc.)

database/
├── migrations/          # All migration files (27+ tables)
├── seeders/             # RoleSeeder, AdminSeeder, PlanSeeder, CategorySeeder, DemoSeeder
└── factories/           # Model factories for testing

resources/
├── js/
│   ├── components/      # Shared React components
│   ├── pages/           # Page components (Dashboard, Attendance, Cash, etc.)
│   ├── stores/          # Zustand stores
│   ├── services/        # API client functions
│   ├── hooks/           # Custom React hooks (useBarcodeListener, etc.)
│   └── lib/             # Utilities, constants, types
├── css/                 # Tailwind entry + custom styles
└── fonts/               # Inter font files (woff2)

routes/
├── api.php              # API routes (Academy, Store, Shared)
└── web.php              # SPA catch-all route

tests/
├── Unit/                # Service tests
│   ├── Academy/
│   ├── Store/
│   └── Shared/
├── Feature/             # Endpoint/API tests
│   ├── Academy/
│   ├── Store/
│   └── Shared/
└── fixtures/            # Test data files
```

**Structure Decision**: Option 2 (Web application) — modular monolith with `app/Academy/`, `app/Store/`, and `app/Shared/` following the constitution's strict separation principle. Each module contains its own Models, Services, Repositories, Controllers, and Policies.

## Complexity Tracking

> No Constitution Check violations — no complexity justification needed.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| (none) | — | — |
