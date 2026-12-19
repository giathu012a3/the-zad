<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Carbon::setLocale('vi');
        Paginator::useTailwind();

        Blade::directive('vnd', function ($expression) {
            return "<?php echo number_format((int) ($expression), 0, ',', '.') . ' ₫'; ?>";
        });

        View::composer('layouts.shop', function ($view) {
            $navCategories = Schema::hasTable('categories')
                ? Category::orderBy('category_name')->get()
                : collect();

            $cartCount = (Auth::check() && Schema::hasTable('carts'))
                ? (int) Cart::where('user_id', Auth::id())->sum('quantity')
                : 0;

            $view->with(compact('navCategories', 'cartCount'));
        });
    }
}
