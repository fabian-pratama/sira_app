<?php

namespace App\Providers;

use App\Services\Whatsapp\FonnteWhatsAppGateway;
use App\Services\Whatsapp\LogWhatsAppGateway;
use App\Services\Whatsapp\WhatsAppGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Pilih driver WhatsApp dari SIRA_WA_DRIVER di .env
        $this->app->bind(WhatsAppGateway::class, function () {
            return match (config('sira.whatsapp.driver')) {
                'fonnte' => new FonnteWhatsAppGateway(
                    config('services.fonnte.token'),
                    config('services.fonnte.endpoint'),
                ),
                default => new LogWhatsAppGateway(),
            };
        });
    }

    public function boot(): void
    {
        // Batas permintaan halaman aktivasi per IP (lapisan tambahan di luar limiter per NIK)
        RateLimiter::for('activation', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}