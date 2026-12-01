@extends('layouts.storefront')
@section('title','Order Confirmed - Nakala Supply')
@section('content')
<section class="section"><div class="container" style="max-width:760px">
  <div class="card" style="padding:28px">
    <h1 style="margin:0 0 8px;font-size:2rem">Order confirmed</h1>
    <p class="muted">Thank you. Your order <strong style="color:var(--ink)">{{ $order->order_number }}</strong> has been placed.</p>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:20px 0">
      <div><div class="muted" style="font-size:12px">Status</div><strong>{{ str_replace('_',' ',$order->status) }}</strong></div>
      <div><div class="muted" style="font-size:12px">Payment</div><strong>{{ str_replace('_',' ',$order->payment_status) }}</strong></div>
      <div><div class="muted" style="font-size:12px">Total</div><strong>TZS {{ number_format((float)$order->grand_total) }}</strong></div>
    </div>
    <table><thead><tr><th>Item</th><th>Qty</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->book_title }}</td><td>{{ $item->quantity }}</td><td>TZS {{ number_format((float)$item->line_total) }}</td></tr>@endforeach</tbody></table>
    <div style="margin-top:18px;display:flex;gap:10px"><a class="btn btn-primary" href="{{ route('books.index') }}">Continue shopping</a><a class="btn btn-outline" href="{{ route('home') }}">Home</a></div>
  </div>
</div></section>
@endsection
