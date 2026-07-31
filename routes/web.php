<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Core\PersonController;
use App\Http\Controllers\Core\EmployeeController;
use App\Http\Controllers\Core\StudentController;
use App\Http\Controllers\Core\CardController;
use App\Http\Controllers\Core\UserController;
use App\Http\Controllers\Core\AccessController;
use App\Http\Controllers\Core\BackupController;
use App\Http\Controllers\Core\CreditAdjustmentController;
use App\Http\Controllers\Core\CashController;
use App\Http\Controllers\Core\ReminderMessageController;
use App\Http\Controllers\Core\StaffAttendanceController;
use App\Http\Controllers\Core\PayrollController;
use App\Http\Controllers\Academy\PlanController;
use App\Http\Controllers\Academy\GroupController;
use App\Http\Controllers\Academy\EnrollmentController;
use App\Http\Controllers\Academy\PaymentController;
use App\Http\Controllers\Academy\AttendanceController;
use App\Http\Controllers\Academy\FreezeController;
use App\Http\Controllers\Academy\PromotionController;
use App\Http\Controllers\Academy\AcademyOperationalExpenseController;
use App\Http\Controllers\Store\CategoryController;
use App\Http\Controllers\Store\ProductController;
use App\Http\Controllers\Store\InventoryController;
use App\Http\Controllers\Store\SupplierController;
use App\Http\Controllers\Store\PurchaseOrderController;
use App\Http\Controllers\Store\SaleController;
use App\Http\Controllers\Store\StoreOperationalExpenseController;
use App\Http\Controllers\Reports\AcademyReportController;
use App\Http\Controllers\Reports\StoreReportController;
use App\Models\Core\CashSession;
use App\Models\Store\StoreProduct;
use App\Models\Store\StoreSale;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas Protegidas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Caja
    Route::prefix('caja')->group(function () {
        Route::get('/apertura', [CashController::class, 'mostrarApertura'])->name('caja.apertura');
        Route::post('/apertura', [CashController::class, 'abrir'])->name('caja.abrir');
        Route::get('/estado', [CashController::class, 'estado'])->name('caja.estado');
        Route::get('/historial', [CashController::class, 'historial'])->name('caja.historial');
        Route::get('/movimiento/crear', [CashController::class, 'mostrarMovimiento'])->name('caja.movimiento.crear');
        Route::post('/movimiento', [CashController::class, 'registrarMovimiento'])->name('caja.movimiento.store');
        Route::get('/discrepancias', [CashController::class, 'discrepancias'])->name('caja.discrepancias');
        Route::post('/discrepancias/{sesion}/revisar', [CashController::class, 'revisarDiscrepancia'])->name('caja.discrepancia.revisar');
        Route::get('/{sesion}/cierre', [CashController::class, 'mostrarCierre'])->name('caja.cierre');
        Route::post('/{sesion}/cierre', [CashController::class, 'cerrar'])->name('caja.cerrar');
        Route::get('/{sesion}/detalle', [CashController::class, 'detalle'])->name('caja.detalle');
    });

    // ============================================
    // MÓDULO CORE
    // ============================================
    Route::get('/personas/buscar', [PersonController::class, 'buscarJson'])->name('personas.buscar');
    Route::resource('personas', PersonController::class);
    Route::resource('empleados', EmployeeController::class);
    Route::resource('alumnos', StudentController::class);
    Route::resource('tarjetas', CardController::class);
    Route::post('/tarjetas/{tarjeta}/reimprimir', [CardController::class, 'reimprimir'])->name('tarjetas.reimprimir');
    Route::get('/perfil', [UserController::class, 'perfil'])->name('perfil');
    Route::put('/perfil', [UserController::class, 'actualizarPerfil'])->name('perfil.actualizar');
    Route::post('/creditos/{alumno}', [CreditAdjustmentController::class, 'store'])->name('creditos.store');

    // ============================================
    // API: BarcodeListener
    // ============================================
    Route::post('/api/access/validate', [AccessController::class, 'validar'])->name('api.access.validate');

    // ============================================
    // MÓDULO ACADEMY
    // ============================================
    Route::get('/academia', function () {
        return view('academy.index');
    })->name('academy.index');

    // Planes
    Route::resource('planes', PlanController::class);

    // Grupos
    Route::resource('grupos', GroupController::class);

    // Inscripciones - Wizard
    Route::get('/inscripciones/wizard/paso1', [EnrollmentController::class, 'wizardPaso1'])->name('inscripciones.wizard-paso1');
    Route::get('/inscripciones/wizard/paso2', [EnrollmentController::class, 'wizardPaso2'])->name('inscripciones.wizard-paso2');
    Route::get('/inscripciones/wizard/paso3', [EnrollmentController::class, 'wizardPaso3'])->name('inscripciones.wizard-paso3');
    Route::post('/inscripciones/wizard/confirmar', [EnrollmentController::class, 'wizardConfirmar'])->name('inscripciones.wizard-confirmar');
    Route::get('/inscripciones/wizard/completado/{inscripcion}', [EnrollmentController::class, 'wizardCompletado'])->name('inscripciones.wizard-completado');

    // Inscripciones CRUD
    Route::resource('inscripciones', EnrollmentController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('/inscripciones/{inscripcion}/cambiar-grupo', [EnrollmentController::class, 'cambiarGrupo'])->name('inscripciones.cambiar-grupo');
    Route::post('/inscripciones/{inscripcion}/cambiar-plan', [EnrollmentController::class, 'cambiarPlan'])->name('inscripciones.cambiar-plan');

    // Pagos
    Route::get('/pagos/crear/{inscripcion}', [PaymentController::class, 'create'])->name('pagos.create');
    Route::post('/pagos', [PaymentController::class, 'store'])->name('pagos.store');
    Route::get('/pagos/{pago}/recibo', [PaymentController::class, 'recibo'])->name('pagos.recibo');

    // Asistencias
    Route::get('/asistencias', [AttendanceController::class, 'index'])->name('asistencias.index');
    Route::post('/asistencias/manual', [AttendanceController::class, 'registrarManual'])->name('asistencias.manual');
    Route::post('/asistencias/cierre-masivo', [AttendanceController::class, 'cierreMasivo'])->name('asistencias.cierre-masivo');
    Route::get('/asistencias/alumno/{alumno}', [AttendanceController::class, 'porAlumno'])->name('asistencias.por-alumno');

    // Asistencia de Personal (Staff Attendance)
    Route::prefix('asistencias/empleados')->name('asistencias.empleados.')->group(function () {
        Route::get('/', [StaffAttendanceController::class, 'index'])->name('index');
        Route::get('/manual', [StaffAttendanceController::class, 'create'])->name('manual');
        Route::get('/buscar', [StaffAttendanceController::class, 'buscarPersona'])->name('buscar');
        Route::post('/registrar', [StaffAttendanceController::class, 'registrarManual'])->name('registrar');
        Route::get('/historial/{empleado}', [StaffAttendanceController::class, 'historial'])->name('historial');
    });

    // Congelaciones
    Route::get('/congelaciones', [FreezeController::class, 'index'])->name('congelaciones.index');
    Route::get('/congelaciones/crear/{inscripcion}', [FreezeController::class, 'create'])->name('congelaciones.create');
    Route::post('/congelaciones', [FreezeController::class, 'store'])->name('congelaciones.store');
    Route::post('/congelaciones/{congelacion}/reactivar', [FreezeController::class, 'reactivar'])->name('congelaciones.reactivar');

    // Promociones
    Route::resource('promociones', PromotionController::class);

    // ============================================
    // MÓDULO STORE
    // ============================================
    Route::prefix('tienda')->group(function () {
        Route::get('/', function () {
            $totalProductos = StoreProduct::count();
            $productosBajoStock = StoreProduct::whereColumn('stock', '<=', 'min_stock')->count();
            $sesionAbierta = CashSession::where('status', 'open')->exists();
            $ventasHoy = StoreSale::whereDate('created_at', today())->count();

            return view('store.index', compact('totalProductos', 'productosBajoStock', 'sesionAbierta', 'ventasHoy'));
        })->name('store.index');

        Route::resource('categorias', CategoryController::class)->except(['show']);

        Route::get('/productos/buscar/json', [ProductController::class, 'buscarJson'])->name('productos.buscar');
        Route::resource('productos', ProductController::class);

        Route::get('/inventario', [InventoryController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/ajuste', [InventoryController::class, 'ajuste'])->name('inventario.ajuste');
        Route::post('/inventario/ajuste', [InventoryController::class, 'storeAjuste'])->name('inventario.store-ajuste');
        Route::get('/inventario/alertas', [InventoryController::class, 'alertas'])->name('inventario.alertas');

        Route::resource('proveedores', SupplierController::class);
        Route::resource('ordenes', PurchaseOrderController::class)->except(['edit', 'update', 'destroy']);
        Route::post('/ordenes/{orden}/recibir', [PurchaseOrderController::class, 'recibir'])->name('ordenes.recibir');
        Route::post('/ordenes/{orden}/cancelar', [PurchaseOrderController::class, 'cancelar'])->name('ordenes.cancelar');

        Route::get('/ventas/pos', [SaleController::class, 'pos'])->name('ventas.pos');
        Route::post('/ventas', [SaleController::class, 'store'])->name('ventas.store');
        Route::get('/ventas/historial', [SaleController::class, 'historial'])->name('ventas.historial');
        Route::get('/ventas/{venta}/ticket', [SaleController::class, 'ticket'])->name('ventas.ticket');
        Route::get('/ventas/{venta}/ticket-pdf', [SaleController::class, 'ticketPdf'])->name('ventas.ticket-pdf');
    });

    // ============================================
    // COSTOS OPERATIVOS - ACADEMIA
    // ============================================
    Route::prefix('academia/gastos')->name('academy.gastos.')->group(function () {
        Route::get('/', [AcademyOperationalExpenseController::class, 'index'])->name('index');
        Route::get('/crear', [AcademyOperationalExpenseController::class, 'create'])->name('create');
        Route::post('/', [AcademyOperationalExpenseController::class, 'store'])->name('store');
        Route::get('/{gasto}/editar', [AcademyOperationalExpenseController::class, 'edit'])->name('edit');
        Route::put('/{gasto}', [AcademyOperationalExpenseController::class, 'update'])->name('update');
        Route::delete('/{gasto}', [AcademyOperationalExpenseController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // COSTOS OPERATIVOS - TIENDA
    // ============================================
    Route::prefix('tienda/gastos')->name('store.gastos.')->group(function () {
        Route::get('/', [StoreOperationalExpenseController::class, 'index'])->name('index');
        Route::get('/crear', [StoreOperationalExpenseController::class, 'create'])->name('create');
        Route::post('/', [StoreOperationalExpenseController::class, 'store'])->name('store');
        Route::get('/{gasto}/editar', [StoreOperationalExpenseController::class, 'edit'])->name('edit');
        Route::put('/{gasto}', [StoreOperationalExpenseController::class, 'update'])->name('update');
        Route::delete('/{gasto}', [StoreOperationalExpenseController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // LIQUIDACIÓN DE PERSONAL (Payroll)
    // ============================================
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::get('/crear', [PayrollController::class, 'create'])->name('create');
        Route::post('/', [PayrollController::class, 'store'])->name('store');
        Route::get('/{registro}', [PayrollController::class, 'show'])->name('show');
    });

    // ============================================
    // REPORTES - ACADEMIA
    // ============================================
    Route::prefix('reportes/academia')->name('reports.academy.')->group(function () {
        Route::get('/ingresos', [AcademyReportController::class, 'ingresos'])->name('ingresos');
        Route::get('/alumnos', [AcademyReportController::class, 'alumnos'])->name('alumnos');
        Route::get('/asistencia', [AcademyReportController::class, 'asistencia'])->name('asistencia');
        Route::get('/morosos', [AcademyReportController::class, 'morosos'])->name('morosos');
        Route::get('/ocupacion', [AcademyReportController::class, 'ocupacionGrupos'])->name('ocupacion');
        Route::get('/payroll', [AcademyReportController::class, 'payroll'])->name('payroll');
    });

    // ============================================
    // REPORTES - TIENDA
    // ============================================
    Route::prefix('reportes/tienda')->name('reports.store.')->group(function () {
        Route::get('/ventas', [StoreReportController::class, 'ventas'])->name('ventas');
        Route::get('/top-productos', [StoreReportController::class, 'topProductos'])->name('top-productos');
        Route::get('/stock-bajo', [StoreReportController::class, 'stockBajo'])->name('stock-bajo');
    });

    // ============================================
    // CONFIGURACIÓN: RECORDATORIOS (WhatsApp)
    // ============================================
    Route::resource('reminders', ReminderMessageController::class)->except(['show']);
    Route::post('/reminders/preview', [ReminderMessageController::class, 'preview'])->name('reminders.preview');
    Route::get('/reminders/{reminder}/test', [ReminderMessageController::class, 'test'])->name('reminders.test');

    // ============================================
    // CONFIGURACIÓN: BACKUP Y RECUPERACIÓN
    // ============================================
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::get('/export', [BackupController::class, 'export'])->name('export');
        Route::post('/import', [BackupController::class, 'import'])->name('import');
        Route::delete('/{filename}', [BackupController::class, 'destroy'])->name('destroy');
    });
});
