@extends('layouts.storefront')
@section('title','Nakala Supply — Books & Publications')

@section('content')
{{-- ================= HERO ================= --}}
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <div class="hero-eyebrow" data-i18n="hero.eyebrow">Bookstore Nakala Supply</div>

      <h1 class="hero-title">
        <span data-i18n="hero.t1">Best sellers with</span><br>
        <span class="hero-off">
          <span data-i18n="hero.off">40% off</span>
          <svg class="off-ring" viewBox="0 0 300 100" preserveAspectRatio="none" pathLength="1" aria-hidden="true">
            <ellipse cx="150" cy="50" rx="144" ry="42"></ellipse>
          </svg>
        </span>
        <span data-i18n="hero.t2">+ free shipping</span>
      </h1>

      <div class="hero-actions">
        <button class="btn btn-primary" id="heroBuy" data-i18n="hero.cta">BUY NOW</button>
        <span class="pill" data-i18n="hero.b1">Only until 11/12</span>
        <span class="pill" data-i18n="hero.b2">Online purchases only</span>
      </div>

      <p class="hero-fine" data-i18n="hero.fine">*Valid for purchases over TZS 100,000</p>
    </div>

    <div class="hero-art" aria-hidden="true">
      <div class="shelf">
        <span class="spine" style="--h:132px;--c:#7C4B3A"></span>
        <span class="spine" style="--h:176px;--c:#2F5D50"></span>
        <span class="spine" style="--h:154px;--c:#B8452F"></span>
        <span class="spine" style="--h:198px;--c:#3E4A7A"></span>
        <span class="spine" style="--h:142px;--c:#C79A3C"></span>
        <span class="spine" style="--h:186px;--c:#6B3E63"></span>
        <span class="spine" style="--h:150px;--c:#2C6E6A"></span>
        <span class="spine" style="--h:170px;--c:#8C4A2F"></span>
        <span class="spine" style="--h:136px;--c:#4A5C34"></span>
      </div>
      <div class="shelf-line"></div>
    </div>
  </div>
</section>

{{-- ================= BEST SELLERS ================= --}}
<section class="section" id="bestsellers">
  <div class="container">
    <div class="section-head">
      <div>
        <h2 class="section-title" data-i18n="best.title">Best sellers</h2>
        <p class="section-sub" data-i18n="best.sub">Hand-picked titles our readers can’t put down</p>
      </div>
      <div class="section-tools">
        <button class="icon-btn track-arrow" id="trackPrev" aria-label="Previous" data-i18n-aria="aria.prev">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg>
        </button>
        <button class="icon-btn track-arrow" id="trackNext" aria-label="Next" data-i18n-aria="aria.next">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m10 6 6 6-6 6"/></svg>
        </button>
        <a class="view-all" href="{{ route('books.index') }}">
          <span data-i18n="best.all">View all</span>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </div>

    <div class="track" id="bookTrack" aria-live="polite">
      @forelse($nakalaBooks as $book)
        <article class="book-card" data-id="{{ $book['id'] }}">
          <div class="cover-wrap">
            <div class="cover" style="background:{{ $book['cover']['bg'] }};color:{{ $book['cover']['fg'] }}">
              <span class="cover-deco" style="background:{{ $book['cover']['deco'] }}"></span>
              <span class="cover-kicker">{{ $book['kicker'] }}</span>
              <span class="cover-title">{{ $book['title'] }}</span>
              <span class="cover-author">{{ $book['author'] }}</span>
            </div>
            <button class="wish-btn" type="button" data-wish="{{ $book['id'] }}" aria-label="Add to wishlist" aria-pressed="false">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A3.9 3.9 0 0 1 12 7.9 3.9 3.9 0 0 1 19 10.7C19 15.6 12 20 12 20z"/></svg>
            </button>
            @if($book['tag'])<span class="cover-tag">{{ $book['tag'] }}</span>@endif
          </div>
          <div class="book-meta">
            <h3 class="book-title">{{ $book['title'] }}</h3>
            <p class="book-author">{{ $book['author'] }}</p>
            <div class="rating">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.6 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3-5.8 3 1.1-6.5L2.6 9.4l6.5-.9z"/></svg>
              <b>{{ number_format($book['rating'], 1) }}</b>
              <span>({{ number_format($book['reviews']) }})</span>
            </div>
            <div class="price-row">
              <span class="price">TZS {{ number_format($book['price']) }}</span>
              @if($book['old'] > $book['price'])<span class="price-old">TZS {{ number_format($book['old']) }}</span>@endif
            </div>
            <button class="btn btn-sm add-btn" type="button" data-add="{{ $book['id'] }}"><span data-i18n="card.add">Add to cart</span></button>
          </div>
        </article>
      @empty
        <p class="muted" style="padding:24px 0">No books published yet. Add books from the admin dashboard.</p>
      @endforelse
    </div>
  </div>
</section>

{{-- ================= CATEGORIES ================= --}}
<section class="section" id="categories" style="padding-top:0">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title" data-i18n="cat.title">Browse by category</h2>
    </div>
    <div class="cat-scroll" id="catScroll">
      @foreach($categories as $category)
        <a class="chip" href="{{ route('books.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= NEWSLETTER ================= --}}
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="newsletter">
      <div>
        <h2 data-i18n="news.title">Join the reading list</h2>
        <p data-i18n="news.text">New arrivals, offers and staff picks — once a week.</p>
      </div>
      <form class="news-form" id="newsForm" novalidate>
        <label class="sr-only" for="newsEmail" data-i18n="news.ph">Your email address</label>
        <input id="newsEmail" type="email" required autocomplete="email" data-i18n-ph="news.ph" placeholder="Your email address">
        <button class="btn" type="submit" data-i18n="news.btn">Subscribe</button>
      </form>
    </div>
  </div>
</section>
@endsection
