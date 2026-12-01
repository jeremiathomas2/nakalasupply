<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $q = Book::query()->published()->with(['authors', 'images', 'publisher', 'categories']);
        if ($s = trim((string) $request->query('q', ''))) {
            $q->where(function ($w) use ($s) {
                $w->where('title', 'like', "%{$s}%")
                    ->orWhere('isbn', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%");
            });
        }
        if ($cat = $request->query('category')) {
            $q->whereHas('categories', fn ($c) => $c->where('slug', $cat));
        }
        $books = $q->latest('published_at')->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('storefront.books.index', compact('books', 'categories'));
    }

    public function show(string $slug): View
    {
        $book = Book::query()->published()->with(['authors', 'images', 'publisher', 'categories', 'reviews' => fn ($r) => $r->where('status', 'approved')->latest()])->where('slug', $slug)->firstOrFail();
        $related = Book::query()->published()->where('id', '!=', $book->id)->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $book->categories->pluck('id')))->limit(4)->get();

        return view('storefront.books.show', compact('book', 'related'));
    }
}
