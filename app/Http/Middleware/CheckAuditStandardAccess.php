<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuditStandardAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            in_array((int) $request->user()->type_user, [0, 1, 2], true),
            403
        );

        return $next($request);
    }
}
