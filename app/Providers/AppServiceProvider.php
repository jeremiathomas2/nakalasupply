<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\Wishlist;
use App\Services\CartService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Model::preventLazyLoading(! app()->isProduction());

        $this->configureRateLimiting();
        $this->configureStorefrontComposer();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::transliterate(Str::lower((string) $request->input('email')).'|'.$request->ip());

            return Limit::perMinute(10)->by($key);
        });

        RateLimiter::for('register', function (Request $request): Limit {
            return Limit::perMinute(6)->by((string) $request->ip());
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            $key = $request->user()?->id ? 'user:'.$request->user()->id : 'ip:'.$request->ip();

            return Limit::perMinute(10)->by($key);
        });

        RateLimiter::for('cart', function (Request $request): Limit {
            $key = $request->user()?->id ? 'user:'.$request->user()->id : 'ip:'.$request->ip();

            return Limit::perMinute(60)->by($key);
        });
    }

    private function configureStorefrontComposer(): void
    {
        View::composer('layouts.storefront', function ($view): void {
            $request = request();
            $cartService = app(CartService::class);
            $cartSummary = $cartService->summary($cartService->findExisting($request));

            $wishIds = $request->user()
                ? Wishlist::query()->where('user_id', $request->user()->id)->pluck('book_id')->all()
                : array_values(array_map('intval', (array) $request->session()->get('wishlist', [])));

            $wishlistBooks = $wishIds === []
                ? []
                : Book::query()
                    ->published()
                    ->whereIn('id', $wishIds)
                    ->with(['authors', 'images'])
                    ->withReviewAggregates()
                    ->get()
                    ->map(fn (Book $book): array => $book->toStorefrontArray())
                    ->values()
                    ->all();

            $view->with([
                'storefrontCart' => $cartSummary,
                'storefrontWishlist' => $wishlistBooks,
            ]);
        });
    }
}
