<?php

namespace App\Providers;

use App\Models\UserCart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Throwable;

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
        // Use Bootstrap pagination markup so Prev/Next UI renders correctly in frontend/admin.
        Paginator::useBootstrapFive();

        View::composer('*', function ($view): void {
            $cart = session('cart', []);
            if (! is_array($cart)) {
                $cart = [];
            }

            if (count($cart) === 0 && Auth::check()) {
                try {
                    if (Schema::hasTable('user_carts')) {
                        $persistedItems = UserCart::query()
                            ->where('user_id', Auth::id())
                            ->value('items');

                        if (is_array($persistedItems)) {
                            $cart = $persistedItems;
                            session(['cart' => $cart]);
                        }
                    }
                } catch (Throwable $e) {
                    report($e);
                }
            }

            $cartCount = collect($cart)->sum(fn ($item) => (int) ($item['qty'] ?? 1));
            $view->with('cartCount', $cartCount);

            $canViewTradePrice = Auth::check() && ! (bool) (Auth::user()?->is_admin ?? false);
            $view->with('canViewTradePrice', $canViewTradePrice);
        });
    }
}
