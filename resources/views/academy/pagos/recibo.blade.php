<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo {{ $pago->receipt_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .container { max-width: 300px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px dashed #ccc; padding-bottom: 10px; margin-bottom: 15px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; font-size: 11px; }
        .info { margin-bottom: 15px; }
        .info-row { display: flex; justify-content: space-between; margin: 4px 0; }
        .total { border-top: 2px solid #333; margin-top: 10px; padding-top: 10px; font-weight: bold; font-size: 14px; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #999; border-top: 1px dashed #ccc; padding-top: 10px; }
        .promo { color: #059669; font-size: 11px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏊‍♂️ ACADEMIA</h1>
            <p>{{ config('app.name', 'Academia de Natación') }}</p>
            <p>Recibo: {{ $pago->receipt_number }}</p>
        </div>

        <div class="info">
            <div class="info-row">
                <span>Fecha:</span>
                <span>{{ $pago->created_at?->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>Alumno:</span>
                <span>{{ $pago->student?->person?->full_name }}</span>
            </div>
            <div class="info-row">
                <span>CI:</span>
                <span>{{ $pago->student?->person?->ci_number }}</span>
            </div>
            <div class="info-row">
                <span>Plan:</span>
                <span>{{ $pago->enrollment?->plan?->name }}</span>
            </div>
        </div>

        <div class="info">
            <div class="info-row">
                <span>Concepto:</span>
                <span>Pago de mensualidad</span>
            </div>
            @if($pago->promotion)
            <div class="info-row promo">
                <span>Promoción:</span>
                <span>{{ $pago->promotion->name }}</span>
            </div>
            @endif
            <div class="info-row">
                <span>Método:</span>
                <span>{{ ucfirst($pago->payment_method) }}</span>
            </div>
        </div>

        <div class="total">
            <div class="info-row">
                <span>TOTAL PAGADO:</span>
                <span>${{ number_format($pago->amount, 2) }}</span>
            </div>
        </div>

        <div class="footer">
            <p>¡Gracias por su preferencia!</p>
            <p>Este documento es un comprobante de pago.</p>
        </div>
    </div>
</body>
</html>
