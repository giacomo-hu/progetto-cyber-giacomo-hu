<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class UserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Controlla se l'utente è autenticato e amministratore
        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        // Logga l'accesso negato
        Log::channel('security')->warning('Accesso negato da host non autorizzato', [
            'ip' => $request->ip(),
            'user_id' => Auth::check() ? Auth::user()->id : 'guest',
            'url' => $request->fullUrl(),
        ]);

        // Reindirizza alla homepage con un messaggio di errore
        return redirect(route('homepage'))->with('alert', 'Not Authorized');
    }
}