<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Format Rupiah
        Blade::directive('rupiah', function ($angka) {
            return "<?php echo 'Rp ' . number_format($angka, 0, ',', '.'); ?>";
        });

        // Pagination Bootstrap 5
        Paginator::useBootstrapFive();
    }
}