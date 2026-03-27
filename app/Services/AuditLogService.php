<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogService
{
  /**
   * @param  array<string, mixed>  $meta
   */
  public function record(
    string $action,
    ?Request $request = null,
    ?int $userId = null,
    ?string $entityType = null,
    ?int $entityId = null,
    ?string $description = null,
    array $meta = [],
  ): AuditLog {
    $resolvedUserId = $userId;
    if ($resolvedUserId === null && $request !== null && $request->user() !== null) {
      $resolvedUserId = (int) $request->user()->id;
    }

    return AuditLog::query()->create([
      'user_id' => $resolvedUserId,
      'action' => trim($action),
      'entity_type' => $entityType !== null ? trim($entityType) : null,
      'entity_id' => $entityId,
      'description' => $description !== null ? trim($description) : null,
      'meta' => $meta !== [] ? $meta : null,
      'ip_address' => $request?->ip(),
      'user_agent' => $request?->userAgent(),
      'created_at' => now(),
    ]);
  }
}
