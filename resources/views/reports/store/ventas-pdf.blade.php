<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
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
        <h1>Reporte de Ventas - Tienda</h1>
        <p>Período: {{ $fechaInicio }} al {{ $fechaFin }}</p>
    </div>
    <table>
        <thead>
            <tr><th>Ticket</th><th>Fecha</th><th>Método</th><th>Descuento</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
                <tr>
                    <td>{{ $venta->ticket_number }}</td>
                    <td>{{ $venta->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ ucfirst($venta->payment_method ?? '') }}</td>
                    <td>${{ number_format($venta->discount_amount ?? 0, 2) }}</td>
                    <td>${{ number_format($venta->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="totales">
        <p>Total Ventas: ${{ number_format($totalVentas, 2) }}</p>
        <p>Total Descuentos: ${{ number_format($totalDescuentos, 2) }}</p>
    </div>
</body>
</html>
