<?php

namespace App\Services\Core;

use App\Models\Core\BackupLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupService
{
    /**
     * Exporta un volcado SQL completo y lo empaqueta en un ZIP descargable.
     */
    public static function export(): string
    {
        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");
        $host = config("database.connections.{$connection}.host");

        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $sqlFileName = "backup_{$timestamp}.sql";
        $zipFileName = "backup_{$timestamp}.zip";

        $tempDir = storage_path('app/temp');
        $sqlPath = "{$tempDir}/{$sqlFileName}";
        $zipPath = "{$tempDir}/{$zipFileName}";

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $command = "mysqldump --user={$username} --password={$password} --host={$host} {$database} > {$sqlPath}";
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful() || !file_exists($sqlPath) || filesize($sqlPath) === 0) {
            $process = Process::fromShellCommandline("php artisan db:dump --path={$sqlPath}");
            $process->setTimeout(300);
            $process->run();
        }

        if (!file_exists($sqlPath) || filesize($sqlPath) === 0) {
            throw new \Exception('No se pudo generar el volcado de la base de datos. Verifica que mysqldump esté disponible.');
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('No se pudo crear el archivo ZIP.');
        }
        $zip->addFile($sqlPath, $sqlFileName);
        $zip->close();

        @unlink($sqlPath);

        BackupLog::create([
            'action' => 'export',
            'file_name' => $zipFileName,
            'file_size' => filesize($zipPath),
            'performed_by' => auth()->id(),
            'notes' => 'Backup manual',
        ]);

        return $zipPath;
    }

    /**
     * Importa (restaura) un backup desde un archivo ZIP subido.
     */
    public static function import($file): array
    {
        $tempDir = storage_path('app/temp/restore_' . uniqid());

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) {
            return ['success' => false, 'message' => 'No se pudo abrir el archivo ZIP.'];
        }
        $zip->extractTo($tempDir);
        $zip->close();

        $sqlFiles = glob($tempDir . '/*.sql');
        if (empty($sqlFiles)) {
            @array_map('unlink', glob("{$tempDir}/*"));
            @rmdir($tempDir);

            return ['success' => false, 'message' => 'No se encontró un archivo SQL en el backup.'];
        }

        $sqlFile = $sqlFiles[0];
        $sqlContent = file_get_contents($sqlFile);

        try {
            DB::unprepared($sqlContent);
            $success = true;
            $message = 'Base de datos restaurada correctamente.';
        } catch (\Exception $e) {
            $success = false;
            $message = 'Error al restaurar: ' . $e->getMessage();
        }

        @array_map('unlink', glob("{$tempDir}/*"));
        @rmdir($tempDir);

        BackupLog::create([
            'action' => 'import',
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'performed_by' => auth()->id(),
            'notes' => $success ? 'Restauración exitosa' : 'Error: ' . $message,
        ]);

        return ['success' => $success, 'message' => $message];
    }

    /**
     * Lista los backups disponibles en el servidor (opcional).
     */
    public static function list(): array
    {
        $path = storage_path('app/temp');
        $files = glob($path . '/backup_*.zip');
        $list = [];

        foreach ($files as $file) {
            $list[] = [
                'name' => basename($file),
                'size' => filesize($file),
                'date' => filemtime($file),
            ];
        }

        return $list;
    }
}
