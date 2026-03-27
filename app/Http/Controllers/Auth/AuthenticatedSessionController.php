<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        private AuditLogService $auditLogService,
    ) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $activeRole = $request->user()->resolveActiveRole($request->session()->get('active_role'));
        if ($activeRole !== null) {
            $request->session()->put('active_role', $activeRole);
        }

        $this->auditLogService->record(
            action: 'auth.login',
            request: $request,
            description: 'User login via email & password.',
            meta: [
                'email'       => (string) $request->user()->email,
                'active_role' => (string) ($activeRole ?? ''),
                'method'      => 'email',
            ],
        );

        $dashboardRoute = $request->user()->dashboardRouteForRole($activeRole) ?? 'dashboard';
        $redirect = redirect()->intended(route($dashboardRoute, absolute: false));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Login berhasil.',
                'redirect' => $redirect->getTargetUrl(),
            ]);
        }

        return $redirect;
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->auditLogService->record(
            action: 'auth.logout',
            request: $request,
            description: 'User logout.',
            meta: [
                'email' => (string) ($request->user()?->email ?? ''),
            ],
        );

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
