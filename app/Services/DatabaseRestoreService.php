<?php

namespace App\Services;

use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class DatabaseRestoreService
{
    protected function restoreCacheStore(): \Illuminate\Contracts\Cache\Repository
    {
        return Cache::store('file');
    }

    public function getRestorePayloadCacheKey(string $token): string
    {
        return "database_restore_payload:{$token}";
    }

    public function getRestoreStatusCacheKey(string $token): string
    {
        return "database_restore_status:{$token}";
    }

    public function putRestorePayload(string $token, array $payload, int $ttlMinutes = 240): void
    {
        $this->restoreCacheStore()->put($this->getRestorePayloadCacheKey($token), $payload, now()->addMinutes($ttlMinutes));
    }

    public function getRestorePayload(string $token): ?array
    {
        $payload = $this->restoreCacheStore()->get($this->getRestorePayloadCacheKey($token));

        return is_array($payload) ? $payload : null;
    }

    public function forgetRestorePayload(string $token): void
    {
        $this->restoreCacheStore()->forget($this->getRestorePayloadCacheKey($token));
    }

    public function putRestoreStatus(string $token, array $status, int $ttlMinutes = 240): void
    {
        $this->restoreCacheStore()->put($this->getRestoreStatusCacheKey($token), $status, now()->addMinutes($ttlMinutes));
    }

    public function getRestoreStatus(?string $token): ?array
    {
        if (blank($token)) {
            return null;
        }

        $status = $this->restoreCacheStore()->get($this->getRestoreStatusCacheKey($token));

        return is_array($status) ? $status : null;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{success:bool, used:string, message:string}
     */
    public function processRestore(array $payload, ?callable $progressCallback = null): array
    {
        $connection = (string) ($payload['connection'] ?? '');
        $host = (string) ($payload['host'] ?? '127.0.0.1');
        $port = (string) ($payload['port'] ?? '3306');
        $database = (string) ($payload['database'] ?? '');
        $username = (string) ($payload['username'] ?? '');
        $password = (string) ($payload['password'] ?? '');
        $restoreFilePath = (string) ($payload['restore_file_path'] ?? '');

        if ($connection === '' || $database === '' || $username === '' || $restoreFilePath === '') {
            return [
                'success' => false,
                'used' => 'none',
                'message' => 'Payload restore tidak lengkap.',
            ];
        }

        $progressCallback?->__invoke(12, 'Mencoba restore melalui utilitas mysql...');

        $cliError = null;
        $restoredByCli = $this->runMysqlRestore(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            database: $database,
            restoreFilePath: $restoreFilePath,
            errorMessage: $cliError,
        );

        if ($restoredByCli) {
            $progressCallback?->__invoke(100, 'Restore selesai melalui utilitas mysql.');

            return [
                'success' => true,
                'used' => 'cli',
                'message' => 'Restore database selesai melalui utilitas mysql.',
            ];
        }

        $progressCallback?->__invoke(30, 'mysql tidak tersedia, beralih ke fallback parser PHP...');

        $phpFallbackError = null;
        $restoredByPhp = $this->runPhpRestoreFromDump(
            connection: $connection,
            restoreFilePath: $restoreFilePath,
            progressCallback: function (int $fallbackPercent, string $fallbackMessage) use ($progressCallback): void {
                $mappedProgress = min(99, 30 + (int) round(($fallbackPercent / 100) * 69));
                $progressCallback?->__invoke($mappedProgress, $fallbackMessage);
            },
            errorMessage: $phpFallbackError,
        );

        if ($restoredByPhp) {
            $progressCallback?->__invoke(100, 'Restore selesai melalui fallback parser PHP.');

            return [
                'success' => true,
                'used' => 'php',
                'message' => 'Restore database selesai melalui fallback parser PHP.',
            ];
        }

        $details = [];
        if (is_string($cliError) && $cliError !== '') {
            $details[] = 'CLI: ' . $cliError;
        }

        if (is_string($phpFallbackError) && $phpFallbackError !== '') {
            $details[] = 'Fallback: ' . $phpFallbackError;
        }

        return [
            'success' => false,
            'used' => 'none',
            'message' => 'Restore database gagal.' . ($details === [] ? '' : ' (' . implode(' | ', $details) . ')'),
        ];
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
            $process->setTimeout(1800);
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

    protected function runPhpRestoreFromDump(
        string $connection,
        string $restoreFilePath,
        ?callable $progressCallback = null,
        ?string &$errorMessage = null,
    ): bool {
        $stream = fopen($restoreFilePath, 'rb');
        if (! is_resource($stream)) {
            $errorMessage = 'File SQL tidak bisa dibaca oleh parser PHP.';
            return false;
        }

        $database = DB::connection($connection);
        $foreignKeyDisabled = false;
        $fileSize = max(1, (int) (filesize($restoreFilePath) ?: 1));
        $processedBytes = 0;
        $lastReportedProgress = 0;

        try {
            $database->unprepared('SET FOREIGN_KEY_CHECKS=0;');
            $foreignKeyDisabled = true;
            $progressCallback?->__invoke(5, 'Menonaktifkan validasi foreign key...');

            $this->dropAllTablesAndViewsForRestore($database);
            $progressCallback?->__invoke(10, 'Membersihkan schema lama...');

            $statementBuffer = '';
            $inSingleQuote = false;
            $inDoubleQuote = false;
            $previousChar = '';

            while (($line = fgets($stream)) !== false) {
                $processedBytes += strlen($line);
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
                    $currentProgress = min(95, 10 + (int) floor(($processedBytes / $fileSize) * 85));
                    if ($currentProgress > $lastReportedProgress) {
                        $lastReportedProgress = $currentProgress;
                        $progressCallback?->__invoke($currentProgress, 'Membaca file SQL...');
                    }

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

                $currentProgress = min(95, 10 + (int) floor(($processedBytes / $fileSize) * 85));
                if ($currentProgress > $lastReportedProgress) {
                    $lastReportedProgress = $currentProgress;
                    $progressCallback?->__invoke($currentProgress, 'Menjalankan perintah SQL...');
                }
            }

            $remainingSql = trim($statementBuffer);
            if ($remainingSql !== '') {
                $database->unprepared($remainingSql);
            }

            $progressCallback?->__invoke(100, 'Fallback restore selesai.');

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

    protected function dropAllTablesAndViewsForRestore(Connection $database): void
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
}
