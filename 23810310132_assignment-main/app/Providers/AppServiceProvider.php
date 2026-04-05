<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        $tempPath = storage_path('framework/tmp');

        if (! is_dir($tempPath)) {
            @mkdir($tempPath, 0777, true);
        }

        @chmod($tempPath, 0777);

        @ini_set('sys_temp_dir', $tempPath);
        @ini_set('upload_tmp_dir', $tempPath);

        $baseUrl = request()?->getBaseUrl();

        if (! $baseUrl) {
            return;
        }

        $fullBaseUrl = rtrim(request()->getSchemeAndHttpHost().$baseUrl, '/');

        config([
            'app.asset_url' => $fullBaseUrl,
            'livewire.asset_url' => $fullBaseUrl.'/livewire/livewire.js',
        ]);

        Livewire::setUpdateRoute(function ($handle) use ($baseUrl) {
            return Route::post($baseUrl.'/livewire/update', $handle)
                ->middleware('web')
                ->name('livewire.update');
        });
    }
}
