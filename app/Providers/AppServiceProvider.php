<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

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
        // Define o idioma da aplicação
        App::setLocale(
            Session::get('locale', config('app.locale'))
        );

        // Forçar HTTPS nos túneis ngrok e Cloudflare
        $host = request()->getHost();

        if (
            $host === 'attendee-unpack-cannot.ngrok-free.dev' ||
            str_ends_with($host, '.trycloudflare.com')
        ) {
            URL::forceScheme('https');
        }
    }
}