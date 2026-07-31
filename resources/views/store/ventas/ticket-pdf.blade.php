<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket {{ $venta->ticket_number }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { margin: 0; padding: 20px; font-size: 12px; color: #1a202c; }
        .ticket { max-width: 320px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 1px dashed #cbd5e0; padding-bottom: 10px; margin-bottom: 10px; }
        .titulo { font-size: 16px; font-weight: bold; margin: 0 0 4px; }
        .linea { margin: 0; color: #718096; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #718096; padding: 3px 0; border-bottom: 1px solid #e2e8f0; }
        td { padding: 4px 0; }
        .tc { text-align: center; }
        .tr { text-align: right; }
        .totales { border-top: 1px dashed #cbd5e0; padding-top: 8px; }
        .fila { display: flex; justify-content: space-between; padding: 2px 0; }
        .total { font-size: 15px; font-weight: bold; }
        .footer { text-align: center; color: #a0aec0; font-size: 10px; margin-top: 12px; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <p class="titulo">🏊‍♂️ Academia + Tienda</p>
            <p class="linea">Ticket: {{ $venta->ticket_number }}</p>
            <p class="linea">{{ $venta->created_at->format('d/m/Y H:i') }}</p>
            <p class="linea">Atendido por: {{ $venta->cashSession?->operator?->person?->full_name ?? 'N/A' }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="tc">Cant.</th>
                    <th class="tr">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->items as $item)
                <tr>
                    <td>
                        {{ $item->product?->name ?? 'N/A' }}
                        @if($item->variant)
                        <br><span style="color:#718096; font-size:10px;">{{ $item->variant->variant_name }}</span>
                        @endif
                    </td>
                    <td class="tc">{{ $item->quantity }}</td>
                    <td class="tr">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totales">
            <div class="fila"><span>Subtotal</span><span>${{ number_format($venta->total + $venta->discount_amount, 2) }}</span></div>
            @if($venta->discount_amount > 0)
            <div class="fila"><span>Descuento</span><span>-${{ number_format($venta->discount_amount, 2) }}</span></div>
            @endif
            <div class="fila total"><span>Total</span><span>${{ number_format($venta->total, 2) }}</span></div>
            <div class="fila"><span>Método</span><span>
                @switch($venta->payment_method)
                    @case('cash') Efectivo @break
                    @case('transfer') Transferencia @break
                    @case('card') Tarjeta @break
                    @case('mixed') Mixto @break
                    @default {{ $venta->payment_method }}
                @endswitch
            </span></div>
        </div>

        <div class="footer">¡Gracias por su compra!</div>
    </div>
</body>
</html>
