@extends('layouts.storefront')
@section('title', $book->title.' - Nakala Supply')
@section('content')
<section class="section"><div class="container" style="display:grid;grid-template-columns:320px 1fr;gap:32px;align-items:start">
  <div class="card"><div class="book-cover" style="aspect-ratio:2/3"><div><div style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;opacity:.7;margin-bottom:8px">{{ $book->format }}</div><div style="font-size:22px;line-height:1.2">{{ $book->title }}</div></div></div></div>
  <div>
    <p class="muted" style="font-size:13px;text-transform:uppercase;letter-spacing:.08em">{{ $book->categories->pluck('name')->join(', ') }}</p>
    <h1 style="margin:6px 0 8px;font-size:clamp(1.8rem,3vw,2.8rem);line-height:1.1">{{ $book->title }}</h1>
    @if($book->subtitle)<p class="muted" style="margin-bottom:10px">{{ $book->subtitle }}</p>@endif
    <p style="margin-bottom:12px">By <strong>{{ $book->authors->pluck('name')->join(', ') ?: 'Unknown author' }}</strong>@if($book->publisher) | {{ $book->publisher->name }}@endif</p>
    <div style="font-size:1.4rem;font-weight:700;margin-bottom:16px">TZS {{ number_format((float)($book->sale_price ?? $book->price)) }} @if($book->sale_price)<span class="price-old" style="font-size:1rem">TZS {{ number_format((float)$book->price) }}</span>@endif</div>
    <p class="muted" style="margin-bottom:16px">{{ $book->description }}</p>
    <dl style="display:grid;grid-template-columns:160px 1fr;gap:8px 12px;font-size:14px;margin-bottom:20px">
      <dt class="muted">ISBN</dt><dd>{{ $book->isbn ?: 'N/A' }}</dd>
      <dt class="muted">Language</dt><dd>{{ $book->language }}</dd>
      <dt class="muted">Format</dt><dd>{{ $book->format }}</dd>
      <dt class="muted">Pages</dt><dd>{{ $book->pages ?: 'N/A' }}</dd>
      <dt class="muted">Availability</dt><dd>{{ ucfirst(str_replace('_',' ',$book->availability)) }}</dd>
    </dl>
    <button class="btn btn-primary add-btn" type="button" data-add="{{ $book->id }}"><span data-i18n="card.add">Add to cart</span></button>
  </div>
</div></section>
@endsection
