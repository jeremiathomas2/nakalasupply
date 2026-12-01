@extends('layouts.storefront')
@section('title','Register - Nakala Supply')
@section('content')
<div class="container">
  <div class="auth-wrap">
    <h1 style="margin:0 0 6px;font-size:1.8rem">Create account</h1>
    <p class="muted" style="margin:0 0 20px">Join Nakala Supply to shop and track your orders.</p>
    <form method="POST" action="{{ route('register.store') }}">
      @csrf
      <div class="field"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
      <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div>
      <div class="field"><label for="phone">Phone (optional)</label><input id="phone" name="phone" value="{{ old('phone') }}"></div>
      <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
      <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" required></div>
      <button class="btn btn-primary" type="submit" style="width:100%">Create account</button>
    </form>
    <p class="muted" style="margin:16px 0 0;font-size:14px">Already have an account? <a href="{{ route('login') }}" style="color:var(--brand);font-weight:600">Sign in</a></p>
  </div>
</div>
@endsection
