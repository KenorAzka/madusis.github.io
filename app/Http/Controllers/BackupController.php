<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function index()
    {
        return view('backup.index');
    }

    public function backup()
    {
        try {
            $generated = $this->generateSqlFile();

            ActivityLogger::record(
                module: 'backup',
                action: 'backup',
                description: 'Melakukan backup database manual (' . $generated['file_name'] . ', ' . $generated['tables_count'] . ' tabel)',
                targetId: $generated['file_name'],
                meta: [
                    'file_name'    => $generated['file_name'],
                    'tables_count' => $generated['tables_count'],
                ]
            );

            return response()->download($generated['file_path'])->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal melakukan backup database: ' . $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt|max:20480',
        ]);

        try {
            $file = $request->file('backup_file');
            $originalName = $file->getClientOriginalName();
            $sqlContent = File::get($file->getRealPath());

            if (trim($sqlContent) === '') {
                return redirect()->back()->with('error', 'File backup kosong.');
            }

            $pdo = DB::connection()->getPdo();
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');
            DB::unprepared($sqlContent);
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');

            ActivityLogger::record(
                module: 'backup',
                action: 'restore',
                description: 'Melakukan restore database dari file "' . $originalName . '"',
                targetId: $originalName,
                meta: ['file_name' => $originalName]
            );

            return redirect()->back()->with('success', 'Database berhasil direstore.');
        } catch (\Throwable $e) {
            try {
                DB::connection()->getPdo()->exec('SET FOREIGN_KEY_CHECKS=1;');
            } catch (\Throwable $ignored) {
            }

            return redirect()->back()->with('error', 'Gagal merestore database: ' . $e->getMessage());
        }
    }

    protected function generateSqlFile(): array
    {
        $fileName = 'madusis_backup_' . date('Y-m-d_H-i-s') . '.sql';
        $backupDir = storage_path('app/backup_temp');

        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true, true);
        }

        $backupPath = $backupDir . '/' . $fileName;
        $pdo = DB::connection()->getPdo();

        $tables = DB::select('SHOW TABLES');
        $tablesArray = array_map(fn ($t) => (string) array_values((array) $t)[0], $tables);

        $sql  = "-- Madusis POS Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tablesArray as $table) {
            $createRow = DB::select("SHOW CREATE TABLE `{$table}`")[0] ?? null;
            $createSql = $createRow ? (string) array_values((array) $createRow)[1] : '';

            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createSql . ";\n\n";

            foreach (DB::table($table)->get() as $row) {
                $rowArr = (array) $row;
                $cols = array_keys($rowArr);
                $vals = array_map(function ($v) use ($pdo) {
                    if (is_null($v)) {
                        return 'NULL';
                    }
                    if (is_bool($v)) {
                        return $v ? '1' : '0';
                    }
                    if (is_int($v) || is_float($v)) {
                        return (string) $v;
                    }
                    return $pdo->quote((string) $v);
                }, array_values($rowArr));

                $sql .= "INSERT INTO `{$table}` (`" . implode('`, `', $cols) . "`) VALUES (" . implode(', ', $vals) . ");\n";
            }

            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        File::put($backupPath, $sql);

        return [
            'file_name'    => $fileName,
            'file_path'    => $backupPath,
            'tables_count' => count($tablesArray),
        ];
    }
}