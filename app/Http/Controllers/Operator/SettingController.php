<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDatabaseRestoreJob;
use App\Services\AuditLogService;
use App\Services\DatabaseRestoreService;
use App\Services\SystemSettingService;
use App\Services\ThemeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Process;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        protected SystemSettingService $settingService,
        protected DatabaseRestoreService $databaseRestoreService,
        protected AuditLogService $auditLogService,
    ) {}

    public function index(): View
    {
        $backupDirectory = storage_path('app/backups/database');
        $backupFiles = File::isDirectory($backupDirectory)
            ? collect(File::files($backupDirectory))
            ->filter(fn($file): bool => str_ends_with(strtolower($file->getFilename()), '.sql'))
            ->sortByDesc(fn($file): int => (int) $file->getMTime())
            ->take(10)
            ->map(fn($file): array => [
                'name' => $file->getFilename(),
                'size' => (int) $file->getSize(),
                'updated_at' => date('d/m/Y H:i:s', (int) $file->getMTime()),
            ])
            ->values()
            ->all()
            : [];

        return view('operator.settings.index', [
            'settings' => $this->settingService->allWithDefaults(),
            'backupFiles' => $backupFiles,
            'availableThemes' => ThemeService::getAvailableThemes(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'upload_max_mb' => ['sometimes', 'required', 'integer', 'min:1', 'max:20'],
            'theme_color' => ['sometimes', 'required', 'string', 'in:' . implode(',', array_keys(ThemeService::getAvailableThemes()))],
        ], [
            'upload_max_mb.required' => 'Batas upload file sistem wajib diisi.',
            'upload_max_mb.integer' => 'Batas upload file sistem harus berupa angka.',
            'upload_max_mb.min' => 'Batas upload file sistem minimal 1 MB.',
            'upload_max_mb.max' => 'Batas upload file sistem maksimal 20 MB.',
            'theme_color.required' => 'Warna tema wajib dipilih.',
            'theme_color.in' => 'Warna tema yang dipilih tidak didukung.',
        ]);

        try {
            $updatedKeys = [];
            
            if (isset($validated['upload_max_mb'])) {
                $this->settingService->updateUploadMaxMb(
                    (int) $validated['upload_max_mb'],
                    (int) ($request->user()->id ?? 0) ?: null
                );
                $updatedKeys['upload_max_mb'] = (int) $validated['upload_max_mb'];
            }

            if (isset($validated['theme_color'])) {
                $this->settingService->updateThemeColor(
                    (string) $validated['theme_color'],
                    (int) ($request->user()->id ?? 0) ?: null
                );
                $updatedKeys['theme_color'] = $validated['theme_color'];
            }

            $this->auditLogService->record(
                action: 'settings.update',
                request: $request,
                entityType: 'system_setting',
                description: 'Memperbarui pengaturan sistem dasar.',
                meta: $updatedKeys,
            );

            return back()
                ->with('success', 'Pengaturan sistem berhasil diperbarui.');
        } catch (\Throwable $exception) {
            return back()
                ->withInput()
                ->with('error', 'Pengaturan sistem gagal disimpan. Silakan coba lagi.');
        }
    }

    public function backupDatabase(Request $request): RedirectResponse
    {
        $connection = (string) config('database.default');
        if (! in_array($connection, ['mysql', 'mariadb'], true)) {
            return redirect()
                ->route('operator.settings.index')
                ->with('error', 'Backup database saat ini hanya mendukung koneksi MySQL/MariaDB.');
        }

        $connections = (array) config('database.connections', []);
        $dbConfig = (array) ($connections[$connection] ?? []);
        $host = (string) ($dbConfig['host'] ?? '127.0.0.1');
        $port = (string) ($dbConfig['port'] ?? '3306');
        $database = (string) ($dbConfig['database'] ?? '');
        $username = (string) ($dbConfig['username'] ?? '');
        $password = (string) ($dbConfig['password'] ?? '');

        if ($database === '' || $username === '') {
            return redirect()
                ->route('operator.settings.index')
                ->with('error', 'Konfigurasi database tidak lengkap untuk backup.');
        }

        $backupDirectory = storage_path('app/backups/database');
        File::ensureDirectoryExists($backupDirectory);

        $filename = 'db-backup-' . now()->format('Ymd-His') . '.sql';
        $backupPath = $backupDirectory . DIRECTORY_SEPARATOR . $filename;

        $dumpedByCli = $this->runMysqldump(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            database: $database,
            backupPath: $backupPath,
        );

        if (! $dumpedByCli) {
            $dumpedByPhp = $this->writePhpFallbackDump($connection, $backupPath);
            if (! $dumpedByPhp) {
                if (File::exists($backupPath)) {
                    File::delete($backupPath);
                }

                return redirect()
                    ->route('operator.settings.index')
                    ->with('error', 'Backup database gagal dibuat. Mysqldump tidak tersedia dan fallback PHP gagal.');
            }
        }

        $this->auditLogService->record(
            action: 'database.backup',
            request: $request,
            entityType: 'database_backup',
            description: 'Membuat backup database.',
            meta: [
                'file' => $filename,
            ],
        );

        return redirect()
            ->route('operator.settings.index')
            ->with('success', 'Backup database berhasil dibuat: ' . $filename);
    }

    public function restoreDatabase(Request $request): RedirectResponse
    {
        $request->validate([
            'restore_file' => ['required', 'file', 'mimes:sql,txt', 'max:51200'],
        ], [
            'restore_file.required' => 'File restore wajib dipilih.',
            'restore_file.file' => 'File restore tidak valid.',
            'restore_file.mimes' => 'File restore harus berformat .sql.',
            'restore_file.max' => 'Ukuran file restore maksimal 50 MB.',
        ]);

        $connection = (string) config('database.default');
        if (! in_array($connection, ['mysql', 'mariadb'], true)) {
            return redirect()
                ->route('operator.settings.index')
                ->with('error', 'Restore database saat ini hanya mendukung koneksi MySQL/MariaDB.');
        }

        $connections = (array) config('database.connections', []);
        $dbConfig = (array) ($connections[$connection] ?? []);
        $host = (string) ($dbConfig['host'] ?? '127.0.0.1');
        $port = (string) ($dbConfig['port'] ?? '3306');
        $database = (string) ($dbConfig['database'] ?? '');
        $username = (string) ($dbConfig['username'] ?? '');
        $password = (string) ($dbConfig['password'] ?? '');

        if ($database === '' || $username === '') {
            return redirect()
                ->route('operator.settings.index')
                ->with('error', 'Konfigurasi database tidak lengkap untuk restore.');
        }

        $uploadedFile = $request->file('restore_file');
        $filePath = (string) $uploadedFile->getRealPath();
        if ($filePath === '') {
            return redirect()
                ->route('operator.settings.index')
                ->with('error', 'Gagal membaca file restore.');
        }

        $cliError = null;
        $restoredByCli = $this->runMysqlRestore(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            database: $database,
            restoreFilePath: $filePath,
            errorMessage: $cliError,
        );

        if (! $restoredByCli) {
            $phpFallbackError = null;
            $restoredByPhp = $this->runPhpRestoreFromDump($connection, $filePath, $phpFallbackError);
            if (! $restoredByPhp) {
                $details = [];
                if (is_string($cliError) && $cliError !== '') {
                    $details[] = 'CLI: ' . $cliError;
                }

                if (is_string($phpFallbackError) && $phpFallbackError !== '') {
                    $details[] = 'Fallback: ' . $phpFallbackError;
                }

                $detailText = $details !== [] ? ' (' . implode(' | ', $details) . ')' : '';

                return redirect()
                    ->route('operator.settings.index')
                    ->with('error', 'Restore database gagal.' . $detailText);
            }
        }

        return redirect()
            ->route('operator.settings.index')
            ->with('success', 'Restore database berhasil dijalankan.');
    }

    public function startRestoreDatabase(Request $request): JsonResponse
    {
        $request->validate([
            'restore_file' => ['required', 'file', 'mimes:sql,txt', 'max:51200'],
        ], [
            'restore_file.required' => 'File restore wajib dipilih.',
            'restore_file.file' => 'File restore tidak valid.',
            'restore_file.mimes' => 'File restore harus berformat .sql.',
            'restore_file.max' => 'Ukuran file restore maksimal 50 MB.',
        ]);

        $connection = (string) config('database.default');
        if (! in_array($connection, ['mysql', 'mariadb'], true)) {
            return response()->json([
                'message' => 'Restore database saat ini hanya mendukung koneksi MySQL/MariaDB.',
            ], 422);
        }

        $connections = (array) config('database.connections', []);
        $dbConfig = (array) ($connections[$connection] ?? []);
        $host = (string) ($dbConfig['host'] ?? '127.0.0.1');
        $port = (string) ($dbConfig['port'] ?? '3306');
        $database = (string) ($dbConfig['database'] ?? '');
        $username = (string) ($dbConfig['username'] ?? '');
        $password = (string) ($dbConfig['password'] ?? '');

        if ($database === '' || $username === '') {
            return response()->json([
                'message' => 'Konfigurasi database tidak lengkap untuk restore.',
            ], 422);
        }

        $uploadedFile = $request->file('restore_file');
        if ($uploadedFile === null) {
            return response()->json([
                'message' => 'Gagal membaca file restore.',
            ], 422);
        }

        $token = (string) Str::uuid();
        $restoreDirectory = storage_path('app/backups/restore-jobs');
        File::ensureDirectoryExists($restoreDirectory);

        $storedFileName = 'restore-' . $token . '.sql';
        $storedFile = $uploadedFile->move($restoreDirectory, $storedFileName);
        $restoreFilePath = (string) $storedFile->getRealPath();

        if ($restoreFilePath === '') {
            return response()->json([
                'message' => 'Gagal menyimpan file restore sementara.',
            ], 500);
        }

        $payload = [
            'token' => $token,
            'connection' => $connection,
            'host' => $host,
            'port' => $port,
            'database' => $database,
            'username' => $username,
            'password' => $password,
            'restore_file_path' => $restoreFilePath,
            'original_filename' => (string) $uploadedFile->getClientOriginalName(),
            'queued_at' => now()->toDateTimeString(),
        ];

        $queuedStatus = [
            'token' => $token,
            'status' => 'queued',
            'progress' => 5,
            'message' => 'Restore dimasukkan ke antrean background.',
            'queued_at' => now()->toDateTimeString(),
        ];

        $this->databaseRestoreService->putRestorePayload($token, $payload);
        $this->databaseRestoreService->putRestoreStatus($token, $queuedStatus);

        $this->auditLogService->record(
            action: 'database.restore.start',
            request: $request,
            entityType: 'database_restore',
            description: 'Memulai proses restore database.',
            meta: [
                'token' => $token,
                'original_filename' => (string) $payload['original_filename'],
            ],
        );

        dispatch(new ProcessDatabaseRestoreJob($token))->afterResponse();

        return response()->json($queuedStatus, 202);
    }

    public function restoreDatabaseStatus(string $token): JsonResponse
    {
        $status = $this->databaseRestoreService->getRestoreStatus($token);

        if (! is_array($status)) {
            return response()->json([
                'message' => 'Status restore tidak ditemukan atau sudah kedaluwarsa.',
            ], 404);
        }

        return response()->json($status);
    }

    public function downloadBackup(Request $request, string $filename): BinaryFileResponse|RedirectResponse
    {
        $safeFilename = basename($filename);
        $fullPath = storage_path('app/backups/database/' . $safeFilename);

        if (! File::exists($fullPath) || ! str_ends_with(strtolower($safeFilename), '.sql')) {
            return redirect()
                ->route('operator.settings.index')
                ->with('error', 'File backup tidak ditemukan.');
        }

        return response()->download($fullPath, $safeFilename);
    }

    protected function runMysqldump(
        string $host,
        string $port,
        string $username,
        string $password,
        string $database,
        string $backupPath,
    ): bool {
        if (! function_exists('proc_open')) {
            return false;
        }

        try {
            $process = new Process([
                'mysqldump',
                '--host=' . $host,
                '--port=' . $port,
                '--user=' . $username,
                '--password=' . $password,
                '--single-transaction',
                '--quick',
                '--skip-lock-tables',
                '--result-file=' . $backupPath,
                $database,
            ]);
            $process->setTimeout(300);
            $process->run();

            return $process->isSuccessful() && File::exists($backupPath);
        } catch (\Throwable $exception) {
            return false;
        }
    }

    protected function runMysqlRestore(
        string $host,
        string $port,
        string $username,
        string $password,
        string $database,
        string $restoreFilePath,
        ?string &$errorMessage = null,
    ): bool {
        if (! function_exists('proc_open')) {
            $errorMessage = 'proc_open tidak tersedia di server.';
            return false;
        }

        $stream = fopen($restoreFilePath, 'rb');
        if (! is_resource($stream)) {
            $errorMessage = 'File SQL tidak bisa dibaca.';
            return false;
        }

        try {
            $process = new Process([
                'mysql',
                '--host=' . $host,
                '--port=' . $port,
                '--user=' . $username,
                '--password=' . $password,
                $database,
            ]);

            $process->setInput($stream);
            $process->setTimeout(300);
            $process->run();

            if (! $process->isSuccessful()) {
                $outputError = trim($process->getErrorOutput());
                $outputStd = trim($process->getOutput());
                $errorMessage = $outputError !== ''
                    ? $outputError
                    : ($outputStd !== '' ? $outputStd : 'Perintah mysql gagal dijalankan.');
            }

            return $process->isSuccessful();
        } catch (\Throwable $exception) {
            $errorMessage = $exception->getMessage();
            return false;
        } finally {
            fclose($stream);
        }
    }

    protected function runPhpRestoreFromDump(string $connection, string $restoreFilePath, ?string &$errorMessage = null): bool
    {
        $stream = fopen($restoreFilePath, 'rb');
        if (! is_resource($stream)) {
            $errorMessage = 'File SQL tidak bisa dibaca oleh parser PHP.';
            return false;
        }

        $database = DB::connection($connection);
        $foreignKeyDisabled = false;

        try {
            $database->unprepared('SET FOREIGN_KEY_CHECKS=0;');
            $foreignKeyDisabled = true;
            $this->dropAllTablesAndViewsForRestore($database);

            $statementBuffer = '';
            $inSingleQuote = false;
            $inDoubleQuote = false;
            $previousChar = '';

            while (($line = fgets($stream)) !== false) {
                $trimmed = ltrim($line);

                if ($statementBuffer === '' && (
                    $trimmed === "\n"
                    || $trimmed === "\r\n"
                    || str_starts_with($trimmed, '--')
                    || str_starts_with($trimmed, '#')
                    || str_starts_with($trimmed, '/*')
                    || str_starts_with($trimmed, '/*!')
                    || str_starts_with(strtoupper($trimmed), 'DELIMITER ')
                )) {
                    continue;
                }

                $length = strlen($line);
                for ($index = 0; $index < $length; $index++) {
                    $character = $line[$index];
                    $statementBuffer .= $character;

                    if ($character === "'" && ! $inDoubleQuote && $previousChar !== '\\') {
                        $inSingleQuote = ! $inSingleQuote;
                    } elseif ($character === '"' && ! $inSingleQuote && $previousChar !== '\\') {
                        $inDoubleQuote = ! $inDoubleQuote;
                    }

                    if ($character === ';' && ! $inSingleQuote && ! $inDoubleQuote) {
                        $sql = trim($statementBuffer);
                        $statementBuffer = '';

                        if ($sql !== '') {
                            $database->unprepared($sql);
                        }
                    }

                    $previousChar = $character;
                }
            }

            $remainingSql = trim($statementBuffer);
            if ($remainingSql !== '') {
                $database->unprepared($remainingSql);
            }

            return true;
        } catch (\Throwable $exception) {
            $errorMessage = $exception->getMessage();
            return false;
        } finally {
            if ($foreignKeyDisabled) {
                try {
                    $database->unprepared('SET FOREIGN_KEY_CHECKS=1;');
                } catch (\Throwable $exception) {
                }
            }

            fclose($stream);
        }
    }

    protected function dropAllTablesAndViewsForRestore(\Illuminate\Database\Connection $database): void
    {
        $tableRows = $database->select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
        foreach ($tableRows as $row) {
            $rowArray = (array) $row;
            $tableName = (string) reset($rowArray);
            if ($tableName !== '') {
                $database->unprepared('DROP TABLE IF EXISTS `' . str_replace('`', '``', $tableName) . '`;');
            }
        }

        $viewRows = $database->select('SHOW FULL TABLES WHERE Table_type = "VIEW"');
        foreach ($viewRows as $row) {
            $rowArray = (array) $row;
            $viewName = (string) reset($rowArray);
            if ($viewName !== '') {
                $database->unprepared('DROP VIEW IF EXISTS `' . str_replace('`', '``', $viewName) . '`;');
            }
        }
    }

    protected function writePhpFallbackDump(string $connection, string $backupPath): bool
    {
        try {
            $db = DB::connection($connection);
            $pdo = $db->getPdo();

            $tableRows = $db->select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
            if ($tableRows === []) {
                return false;
            }

            $tableNames = [];
            foreach ($tableRows as $row) {
                $rowArray = (array) $row;
                $tableName = (string) reset($rowArray);
                if ($tableName !== '') {
                    $tableNames[] = $tableName;
                }
            }

            if ($tableNames === []) {
                return false;
            }

            $dump = [];
            $dump[] = '-- SQL Backup generated at ' . now()->toDateTimeString();
            $dump[] = 'SET FOREIGN_KEY_CHECKS=0;';
            $dump[] = '';

            foreach ($tableNames as $tableName) {
                $createResult = $db->select('SHOW CREATE TABLE `' . str_replace('`', '``', $tableName) . '`');
                if ($createResult === []) {
                    continue;
                }

                $createRow = (array) $createResult[0];
                $createSql = (string) ($createRow['Create Table'] ?? array_values($createRow)[1] ?? '');
                if ($createSql === '') {
                    continue;
                }

                $dump[] = '-- Table structure for `' . $tableName . '`';
                $dump[] = 'DROP TABLE IF EXISTS `' . str_replace('`', '``', $tableName) . '`;';
                $dump[] = $createSql . ';';
                $dump[] = '';

                $rows = $db->table($tableName)->get();
                if ($rows->isEmpty()) {
                    continue;
                }

                $dump[] = '-- Data for table `' . $tableName . '`';
                foreach ($rows as $record) {
                    $values = [];
                    foreach ((array) $record as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                            continue;
                        }

                        if (is_bool($value)) {
                            $values[] = $value ? '1' : '0';
                            continue;
                        }

                        if (is_int($value) || is_float($value)) {
                            $values[] = (string) $value;
                            continue;
                        }

                        $values[] = $pdo->quote((string) $value);
                    }

                    $dump[] = 'INSERT INTO `' . str_replace('`', '``', $tableName) . '` VALUES (' . implode(', ', $values) . ');';
                }

                $dump[] = '';
            }

            $dump[] = 'SET FOREIGN_KEY_CHECKS=1;';
            $dump[] = '';

            File::put($backupPath, implode(PHP_EOL, $dump));

            return File::exists($backupPath) && File::size($backupPath) > 0;
        } catch (\Throwable $exception) {
            return false;
        }
    }
}
