<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Asistencia</title>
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
        <h1>Reporte de Asistencia</h1>
        <p>Período: {{ $fechaInicio }} al {{ $fechaFin }}</p>
    </div>
    <table>
        <thead>
            <tr><th>Fecha</th><th>Alumno</th><th>Grupo</th><th>Hora</th></tr>
        </thead>
        <tbody>
            @foreach($asistencias as $asistencia)
                <tr>
                    <td>{{ $asistencia->date?->format('d/m/Y') }}</td>
                    <td>{{ $asistencia->student?->person?->full_name }}</td>
                    <td>{{ $asistencia->group?->name }}</td>
                    <td>{{ $asistencia->entry_time }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
