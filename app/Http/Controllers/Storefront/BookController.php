<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\BookStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\Storefront\BookSummaryResource;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $query = Book::query()
            ->published()
            ->with(['authors', 'images', 'publisher', 'categories']);

        if ($term = trim((string) $request->query('q', ''))) {
            $query->where(function ($where) use ($term): void {
                $where->where('title', 'like', "%{$term}%")
                    ->orWhere('isbn', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if ($cat = $request->query('category')) {
            $query->whereHas('categories', fn ($c) => $c->where('slug', $cat));
        }

        $books = $query->latest('published_at')->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('storefront.books.index', compact('books', 'categories'));
    }

    public function show(Book $book): View
    {
        abort_unless($book->status === BookStatus::Published->value, 404);

        $book->load([
            'authors',
            'images',
            'publisher',
            'categories',
            'reviews' => fn ($r) => $r->where('status', 'approved')->latest(),
        ]);

        $related = Book::query()
            ->published()
            ->with(['authors', 'images'])
            ->where('id', '!=', $book->id)
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $book->categories->pluck('id')))
            ->limit(4)
            ->get();

        return view('storefront.books.show', compact('book', 'related'));
    }

    /**
     * Lightweight JSON search endpoint used by the storefront search overlay.
     */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        $books = Book::query()
            ->published()
            ->with(['authors:id,name', 'images:id,book_id,path,is_primary,sort_order'])
            ->withReviewAggregates()
            ->when($term !== '', function ($query) use ($term): void {
                $query->where(function ($where) use ($term): void {
                    $where->where('title', 'like', "%{$term}%")
                        ->orWhere('subtitle', 'like', "%{$term}%")
                        ->orWhere('isbn', 'like', "%{$term}%")
                        ->orWhereHas('authors', fn ($a) => $a->where('name', 'like', "%{$term}%"));
                });
            })
            ->latest('published_at')
            ->limit(12)
            ->get();

        return response()->json([
            'books' => BookSummaryResource::collection($books)->resolve($request),
        ]);
    }
}
