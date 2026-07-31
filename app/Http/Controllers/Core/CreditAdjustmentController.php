<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\CreditAdjustment;
use App\Models\Core\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditAdjustmentController extends Controller
{
    public function store(Request $request, Student $alumno)
    {
        // Solo Admin puede crear ajustes de crédito (R17)
        if (!auth()->user()?->esAdmin()) {
            abort(403, 'Solo el Administrador puede aplicar ajustes de crédito.');
        }

        $request->validate([
            'amount' => 'required|numeric|lt:0', // Debe ser negativo = crédito a favor
            'reason' => 'required|string|min:10',
        ]);

        DB::transaction(function () use ($request, $alumno) {
            CreditAdjustment::create([
                'student_id' => $alumno->id,
                'enrollment_id' => $alumno->enrollments->where('status', 'active')->first()?->id,
                'amount' => $request->amount,
                'reason' => $request->reason,
                'adjusted_by' => auth()->id(),
                'status' => 'pending',
            ]);
        });

        return redirect()->route('alumnos.show', $alumno)
            ->with('exito', 'Ajuste de crédito aplicado. Se descontará en el próximo pago.');
    }
}
