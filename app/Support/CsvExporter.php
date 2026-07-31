<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExporter
{
    public static function download(string $nombreArchivo, array $cabeceras, iterable $filas, callable $mapeo = null): StreamedResponse
    {
        $respuesta = response()->stream(function () use ($cabeceras, $filas, $mapeo) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $cabeceras);

            foreach ($filas as $fila) {
                $fila = $mapeo ? $mapeo($fila) : $fila;
                fputcsv($out, is_array($fila) ? array_values($fila) : [(string) $fila]);
            }

            fclose($out);
        });

        return $respuesta->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"')
            ->header('Cache-Control', 'no-store, no-cache');
    }
}
