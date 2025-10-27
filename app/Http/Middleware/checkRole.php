<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $type = null): Response
    {
        if (Auth::check()) {
            if (strcmp(Auth::user()->type, $type) == 0) {
                return $next($request);
            } else {
                return response("You can not access this page", 302);
            }
        }
        return response()->redirectTo('/');

    }
}
