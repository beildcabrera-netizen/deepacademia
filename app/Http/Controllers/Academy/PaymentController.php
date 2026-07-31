<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Academy\StorePaymentRequest;
use App\Models\Academy\AcademyPayment;
use App\Models\Academy\AcademyEnrollment;
use App\Models\Academy\AcademyPromotion;
use App\Models\Core\CashSession;
use App\Models\Core\CreditAdjustment;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function create(AcademyEnrollment $inscripcion)
    {
        $inscripcion->load(['student.person', 'plan']);

        // Verificar sesión de caja
        $sesionCaja = CashSession::where('status', 'open')->first();
        if (!$sesionCaja) {
            return redirect()->route('caja.apertura')->with('error', 'Debes abrir caja primero.');
        }

        // Calcular antigüedad
        $antiguedadMeses = $inscripcion->student->enrollment_date
            ? $inscripcion->student->enrollment_date->diffInMonths(now())
            : 0;

        // Promociones activas
        $promociones = AcademyPromotion::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();

        // Créditos pendientes
        $creditos = CreditAdjustment::where('student_id', $inscripcion->student_id)
            ->where('status', 'pending')
            ->sum('amount');

        return view('academy.pagos.create', compact(
            'inscripcion', 'sesionCaja', 'antiguedadMeses', 'promociones', 'creditos'
        ));
    }

    public function store(StorePaymentRequest $request)
    {
        $datos = $request->validated();

        return DB::transaction(function () use ($datos) {
            $inscripcion = AcademyEnrollment::findOrFail($datos['enrollment_id']);
            $sesionCaja = CashSession::where('status', 'open')->firstOrFail();

            $montoBase = $datos['amount'];
            $montoFinal = $montoBase;
            $promocionAplicada = null;

            // Aplicar promoción si existe
            if (!empty($datos['promotion_id'])) {
                $promocion = AcademyPromotion::find($datos['promotion_id']);
                if ($promocion) {
                    $promocionAplicada = $promocion;
                    if ($promocion->type === 'percentage') {
                        $descuento = $montoBase * ($promocion->value / 100);
                        $montoFinal = $montoBase - $descuento;
                    } elseif ($promocion->type === 'fixed_amount') {
                        $montoFinal = max(0, $montoBase - $promocion->value);
                    }
                    $promocion->increment('uses_count');
                }
            }

            // Aplicar créditos pendientes
            $creditos = CreditAdjustment::where('student_id', $inscripcion->student_id)
                ->where('status', 'pending')
                ->get();

            $totalCreditos = $creditos->sum('amount'); // amount es negativo = crédito a favor

            if ($totalCreditos < 0) {
                $montoFinal = max(0, $montoFinal + $totalCreditos); // totalCreditos es negativo
            }

            $pago = AcademyPayment::create([
                'cash_session_id' => $sesionCaja->id,
                'enrollment_id' => $datos['enrollment_id'],
                'student_id' => $inscripcion->student_id,
                'amount' => round($montoFinal, 2),
                'payment_method' => $datos['payment_method'],
                'promotion_id' => $datos['promotion_id'] ?? null,
                'registered_by' => auth()->id(),
                'receipt_number' => 'REC-' . strtoupper(uniqid()),
            ]);

            // Marcar créditos como aplicados
            foreach ($creditos as $credito) {
                $credito->update([
                    'status' => 'applied',
                    'applied_to_payment_id' => $pago->id,
                ]);
            }

            // Extender fecha de vencimiento
            $plan = $inscripcion->plan;
            $nuevaFechaFin = now()->addDays($plan->duration_days);
            $inscripcion->update([
                'end_date' => $nuevaFechaFin,
                'original_end_date' => $nuevaFechaFin,
            ]);

            return redirect()->route('pagos.recibo', $pago)
                ->with('exito', 'Pago registrado correctamente.');
        });
    }

    public function recibo(AcademyPayment $pago)
    {
        $pago->load(['student.person', 'enrollment.plan', 'promotion']);

        $pdf = Pdf::loadView('academy.pagos.recibo', compact('pago'));

        return $pdf->stream('recibo-' . $pago->receipt_number . '.pdf');
    }
}
