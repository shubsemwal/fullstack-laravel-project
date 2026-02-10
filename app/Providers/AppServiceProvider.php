<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Request;
use App\Models\ServiceItem;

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
                // Load "Services" menu with 3 levels
                $serviceMenus = ServiceItem::where('level', 'main_service')
                    ->where('is_active', true)
                    ->where('menu_type', 'services')
                    ->orderBy('order')
                    ->with([
                        'children' => function ($q) {
                            $q->where('is_active', true)
                              ->orderBy('order')
                              ->with([
                                  'children' => function ($q2) {
                                      $q2->where('is_active', true)
                                         ->orderBy('order');
                                  }
                              ]);
                        }
                    ])
                    ->get();

                // Load "Hire Dedicated Services" menu with 3 levels
                $hireDedicatedMenus = ServiceItem::where('level', 'main_service')
                    ->where('is_active', true)
                    ->where('menu_type', 'hire_dedicated')
                    ->orderBy('order')
                    ->with([
                        'children' => function ($q) {
                            $q->where('is_active', true)
                              ->orderBy('order')
                              ->with([
                                  'children' => function ($q2) {
                                      $q2->where('is_active', true)
                                         ->orderBy('order');
                                  }
                              ]);
                        }
                    ])
                    ->get();

                $view->with('serviceMenus', $serviceMenus);
                $view->with('hireDedicatedMenus', $hireDedicatedMenus);
            });
        }
    }
}