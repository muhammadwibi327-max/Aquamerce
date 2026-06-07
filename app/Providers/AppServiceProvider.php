<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use App\Models\CartItem;
use App\Models\Wishlist;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Setiap kali 'partials.navbar' di-render,
        // otomatis inject variabel $cartCount ke dalamnya
        View::composer('*', function ($view) {
        $categories = Category::withCount('products')
            ->where('is_active', true)
            ->get();
        $view->with('categories', $categories);
         $cartCount = 0;
        if (auth()->check()) {
            $cartCount = CartItem::whereHas('cart', function ($q) {
                $q->where('user_id', auth()->id());
            })->sum('quantity');
        }
        $view->with('cartCount', $cartCount);
    });
            View::composer('*', function ($view) {

                $categories = Category::withCount('products')
                    ->where('is_active', true)
                    ->get();

                $view->with('categories', $categories);

                $cartCount = 0;
                $wishlistCount = 0;

                if (auth()->check()) {

                    $cartCount = CartItem::whereHas('cart', function ($q) {
                        $q->where('user_id', auth()->id());
                    })->sum('quantity');

                    $wishlistCount = Wishlist::where(
                        'user_id',
                        auth()->id()
                    )->count();
                }

                $view->with('cartCount', $cartCount);
                $view->with('wishlistCount', $wishlistCount);
            });
    }
}