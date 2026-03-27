<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
  public function index(Request $request): View|JsonResponse
  {
    $period = trim((string) $request->query('period', ''));

    $periodMap = [
      '24h' => [now()->subHours(24), now()],
      '7d'  => [now()->subDays(7)->startOfDay(), now()->endOfDay()],
      '30d' => [now()->subDays(30)->startOfDay(), now()->endOfDay()],
      '90d' => [now()->subDays(90)->startOfDay(), now()->endOfDay()],
    ];

    $dateFromInput = trim((string) $request->query('date_from', ''));
    $dateToInput   = trim((string) $request->query('date_to', ''));

    $filters = [
      'action'    => trim((string) $request->query('action', '')),
      'user_id'   => (int) $request->query('user_id', 0),
      'date_from' => $dateFromInput,
      'date_to'   => $dateToInput,
      'search'    => trim((string) $request->query('search', '')),
      'period'    => $period,
      'per_page'  => in_array((int) $request->query('per_page', 20), [10, 20, 50, 100])
        ? (int) $request->query('per_page', 20)
        : 20,
    ];

    $query = AuditLog::query()->with('user:id,name,email');

    if ($filters['action'] !== '') {
      $query->where('action', $filters['action']);
    }

    if ($filters['user_id'] > 0) {
      $query->where('user_id', $filters['user_id']);
    }

    if (isset($periodMap[$period])) {
      [$from, $to] = $periodMap[$period];
      $query->where('created_at', '>=', $from)->where('created_at', '<=', $to);
    } else {
      $dateFrom = $this->parseFilterDate($dateFromInput);
      $dateTo   = $this->parseFilterDate($dateToInput);

      if ($dateFrom !== null) {
        $query->whereDate('created_at', '>=', $dateFrom);
      }
      if ($dateTo !== null) {
        $query->whereDate('created_at', '<=', $dateTo);
      }
    }

    if ($filters['search'] !== '') {
      $query->where(function ($subQuery) use ($filters): void {
        $subQuery->where('description', 'like', '%' . $filters['search'] . '%')
          ->orWhere('entity_type', 'like', '%' . $filters['search'] . '%')
          ->orWhere('action', 'like', '%' . $filters['search'] . '%');
      });
    }

    $logs = $query
      ->latest('id')
      ->paginate($filters['per_page'])
      ->withQueryString();

    // AJAX request — return only the dynamic parts as JSON
    if ($request->expectsJson()) {
      return response()->json([
        'table'      => view('operator.audit-logs._table', ['logs' => $logs])->render(),
        'pagination' => $logs->links('vendor.pagination.simple-ajax')->toHtml(),
        'total'      => $logs->total(),
      ]);
    }

    $actionOptions = AuditLog::query()
      ->select('action')
      ->distinct()
      ->orderBy('action')
      ->pluck('action')
      ->filter()
      ->map(fn(string $action): array => [
        'value' => $action,
        'label' => $action,
      ])
      ->values();

    $userOptions = User::query()
      ->whereIn('id', AuditLog::query()->select('user_id')->whereNotNull('user_id'))
      ->orderBy('name')
      ->get(['id', 'name'])
      ->map(fn(User $user): array => [
        'value' => (string) $user->id,
        'label' => (string) $user->name,
      ])
      ->values();

    return view('operator.audit-logs.index', [
      'logs'          => $logs,
      'actionOptions' => $actionOptions,
      'userOptions'   => $userOptions,
      'filters'       => $filters,
      'activePeriod'  => $period,
    ]);
  }

  private function parseFilterDate(string $value): ?string
  {
    if ($value === '') {
      return null;
    }

    $formats = ['Y-m-d', 'd/m/Y'];
    foreach ($formats as $format) {
      try {
        return Carbon::createFromFormat($format, $value)->toDateString();
      } catch (\Throwable $exception) {
      }
    }

    return null;
  }
}

