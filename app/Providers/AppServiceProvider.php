<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        try {
            // Hapus otomatis event yang sudah selesai lebih dari 7 hari (1 minggu)
            if (\Illuminate\Support\Facades\Schema::hasTable('events')) {
                \App\Models\Event::where('start_date', '<', now()->subDays(7)->toDateString())
                    ->get()
                    ->each(function ($event) {
                        $event->delete();
                    });
            }
        } catch (\Exception $e) {
            // Silently catch exceptions during database migrations
        }
    }
}
