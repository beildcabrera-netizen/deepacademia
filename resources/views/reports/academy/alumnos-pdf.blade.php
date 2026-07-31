<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Alumnos</title>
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
        <h1>Reporte de Alumnos - {{ ucfirst($estado) }}</h1>
    </div>
    <table>
        <thead>
            <tr><th>Nombre</th><th>CI</th><th>Teléfono</th><th>Tutor</th><th>Grupo</th><th>Estado</th></tr>
        </thead>
        <tbody>
            @foreach($alumnos as $alumno)
                <tr>
                    <td>{{ $alumno->person?->full_name }}</td>
                    <td>{{ $alumno->person?->ci_number }}</td>
                    <td>{{ $alumno->person?->phone ?? $alumno->person?->whatsapp_phone }}</td>
                    <td>{{ $alumno->tutor_name ?? '—' }}</td>
                    <td>{{ $alumno->enrollments->first()?->group?->name ?? 'Sin grupo' }}</td>
                    <td>{{ $alumno->is_active ? 'Activo' : 'Inactivo' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
