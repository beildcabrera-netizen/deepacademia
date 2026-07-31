<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\CloseCashRequest;
use App\Http\Requests\Core\ReviewDiscrepancyRequest;
use App\Http\Requests\Core\StoreCashMovementRequest;
use App\Http\Requests\Core\StoreCashOpeningRequest;
use App\Models\Core\CashSession;
use App\Services\Core\CashService;
use Illuminate\Http\Request;

class CashController extends Controller
{
    public function __construct(
        protected CashService $cashService
    ) {
    }

    public function mostrarApertura(Request $request)
    {
        $sesionActiva = CashSession::where('status', 'open')->first();

        if ($sesionActiva) {
            return redirect()->route('caja.estado')
                ->with('info', 'Ya hay una sesión de caja abierta.');
        }

        $provieneDe = $request->header('referer') ?? $request->input('proviene_de', 'dashboard');

        return view('caja.apertura', compact('provieneDe'));
    }

    public function abrir(StoreCashOpeningRequest $request)
    {
        if (CashSession::where('status', 'open')->exists()) {
            return redirect()->route('caja.estado')
                ->with('error', 'Ya existe una sesión de caja abierta.');
        }

        $this->cashService->abrirSesion(
            auth()->id(),
            (float) $request->input('opening_amount'),
            $request->input('shift'),
            $request->input('notes')
        );

        return redirect()->route('caja.estado')
            ->with('exito', 'Caja abierta correctamente.');
    }

    public function estado()
    {
        $sesionActiva = CashSession::with([
            'operator.person',
            'movements.user',
            'academyPayments.student.person',
            'storeSales.items.product',
        ])->where('status', 'open')->first();

        if (!$sesionActiva) {
            return redirect()->route('caja.apertura')
                ->with('advertencia', 'No hay una sesión de caja abierta.');
        }

        $efectivoEsperado = $this->cashService->calcularEfectivoEsperado($sesionActiva);

        return view('caja.estado', compact('sesionActiva', 'efectivoEsperado'));
    }

    public function mostrarCierre(CashSession $sesion)
    {
        $sesionActiva = CashSession::with(['operator.person', 'movements.user', 'academyPayments.student.person', 'storeSales.items.product'])
            ->findOrFail($sesion->id);

        if ($sesionActiva->status !== 'open') {
            return redirect()->route('caja.historial')
                ->with('info', 'Esa sesión ya fue cerrada.');
        }

        $efectivoEsperado = $this->cashService->calcularEfectivoEsperado($sesionActiva);
        $usuario = auth()->user();

        return view('caja.cierre', compact('sesionActiva', 'efectivoEsperado', 'usuario'));
    }

    public function cerrar(CloseCashRequest $request, CashSession $sesion)
    {
        $sesionActiva = CashSession::findOrFail($sesion->id);

        if ($sesionActiva->status !== 'open') {
            return redirect()->route('caja.historial')
                ->with('error', 'Esa sesión ya fue cerrada.');
        }

        $forzado = $request->boolean('force');

        if ($forzado && !auth()->user()->can_force_close_cash) {
            abort(403, 'No tienes permiso para realizar un cierre forzado.');
        }

        $this->cashService->cerrarSesion(
            $sesionActiva,
            (float) $request->input('closing_amount'),
            $request->input('notes'),
            $forzado,
            $forzado ? auth()->id() : null,
            $forzado ? $request->input('force_close_notes') : null
        );

        $conDiscrepancia = abs((float) $sesionActiva->fresh()->discrepancy) > 0.01;

        return redirect()->route('caja.detalle', $sesionActiva)
            ->with(
                $conDiscrepancia ? 'advertencia' : 'exito',
                $conDiscrepancia
                    ? 'Sesión cerrada con discrepancia. Quedó pendiente de revisión.'
                    : 'Sesión cerrada correctamente.'
            );
    }

    public function historial(Request $request)
    {
        $consulta = CashSession::with([
            'operator.person',
            'forceClosedBy.person',
            'movements',
            'academyPayments',
            'storeSales',
        ])->latest();

        if ($request->filled('fecha')) {
            $consulta->whereDate('opened_at', $request->input('fecha'));
        }

        if ($request->input('filtro') === 'forzados') {
            $consulta->whereNotNull('force_closed_by');
        }

        $sesiones = $consulta->paginate(20)->withQueryString();
        $discrepanciasPendientes = $this->cashService->obtenerDiscrepanciasPendientes();
        $totalDiscrepancias = $discrepanciasPendientes->count();

        return view('caja.historial', compact('sesiones', 'totalDiscrepancias'));
    }

    public function detalle(CashSession $sesion)
    {
        $sesion->load([
            'operator.person',
            'forceClosedBy.person',
            'movements.user',
            'academyPayments.student.person',
            'academyPayments.enrollment.plan',
            'storeSales.items.product',
        ]);

        $efectivoEsperado = $this->cashService->calcularEfectivoEsperado($sesion);

        return view('caja.detalle', compact('sesion', 'efectivoEsperado'));
    }

    public function mostrarMovimiento()
    {
        $sesionActiva = CashSession::where('status', 'open')->first();

        if (!$sesionActiva) {
            return redirect()->route('caja.apertura')
                ->with('advertencia', 'Debes abrir la caja antes de registrar movimientos.');
        }

        return view('caja.movimientos.crear', compact('sesionActiva'));
    }

    public function registrarMovimiento(StoreCashMovementRequest $request)
    {
        $sesionActiva = CashSession::where('status', 'open')->first();

        if (!$sesionActiva) {
            return redirect()->route('caja.apertura')
                ->with('error', 'No hay una sesión de caja abierta.');
        }

        try {
            $this->cashService->registrarMovimiento(
                $sesionActiva,
                $request->input('module'),
                $request->input('type'),
                (float) $request->input('amount'),
                $request->input('reason')
            );
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('caja.estado')
            ->with('exito', 'Movimiento registrado correctamente.');
    }

    public function discrepancias()
    {
        if (!auth()->user()?->esAdmin()) {
            abort(403, 'Solo el Administrador puede revisar discrepancias de caja.');
        }

        $discrepancias = $this->cashService->obtenerDiscrepanciasPendientes();

        return view('caja.discrepancias', compact('discrepancias'));
    }

    public function revisarDiscrepancia(ReviewDiscrepancyRequest $request, CashSession $sesion)
    {
        if (!auth()->user()?->esAdmin()) {
            abort(403, 'Solo el Administrador puede revisar discrepancias de caja.');
        }

        $this->cashService->revisarDiscrepancia($sesion, $request->input('notes'), auth()->id());

        return redirect()->route('caja.discrepancias')
            ->with('exito', "Discrepancia de la sesión #{$sesion->id} marcada como revisada.");
    }
}
