<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeranMiddleware
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        abort_unless($request->user() && $request->user()->peran === $peran, 403);

        return $next($request);
    }
}
