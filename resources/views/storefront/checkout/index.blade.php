@extends('layouts.storefront')
@section('title','Checkout - Nakala Supply')
@section('content')
<section class="section"><div class="container">
  <h1 class="section-title" style="margin-bottom:20px">Checkout</h1>
  <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">
    <form method="POST" action="{{ route('checkout.place') }}" class="card" style="padding:20px">@csrf
      <h2 style="font-size:18px;margin-bottom:14px">Contact & delivery</h2>
      <div class="field"><label>Full name</label><input name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required></div>
      <div class="field"><label>Email</label><input name="customer_email" type="email" value="{{ old('customer_email', auth()->user()->email ?? '') }}" required></div>
      <div class="field"><label>Phone</label><input name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required></div>
      <div class="field"><label>Region</label><input name="region" value="{{ old('region') }}" required></div>
      <div class="field"><label>District</label><input name="district" value="{{ old('district') }}" required></div>
      <div class="field"><label>Street / Landmark</label><input name="street" value="{{ old('street') }}"></div>
      <div class="field"><label>Payment method</label><select name="payment_method" required><option value="cod">Cash on delivery</option><option value="mobile_money">Mobile money</option><option value="bank_transfer">Bank transfer</option><option value="card">Card</option></select></div>
      <button class="btn btn-primary" type="submit">Place order</button>
    </form>
    <div class="card" style="padding:20px"><h2 style="font-size:18px;margin-bottom:12px">Order summary</h2>
      @foreach($cart->items as $item)<div style="display:flex;justify-content:space-between;gap:10px;font-size:14px;padding:6px 0;border-bottom:1px solid var(--border)"><span>{{ $item->book->title }} x {{ $item->quantity }}</span><strong>TZS {{ number_format($item->quantity*(float)$item->unit_price) }}</strong></div>@endforeach
      <div style="display:flex;justify-content:space-between;margin-top:10px"><span class="muted">Subtotal</span><span>TZS {{ number_format($subtotal) }}</span></div>
      <div style="display:flex;justify-content:space-between;margin-top:6px"><span class="muted">Delivery</span><span>TZS {{ number_format($delivery) }}</span></div>
      <div style="display:flex;justify-content:space-between;margin-top:10px;font-weight:700;font-size:16px"><span>Total</span><span>TZS {{ number_format($total) }}</span></div>
    </div>
  </div>
</div></section>
@endsection
