<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class LogSecurityActivity
{
    public function handle(Request $request, Closure $next)
    {
        // Logga informazioni sulla richiesta
        Log::channel('security')->info('Accesso a: ' . $request->fullUrl(), [
            'IP' => $request->ip(),
            'Metodo' => $request->method(),
            'Utente' => Auth::check() ? Auth::user()->id : 'guest',
        ]);

        return $next($request);
    }
}