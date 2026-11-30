<?php

namespace App\Providers;

use App\Services\Providers\Contracts\VideoProviderInterface;
use App\Services\Providers\ProviderManager;
use App\Services\Security\UrlSecurityService;
use App\Services\SettingsService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
        $this->app->singleton(UrlSecurityService::class);

        $this->app->singleton(ProviderManager::class, function ($app): ProviderManager {
            $providerClasses = config('vydio.providers', []);
            $instances = [];

            foreach ($providerClasses as $providerClass) {
                $instance = $app->make($providerClass);
                if ($instance instanceof VideoProviderInterface) {
                    $instances[] = $instance;
                }
            }

            return new ProviderManager($instances, $app->make(UrlSecurityService::class));
        });
    }

    public function boot(): void
    {
        //
    }
}
