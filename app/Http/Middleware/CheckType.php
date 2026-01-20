<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param string $type
     */
    public function handle(Request $request, Closure $next, string $type)
    {
        if (! $request->user() || $request->user()->type !== $type) {
            abort(403, 'ACESSO NEGADO');
        }

        return $next($request);
    }
}
