<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockAuditCreate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) session('is_auditor', false)) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if (
            is_string($routeName)
            && (
                str_ends_with($routeName, '.create')
                || str_ends_with($routeName, '.store')
            )
        ) {
            abort(403, 'Mode Audit aktif. Penambahan data baru tidak diperbolehkan.');
        }

        return $next($request);
    }
}
