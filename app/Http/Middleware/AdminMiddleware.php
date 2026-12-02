<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !Auth::user()->esAdmin()) {
            return redirect()->route('tienda.index')
                ->with('error', 'Acceso denegado. Esta sección es exclusiva para administradores.');
        }

        return $next($request);
    }
}