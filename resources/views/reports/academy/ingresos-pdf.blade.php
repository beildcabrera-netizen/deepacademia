<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ingresos</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .totales { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Ingresos - Academia</h1>
        <p>Período: {{ $fechaInicio }} al {{ $fechaFin }}</p>
    </div>
    <table>
        <thead>
            <tr><th>Fecha</th><th>Alumno</th><th>Plan</th><th>Monto</th><th>Promoción</th><th>Método</th></tr>
        </thead>
        <tbody>
            @foreach($pagos as $pago)
                <tr>
                    <td>{{ $pago->created_at?->format('d/m/Y') }}</td>
                    <td>{{ $pago->student?->person?->full_name }}</td>
                    <td>{{ $pago->enrollment?->plan?->name }}</td>
                    <td>${{ number_format($pago->amount, 2) }}</td>
                    <td>{{ $pago->promotion?->name ?? 'Sin promoción' }}</td>
                    <td>{{ ucfirst($pago->payment_method ?? '') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="totales">
        <p>Total Ingresos: ${{ number_format($totalIngresos, 2) }}</p>
        <p>Total Descuentos: ${{ number_format($totalDescuentos, 2) }}</p>
    </div>
</body>
</html>
