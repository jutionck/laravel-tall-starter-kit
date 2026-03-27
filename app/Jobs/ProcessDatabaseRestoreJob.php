<?php

namespace App\Jobs;

use App\Services\DatabaseRestoreService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Throwable;

class ProcessDatabaseRestoreJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 3600;

    public int $tries = 1;

    public function __construct(public string $token) {}

    public function handle(DatabaseRestoreService $databaseRestoreService): void
    {
        $status = $databaseRestoreService->getRestoreStatus($this->token) ?? [];
        $payload = $databaseRestoreService->getRestorePayload($this->token);

        if (! is_array($payload)) {
            $databaseRestoreService->putRestoreStatus($this->token, array_merge($status, [
                'token' => $this->token,
                'status' => 'failed',
                'progress' => 100,
                'message' => 'Data restore tidak ditemukan atau sudah kedaluwarsa.',
                'failed_at' => now()->toDateTimeString(),
            ]), ttlMinutes: 30);

            return;
        }

        $baseStatus = array_merge($status, [
            'token' => $this->token,
            'status' => 'processing',
            'progress' => 10,
            'message' => 'Restore database sedang diproses di background.',
            'started_at' => now()->toDateTimeString(),
        ]);
        $databaseRestoreService->putRestoreStatus($this->token, $baseStatus);

        $result = $databaseRestoreService->processRestore($payload, function (int $progress, string $message) use ($databaseRestoreService, $baseStatus): void {
            $databaseRestoreService->putRestoreStatus($this->token, array_merge($baseStatus, [
                'status' => 'processing',
                'progress' => max(0, min(100, $progress)),
                'message' => $message,
            ]));
        });

        if ($result['success'] === true) {
            $databaseRestoreService->putRestoreStatus($this->token, array_merge($baseStatus, [
                'status' => 'completed',
                'progress' => 100,
                'message' => (string) ($result['message'] ?? 'Restore database berhasil dijalankan.'),
                'used' => (string) ($result['used'] ?? 'unknown'),
                'completed_at' => now()->toDateTimeString(),
            ]), ttlMinutes: 30);
        } else {
            $databaseRestoreService->putRestoreStatus($this->token, array_merge($baseStatus, [
                'status' => 'failed',
                'progress' => 100,
                'message' => (string) ($result['message'] ?? 'Restore database gagal diproses.'),
                'failed_at' => now()->toDateTimeString(),
            ]), ttlMinutes: 30);
        }

        $restoreFilePath = (string) ($payload['restore_file_path'] ?? '');
        if ($restoreFilePath !== '' && File::exists($restoreFilePath)) {
            File::delete($restoreFilePath);
        }

        $databaseRestoreService->forgetRestorePayload($this->token);
    }

    public function failed(Throwable $exception): void
    {
        $databaseRestoreService = app(DatabaseRestoreService::class);

        $status = $databaseRestoreService->getRestoreStatus($this->token) ?? [];
        $payload = $databaseRestoreService->getRestorePayload($this->token) ?? [];

        $databaseRestoreService->putRestoreStatus($this->token, array_merge($status, [
            'token' => $this->token,
            'status' => 'failed',
            'progress' => 100,
            'message' => 'Restore database gagal diproses: ' . $exception->getMessage(),
            'failed_at' => now()->toDateTimeString(),
        ]), ttlMinutes: 30);

        $restoreFilePath = (string) ($payload['restore_file_path'] ?? '');
        if ($restoreFilePath !== '' && File::exists($restoreFilePath)) {
            File::delete($restoreFilePath);
        }

        $databaseRestoreService->forgetRestorePayload($this->token);
    }
}
