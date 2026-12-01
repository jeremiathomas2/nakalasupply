@extends('layouts.storefront')
@section('title','Books - Nakala Supply')
@section('content')
<section class="section"><div class="container">
  <div class="section-head">
    <div><h1 class="section-title">All books</h1><p class="muted">Browse our catalogue.</p></div>
    <form method="GET" action="{{ route('books.index') }}" style="display:flex;gap:8px;flex-wrap:wrap">
      <input name="q" value="{{ request('q') }}" placeholder="Search title or ISBN" style="padding:10px 12px;border-radius:999px;border:1px solid var(--border-strong);background:var(--surface)">
      <select name="category" style="padding:10px 12px;border-radius:999px;border:1px solid var(--border-strong);background:var(--surface)">
        <option value="">All categories</option>
        @foreach($categories as $cat)<option value="{{ $cat->slug }}" @selected(request('category')===$cat->slug)>{{ $cat->name }}</option>@endforeach
      </select>
      <button class="btn btn-sm btn-primary" type="submit">Search</button>
    </form>
  </div>
  <div class="grid grid-4">
    @forelse($books as $book)
      <article class="card">
        <a href="{{ route('books.show', $book->slug) }}" class="book-cover"><div><div style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;opacity:.7;margin-bottom:8px">{{ $book->format }}</div><div style="font-size:15px;line-height:1.25">{{ $book->title }}</div></div></a>
        <div class="book-body">
          <h3 class="book-title"><a href="{{ route('books.show', $book->slug) }}">{{ $book->title }}</a></h3>
          <p class="book-author">{{ $book->authors->pluck('name')->join(', ') ?: 'Unknown author' }}</p>
          <div><span class="price">TZS {{ number_format((float)($book->sale_price ?? $book->price)) }}</span>@if($book->sale_price)<span class="price-old">TZS {{ number_format((float)$book->price) }}</span>@endif</div>
          <form method="POST" action="{{ route('cart.add') }}" style="margin-top:10px">@csrf<input type="hidden" name="book_id" value="{{ $book->id }}"><button class="btn btn-sm btn-outline" type="submit">Add to cart</button></form>
        </div>
      </article>
    @empty
      <div class="card" style="padding:20px">No books found.</div>
    @endforelse
  </div>
  <div style="margin-top:20px">{{ $books->links() }}</div>
</div></section>
@endsection
