<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Distributor;
use App\Models\MainCategory;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (!Request::is('admin*')) {
            View::composer('*', function ($view) {
                $ip = Request::ip();
                $country = Cache::remember("country_for_ip_$ip", now()->addHours(24), function () use ($ip) {
                    try {
                        $response = Http::timeout(4)->get("https://api.iping.cc/v1/query?ip=$ip&language=en");
                        return $response->json('data.country') ?? 'India';
                    } catch (\Exception $e) {
                        return 'India';
                    }
                });

                $distributor = Distributor::where('country', $country)->first()
                    ?? Distributor::where('country', 'India')->first();
                $mainCategories = MainCategory::with('productCategories.subcategories')->get();

                $view->with([
                    'distributor' => $distributor,
                    'mainCategories' => $mainCategories,
                ]);
            });
        }
    }
}
