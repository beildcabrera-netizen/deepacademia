# Research: Sistema Unificado Academia de Natación + Tienda (POS)

**Date**: 2026-07-25 | **Branch**: `001-academy-pos-platform`

## R1: Serving React SPA from Laravel (Offline-First)

**Decision**: Blade catch-all route serving Vite-built assets from `public/build/`.

**Rationale**: Vite's `npm run build` outputs all JS/CSS to `public/build/`. Laravel's `@vite` directive resolves these from the app origin — no CDN references needed. A catch-all route in `routes/web.php` returns a Blade view with the React mount point.

**Pattern**:
- `resources/views/app.blade.php` — entry HTML with `@viteReactRefresh` and `@vite(['resources/js/app.tsx', 'resources/css/app.css'])`
- `routes/web.php` — `Route::get('/{any}')->where('any', '.*')` returns the Blade view
- All fonts/icons downloaded to `public/fonts/` and loaded via `@font-face`
- No `ASSET_URL` configured (defaults to app origin)

**Alternatives considered**:
- Inertia.js — Rejected because constitution specifies React SPA with Zustand, not server-rendered Livewire
- Separate frontend server (Vite dev server) — Only for development; production serves from Laravel

## R2: Cache Driver for Octane + RoadRunner

**Decision**: `file` cache driver (not APCu).

**Rationale**: APCu is per-process. RoadRunner uses process isolation — each PHP worker is a separate process, so APCu data is NOT shared between workers. `file` cache is shared across workers and requires no additional services.

**Key finding**: If the project later switches to Swoole, APCu becomes viable via shared Swoole tables. For RoadRunner, `file` or `database` are the correct choices.

**Alternatives considered**:
- APCu — Rejected: not shared across RoadRunner workers, data lost on worker recycle
- Redis — Rejected: adds infrastructure dependency, violates 100% offline constraint
- `database` — Viable alternative, but `file` is simpler for single-server deployment

## R3: Queue Driver Configuration

**Decision**: `sync` queue driver.

**Rationale**: With ≤20 concurrent users on a local network, synchronous job execution is sufficient. No queue infrastructure needed. Jobs execute immediately in the request cycle.

**Alternatives considered**:
- RoadRunner memory queue — Viable for future scaling, but sync is simpler for MVP
- Redis queue — Rejected: adds infrastructure dependency

## R4: Database Connection Pooling with Octane

**Decision**: Persistent PDO connections via `PDO::ATTR_PERSISTENT => true` with health check listener.

**Rationale**: Octane keeps DB connections persistent across requests — one connection per worker. With 4 workers, that's 4 persistent MariaDB connections. A `RequestReceived` listener checks connection health and reconnects if stale.

**Config**:
- `innodb_buffer_pool_size = 1GB` (for ≤20 users, keeps working dataset in RAM)
- `wait_timeout = 28800` (8 hours, prevents stale connection cleanup)
- `max_connections = 50` (workers × connections + headroom)

**Alternatives considered**:
- Connection pooling proxy (ProxySQL) — Overkill for single-server, ≤20 users

## R5: WebUSB + ESC/POS Thermal Printing

**Decision**: Custom ESC/POS builder in TypeScript with WebUSB transport, DomPDF as fallback.

**Rationale**: The project needs direct USB printer communication. WebUSB API provides browser-level access to USB devices. ESC/POS commands are simple byte sequences (text formatting, barcode rendering, paper cut).

**Pattern**:
- `usePrinter` hook manages WebUSB device connection (requestDevice, open, claimInterface)
- ESC/POS commands built as `Uint8Array` buffers (init, text, align, bold, barcode, cut)
- Auto-reconnect via stored device serial in localStorage
- PDF fallback via Laravel DomPDF when WebUSB unavailable (Firefox/Safari)

**Key finding**: Windows may require Zadig to replace `usbprint.sys` with WinUSB driver for WebUSB access.

**Alternatives considered**:
- `universal-thermal-printer` library — Viable, but adds dependency; custom builder is simpler for our needs
- Print via Electron — Rejected: constitution specifies web browser (Chrome/Edge)

## R6: React + Laravel API Architecture

**Decision**: Module-prefixed API routes with Sanctum cookie-based SPA authentication.

**Rationale**: Laravel's API routes are organized by module (`api/v1/academy/`, `api/v1/store/`, `api/v1/shared/`). Sanctum's cookie-based SPA auth provides CSRF protection and session-based auth without token management.

**Pattern**:
- API URL contract: `api/v1/{module}/{resource}`
- Single-action invokable controllers per endpoint
- FormRequest classes for validation
- Sanctum `stateful` domains configured for local network IP

**Alternatives considered**:
- Token-based auth (Sanctum tokens) — Rejected: cookie-based is simpler for SPA, no refresh logic needed
- JWT (tymon/jwt-auth) — Rejected: adds complexity, Sanctum is native to Laravel

## R7: Zustand Store Architecture

**Decision**: Domain-separated Zustand stores with TanStack Query for server state.

**Rationale**: Zustand owns only client-only state (UI, auth, preferences). TanStack Query handles all server data (fetching, caching, mutations). This prevents duplication and ensures server state is the single source of truth.

**Pattern**:
- `auth.store.ts` — user, token, login/logout (persisted to localStorage)
- `academy/ui.store.ts` — active tab, filters, modal state
- `store-module/pos.store.ts` — current cart, scan buffer
- `shared/settings.store.ts` — theme, locale, station config
- TanStack Query hooks per module (`useStudents`, `useProducts`, etc.)

**Alternatives considered**:
- Redux Toolkit — Rejected: too verbose for this scope, Zustand is lighter
- Single god store — Rejected: violates module separation, becomes unmaintainable

## R8: Barcode Scanner Input Detection

**Decision**: Global `keydown` event listener with inter-keystroke timing detection.

**Rationale**: USB barcode scanners emulate keyboard input, typing characters at ~6-10ms intervals (much faster than human typing at ~100ms+). By measuring delays between keystrokes, the system distinguishes scanner input from manual typing.

**Pattern**:
- `useBarcodeScanner` hook attaches to `document` keydown
- Buffer accumulates characters when inter-keystroke delay ≤ 50ms
- Enter/Tab key terminates the barcode (scanner sends suffix)
- `ignoreIfFocusedOn` option prevents conflicts with text inputs
- Minimum barcode length filter (default: 4 chars)

**Alternatives considered**:
- Dedicated input field focus — Rejected: constitution requires global BarcodeListener from any screen
- Serial API (WebSerial) — Viable but less widely supported than WebUSB

## R9: Repository + Service Pattern Implementation

**Decision**: Interface-based repositories bound in AppServiceProvider, services with DB::transaction().

**Rationale**: Constitution mandates Repositories for complex queries, Services for business logic, Controllers for HTTP only. This separation enables testing (mock repositories) and enforces clean architecture.

**Pattern**:
- `app/Shared/Repositories/Contracts/CashRepositoryInterface.php` — interface
- `app/Shared/Repositories/EloquentCashRepository.php` — implementation
- `app/Shared/Services/CashService.php` — business logic with `DB::transaction()`
- Bind in `AppServiceProvider::register()`: `$this->app->bind(CashRepositoryInterface::class, EloquentCashRepository::class)`

**Transaction rule**: Services wrap all money/stock operations in `DB::transaction()`. Repositories never manage transactions.

**Alternatives considered**:
- No repository layer (direct Eloquent in services) — Rejected: constitution mandates repositories
- Query builder directly — Rejected: Eloquent provides better testability and readability

## R10: Cross-Module Communication

**Decision**: Event-based communication via Laravel Events.

**Rationale**: Constitution prohibits Academy from calling Store services directly. Events provide decoupled communication: Academy fires `PaymentCompleted`, Store listens and updates reports.

**Pattern**:
- Events in `app/Shared/Events/` (shared across modules)
- Listeners in consuming module (`app/Store/Listeners/`)
- Register in `EventServiceProvider::$listen`
- Dashboard reads from both modules via dedicated read-only repositories

**Alternatives considered**:
- Shared service layer — Rejected: violates "no shared business logic" principle
- Direct model access — Rejected: violates module boundary

## R11: Error Handling Architecture

**Decision**: Layered approach: global error boundary → per-route boundary → toast notifications → Axios interceptor.

**Rationale**: Each layer catches different error scopes. Global boundary prevents full-app crashes. Per-route boundaries isolate feature failures. Toasts provide user feedback. Axios interceptor handles auth expiry globally.

**Pattern**:
- `react-error-boundary` for React component errors
- `sonner` for toast notifications
- Axios response interceptor for 401/500 handling
- Laravel exception handler returns structured JSON for all business exceptions

**Alternatives considered**:
- Single global handler — Rejected: doesn't isolate feature failures
- Modal error pages — Rejected: too disruptive for POS workflow

## R12: Offline Data Persistence

**Decision**: TanStack Query cache persistence to localStorage + Zustand persist for auth/settings.

**Rationale**: For a local network app, "offline" means the server might be temporarily unreachable (restart, network hiccup). TanStack Query's `offlineFirst` network mode serves cached data when server is unavailable. Zustand's `persist` middleware keeps auth state across page reloads.

**Pattern**:
- TanStack Query configured with `networkMode: 'offlineFirst'`, `staleTime: 5min`, `gcTime: 24h`
- Auth store persisted to localStorage via Zustand `persist` middleware
- Mutation outbox queue for pending writes (queue when server unreachable, replay when back)

**Alternatives considered**:
- Service Worker (PWA) — Overkill: local network app doesn't need full offline shell
- IndexedDB — Viable for large datasets, but localStorage is sufficient for ≤20 users
