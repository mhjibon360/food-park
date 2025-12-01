<?php

namespace App\Providers;

use App\Services\SettingServices;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingServices::class, function () {
            return new SettingServices();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(SettingServices $SettingServices): void
    {
        $settings = $SettingServices->getSettings();
        config()->set('settings', $settings);
    }
}
