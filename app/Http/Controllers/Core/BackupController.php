<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\BackupLog;
use App\Services\Core\BackupService;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        $logs = BackupLog::orderBy('created_at', 'desc')->paginate(20);
        $backups = BackupService::list();

        return view('core.backup.index', compact('logs', 'backups'));
    }

    /**
     * Exporta y descarga el backup.
     */
    public function export()
    {
        try {
            $zipPath = BackupService::export();

            return response()->download($zipPath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return back()->with('error', 'Error al generar backup: ' . $e->getMessage());
        }
    }

    /**
     * Importa (restaura) un backup desde un archivo ZIP.
     */
    public function import(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:zip|max:51200',
        ]);

        $resultado = BackupService::import($request->file('backup_file'));

        if ($resultado['success']) {
            return redirect()->route('backup.index')
                ->with('exito', $resultado['message']);
        }

        return redirect()->route('backup.index')
            ->with('error', $resultado['message']);
    }

    /**
     * Elimina un backup del servidor (opcional).
     */
    public function destroy(string $filename)
    {
        $path = storage_path('app/temp/' . basename($filename));

        if (file_exists($path)) {
            unlink($path);

            return back()->with('exito', 'Backup eliminado.');
        }

        return back()->with('error', 'Archivo no encontrado.');
    }
}
