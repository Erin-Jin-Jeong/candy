<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/'; // Tên route mặc định (tùy chọn)

    protected $namespace = 'App\\Http\\Controllers';

    public function boot(): void
    {
        // Định nghĩa giới hạn tốc độ (Rate Limiter)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            // 1. Tải ROUTE API
            Route::middleware('api') // Áp dụng Middleware 'api'
                ->prefix('api')      // Đặt prefix là '/api'
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            // 2. Tải ROUTE WEB
            Route::middleware('web') // Áp dụng Middleware 'web'
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }
}