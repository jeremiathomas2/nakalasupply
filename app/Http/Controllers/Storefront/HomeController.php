<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Book::query()->published()->with(['authors', 'images', 'publisher'])->withReviewAggregates()->where('is_featured', true)->latest()->limit(8)->get();
        $bestsellers = Book::query()->published()->with(['authors', 'images', 'publisher'])->withReviewAggregates()->where('is_bestseller', true)->latest('published_at')->limit(8)->get();
        $newArrivals = Book::query()->published()->with(['authors', 'images', 'publisher'])->withReviewAggregates()->latest('published_at')->limit(8)->get();
        $categories = Category::query()->where('is_active', true)->whereNull('parent_id')->orderBy('display_order')->limit(8)->get();
        $authors = Author::query()->where('is_active', true)->where('is_featured', true)->limit(6)->get();

        $track = $bestsellers->isNotEmpty()
            ? $bestsellers
            : ($featured->isNotEmpty() ? $featured : $newArrivals);

        $nakalaBooks = $track->map(fn (Book $book): array => $book->toStorefrontArray())->all();

        return view('storefront.home', compact('featured', 'bestsellers', 'newArrivals', 'categories', 'authors', 'nakalaBooks'));
    }
}
