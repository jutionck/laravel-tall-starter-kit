<?php

namespace App\Traits;

use Illuminate\Http\RedirectResponse;

trait WithResponseFormatting
{
    protected function successResponse(
        string $message,
        ?string $route = null,
        $parameters = []
    ): RedirectResponse {
        if ($route) {
            return redirect()->route($route, $parameters)
                ->with('success', $message);
        }

        return redirect()->back()
            ->with('success', $message);
    }

    protected function errorResponse(
        string $message,
        ?string $route = null,
        $parameters = []
    ): RedirectResponse {
        if ($route) {
            return redirect()->route($route, $parameters)
                ->with('error', $message);
        }

        return redirect()->back()
            ->with('error', $message)
            ->withInput();
    }

    protected function warningResponse(
        string $message,
        ?string $route = null,
        $parameters = []
    ): RedirectResponse {
        if ($route) {
            return redirect()->route($route, $parameters)
                ->with('warning', $message);
        }

        return redirect()->back()
            ->with('warning', $message);
    }

    protected function infoResponse(
        string $message,
        ?string $route = null,
        $parameters = []
    ): RedirectResponse {
        if ($route) {
            return redirect()->route($route, $parameters)
                ->with('info', $message);
        }

        return redirect()->back()
            ->with('info', $message);
    }
}
