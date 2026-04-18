<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; 
use App\Models\Setting; 

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Ambil semua setting, ubah jadi array ['key' => 'value']
        // Gunakan try-catch agar saat migrate pertama kali tidak error jika tabel belum ada
        try {
            $settings = Setting::pluck('value', 'key')->toArray();
            View::share('app_settings', $settings); 
        } catch (\Exception $e) {
            // Do nothing (database belum siap)
        }
    }
}