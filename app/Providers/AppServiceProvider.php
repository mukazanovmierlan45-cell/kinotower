<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Ответы API отдаются без обёртки "data", как в спецификации.
        JsonResource::withoutWrapping();

        // Защита входа и регистрации от перебора.
        RateLimiter::for('api-auth', fn (Request $request) => Limit::perMinute(20)->by($request->ip()));
    }
}
