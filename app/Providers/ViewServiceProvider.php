<?php

namespace App\Providers;

use App\Http\Controllers\Categories;
use App\Models\Adress;
use App\Models\category;
use App\Models\register_restaurant;
use App\Models\Rider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use View;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //

        View::composer(['layouts.base', 'layouts.partials.nav.guest', 'layouts.partials.nav.user', 'layouts.partials.nav.admin', 'layouts.partials.nav.delivery', 'layouts.partials.nav.restaurant'], function ($view) {
            
            $Cities = register_restaurant::where('verified', 'like', '%verified%')
                ->with('address')// eager load related address
                ->get()
                ->pluck('address.city')->unique()
                ->filter(); // assuming city is a column in addresses table

            $view->with('adressCity', $Cities);
        });
        View::composer('layouts.partials.nav.delivery', function ($view) {
            $Id = Auth::id();
            $rider = Rider::where('user_id', $Id)->value('status');
            $view->with('rider', $rider);
        });
        View::composer('layouts.partials.nav.restaurant', function ($view) {
            $Id = Auth::id();
            $restaurant = register_restaurant::where('user_id', $Id)->value('verified');
            $view->with('restaurant', $restaurant);
        });

    }
}
