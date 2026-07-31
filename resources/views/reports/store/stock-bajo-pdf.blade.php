<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Stock Bajo - Tienda</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Productos con Stock Bajo</h1>
    </div>
    <table>
        <thead>
            <tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Stock</th><th>Stock Mínimo</th><th>Estado</th></tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->code }}</td>
                    <td>{{ $producto->name }}</td>
                    <td>{{ $producto->category?->name ?? '—' }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td>{{ $producto->min_stock }}</td>
                    <td>{{ $producto->stock <= 0 ? 'Agotado' : 'Stock bajo' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
