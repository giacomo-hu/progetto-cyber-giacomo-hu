<?php

namespace App\Providers;

use App\Models\Article;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();

        // Log per il login
        Event::listen(Login::class, function ($event) {
            $user = $event->user ?? null;
            Log::channel('security')->info('Login effettuato', [
                'user_id' => $user ? $user->id : 'guest',
                'email' => $user ? $user->email : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        // Log per il logout
        Event::listen(Logout::class, function ($event) {
            $user = $event->user ?? null;
            Log::channel('security')->info('Logout effettuato', [
                'user_id' => $user ? $user->id : 'guest',
                'email' => $user ? $user->email : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        // Log per la registrazione
        Event::listen(Registered::class, function ($event) {
            $user = $event->user ?? null;
            Log::channel('security')->info('Registrazione effettuata', [
                'user_id' => $user ? $user->id : 'guest',
                'email' => $user ? $user->email : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        // Log per la creazione di un articolo
        Article::created(function ($article) {
            Log::channel('security')->info('Articolo creato', [
                'article_id' => $article->id,
                'title' => $article->title,
                'user_id' => Auth::check() ? Auth::id() : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        // Log per la modifica di un articolo
        Article::updated(function ($article) {
            Log::channel('security')->info('Articolo modificato', [
                'article_id' => $article->id,
                'title' => $article->title,
                'user_id' => Auth::check() ? Auth::id() : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        // Log per l'eliminazione di un articolo
        Article::deleted(function ($article) {
            Log::channel('security')->info('Articolo eliminato', [
                'article_id' => $article->id,
                'title' => $article->title,
                'user_id' => Auth::check() ? Auth::id() : 'guest',
                'ip' => request()->ip(),
            ]);
        });
    }
}