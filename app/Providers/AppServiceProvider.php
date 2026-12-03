<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use App\Models\Mahasiswa;
use App\Observers\MahasiswaObserver;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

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
        Mahasiswa::observe(MahasiswaObserver::class);

        Schema::defaultStringLength(191);

        // Set default timezone for Carbon
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        // if (config('app.env') === 'local') {
        //     URL::forceScheme('https');
        // }

	if (env('APP_ENV') === 'local') {
        	// URL::forceScheme('https');
    	}
    }
}
