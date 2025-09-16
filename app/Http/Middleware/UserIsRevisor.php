<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserIsRevisor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::user() && Auth::user()->is_revisor){
            return $next($request);
        }
        Log::channel('security')->warning('Accesso negato da host non autorizzato', [
            'ip' => $request->ip(),
            'user_id' => Auth::check() ? Auth::user()->id : 'guest',
            'url' => $request->fullUrl(),
        ]);
        
        return redirect(route('homepage'))->with('alert', 'Not Authorized');
    }
}
