<?php

namespace App\Providers;

use App\Models\SocialLink;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        // Tampilan pagination custom (resources/views/vendor/pagination/site.blade.php).
        Paginator::defaultView('vendor.pagination.site');

        // Navbar & footer butuh daftar media sosial dari database.
        // once() memastikan query hanya dijalankan sekali per request.
        View::composer(['components.navbar', 'components.footer'], function ($view) {
            $view->with('siteSocials', once(function () {
                try {
                    return Schema::hasTable('social_links')
                        ? SocialLink::query()->orderBy('sort_order')->orderBy('id')->get()
                        : collect();
                } catch (\Throwable) {
                    return collect();   // database belum siap
                }
            }));
        });
    }
}
