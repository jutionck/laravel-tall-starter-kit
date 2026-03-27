<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $request->is('dashboard')) {
            $activeRole = $user->resolveActiveRole($request->session()->get('active_role'));

            if ($activeRole !== null) {
                $request->session()->put('active_role', $activeRole);

                $dashboardRoute = $user->dashboardRouteForRole($activeRole);
                if ($dashboardRoute !== null) {
                    return redirect()->route($dashboardRoute);
                }
            }
        }

        return $next($request);
    }
}
