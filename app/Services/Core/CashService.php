<?php

namespace App\Services\Core;

use App\Models\Academy\AcademyPayment;
use App\Models\Core\CashMovement;
use App\Models\Core\CashSession as Caja;
use App\Models\Core\User;
use App\Models\Store\StoreSale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashService
{
    public function abrirSesion(int $operadorId, float $montoApertura, string $turno, ?string $notas = null): Caja
    {
        return DB::transaction(function () use ($operadorId, $montoApertura, $turno, $notas) {
            if (Caja::where('status', 'open')->exists()) {
                throw new \Exception('Ya existe una sesión de caja abierta.');
            }

            $caja = Caja::create([
                'operator_id' => $operadorId,
                'shift' => $turno,
                'opening_amount' => $montoApertura,
                'status' => 'open',
                'opened_at' => now(),
                'notes' => $notas,
            ]);

            CashMovement::create([
                'cash_session_id' => $caja->id,
                'module' => 'general',
                'type' => 'adjustment',
                'amount' => $montoApertura,
                'reason' => 'Apertura de caja (fondo inicial)',
                'made_by' => $operadorId,
            ]);

            return $caja;
        });
    }

    public function registrarMovimiento(Caja $caja, string $modulo, string $tipo, float $monto, string $razon): CashMovement
    {
        if ($caja->status !== 'open') {
            throw new \Exception('La sesión de caja está cerrada.');
        }

        return DB::transaction(function () use ($caja, $modulo, $tipo, $monto, $razon) {
            return CashMovement::create([
                'cash_session_id' => $caja->id,
                'module' => $modulo,
                'type' => $tipo,
                'amount' => $monto,
                'reason' => $razon,
                'made_by' => Auth::id(),
            ]);
        });
    }

    public function calcularEfectivoEsperado(Caja $caja): float
    {
        $ingresosPagos = (float) AcademyPayment::where('cash_session_id', $caja->id)->sum('amount');
        $ingresosVentas = (float) StoreSale::where('cash_session_id', $caja->id)->sum('total');

        $salidas = (float) CashMovement::where('cash_session_id', $caja->id)
            ->whereIn('type', ['withdrawal', 'expense'])
            ->sum('amount');

        return round((float) $caja->opening_amount + $ingresosPagos + $ingresosVentas - $salidas, 2);
    }

    public function cerrarSesion(
        Caja $caja,
        float $montoContado,
        ?string $notas = null,
        bool $forzado = false,
        ?int $forzadoPor = null,
        ?string $notasForzado = null
    ): Caja {
        return DB::transaction(function () use ($caja, $montoContado, $notas, $forzado, $forzadoPor, $notasForzado) {
            if ($caja->status !== 'open') {
                throw new \Exception('La sesión de caja ya está cerrada.');
            }

            $esperado = $this->calcularEfectivoEsperado($caja);
            $diferencia = round($esperado - $montoContado, 2);

            $caja->update([
                'closing_amount' => $montoContado,
                'status' => 'closed',
                'closed_at' => now(),
                'discrepancy' => $diferencia,
                'discrepancy_pending_review' => abs($diferencia) > 0.01,
                'notes' => $notas,
                'force_closed_by' => $forzado ? $forzadoPor : null,
                'force_close_notes' => $forzado ? $notasForzado : null,
            ]);

            return $caja->fresh();
        });
    }

    public function revisarDiscrepancia(Caja $caja, string $notas, int $revisadoPor): Caja
    {
        return DB::transaction(function () use ($caja, $notas, $revisadoPor) {
            $caja->update([
                'discrepancy_reviewed' => true,
                'reviewed_by' => $revisadoPor,
                'discrepancy_notes' => $notas,
                'discrepancy_pending_review' => false,
            ]);

            return $caja->fresh();
        });
    }

    public function obtenerDiscrepanciasPendientes(): \Illuminate\Support\Collection
    {
        return Caja::with('operator.person')
            ->where('discrepancy_pending_review', true)
            ->latest()
            ->get();
    }

    public function obtenerCierresForzados(int $limite = 5): \Illuminate\Support\Collection
    {
        return Caja::with('forceClosedBy.person')
            ->whereNotNull('force_closed_by')
            ->latest()
            ->limit($limite)
            ->get();
    }
}
