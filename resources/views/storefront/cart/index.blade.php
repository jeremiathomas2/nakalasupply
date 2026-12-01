@extends('layouts.storefront')
@section('title','Cart - Nakala Supply')
@section('content')
<section class="section"><div class="container">
  <h1 class="section-title" style="margin-bottom:20px">Shopping cart</h1>
  @if($cart->items->isEmpty())
    <div class="card" style="padding:24px"><p class="muted">Your cart is empty.</p><a class="btn btn-primary" href="{{ route('books.index') }}" style="margin-top:12px">Browse books</a></div>
  @else
    <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">
      <div class="card" style="padding:0;overflow:auto"><table><thead><tr><th>Book</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr></thead><tbody>
        @foreach($cart->items as $item)
          <tr>
            <td><strong>{{ $item->book->title }}</strong><div class="muted" style="font-size:12px">{{ $item->book->authors->pluck('name')->join(', ') }}</div></td>
            <td>TZS {{ number_format((float)$item->unit_price) }}</td>
            <td><form method="POST" action="{{ route('cart.update',$item) }}" style="display:flex;gap:6px">@csrf @method('PATCH')<input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="20" style="width:72px;padding:6px 8px;border-radius:8px;border:1px solid var(--border-strong)"><button class="btn btn-sm btn-outline" type="submit">Update</button></form></td>
            <td>TZS {{ number_format($item->quantity*(float)$item->unit_price) }}</td>
            <td><form method="POST" action="{{ route('cart.remove',$item) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline" type="submit">Remove</button></form></td>
          </tr>
        @endforeach
      </tbody></table></div>
      <div class="card" style="padding:20px"><h2 style="font-size:18px;margin-bottom:12px">Summary</h2><div style="display:flex;justify-content:space-between;margin-bottom:8px"><span class="muted">Subtotal</span><strong>TZS {{ number_format($subtotal) }}</strong></div><div style="display:flex;justify-content:space-between;margin-bottom:16px"><span class="muted">Delivery</span><span class="muted">Calculated at checkout</span></div><a class="btn btn-primary" href="{{ route('checkout.index') }}" style="width:100%">Proceed to checkout</a></div>
    </div>
  @endif
</div></section>
@endsection
