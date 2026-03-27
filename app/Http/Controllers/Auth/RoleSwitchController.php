<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoleSwitchController extends Controller
{
    public function __construct(
        private AuditLogService $auditLogService,
    ) {}

    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string'],
        ]);

        $user = $request->user();
        $requestedRole = (string) $validated['role'];
        $availableRoles = $user->availableRoleContexts();

        if (! array_key_exists($requestedRole, $availableRoles)) {
            return back()->with('error', 'Role tidak tersedia untuk akun ini.');
        }

        $request->session()->put('active_role', $requestedRole);

        $this->auditLogService->record(
            action: 'auth.role_switch',
            request: $request,
            description: 'User berpindah role aktif.',
            meta: [
                'role' => $requestedRole,
            ],
        );

        $dashboardRoute = $user->dashboardRouteForRole($requestedRole) ?? 'dashboard';

        return redirect()->route($dashboardRoute);
    }
}
