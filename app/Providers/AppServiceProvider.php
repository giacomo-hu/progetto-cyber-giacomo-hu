<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Tag;
use App\Models\Category;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Condivisione dati alle view se le tabelle esistono
        if (Schema::hasTable('categories')) {
            $categories = Category::all();
            View::share('categories', $categories);
        }

        if (Schema::hasTable('tags')) {
            $tags = Tag::all();
            View::share('tags', $tags);
        }

        // Rate limiter per ricerca articoli
        RateLimiter::for('article-search', function () {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(30)->by(request()->ip());
        });

        // Listener eventi auth (login/logout/registered)
        Event::listen(Login::class, function ($event) {
            $user = $event->user ?? null;
            Log::channel('security')->info('Login effettuato', [
                'user_id' => $user ? $user->id : 'guest',
                'email' => $user ? $user->email : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        Event::listen(Logout::class, function ($event) {
            $user = $event->user ?? null;
            Log::channel('security')->info('Logout effettuato', [
                'user_id' => $user ? $user->id : 'guest',
                'email' => $user ? $user->email : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        Event::listen(Registered::class, function ($event) {
            $user = $event->user ?? null;
            Log::channel('security')->info('Registrazione effettuata', [
                'user_id' => $user ? $user->id : 'guest',
                'email' => $user ? $user->email : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        // Model events per Article
        Article::created(function (Article $article) {
            Log::channel('security')->info('Articolo creato', [
                'article_id' => $article->id,
                'title' => $article->title,
                'user_id' => Auth::check() ? Auth::id() : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        Article::updated(function (Article $article) {
            Log::channel('security')->info('Articolo modificato', [
                'article_id' => $article->id,
                'title' => $article->title,
                'user_id' => Auth::check() ? Auth::id() : 'guest',
                'ip' => request()->ip(),
            ]);
        });

        Article::deleted(function (Article $article) {
            Log::channel('security')->info('Articolo eliminato', [
                'article_id' => $article->id,
                'title' => $article->title,
                'user_id' => Auth::check() ? Auth::id() : 'guest',
                'ip' => request()->ip(),
            ]);
        });
    }
}
