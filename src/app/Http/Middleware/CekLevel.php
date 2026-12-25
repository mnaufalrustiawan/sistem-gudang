<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$level): Response
    {
        if (! $request->user() || ! $request->user()->punyaLevel(...$level)){
            abort(403, 'Anda tidak punya akses ke halaman ini');
        }
        return $next($request);
    }
}
