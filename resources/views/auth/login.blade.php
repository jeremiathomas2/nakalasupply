@extends('layouts.storefront')
@section('title','Login - Nakala Supply')
@section('content')
<div class="container">
  <div class="auth-wrap">
    <h1 style="margin:0 0 6px;font-size:1.8rem">Welcome back</h1>
    <p class="muted" style="margin:0 0 20px">Sign in to your Nakala Supply account.</p>
    <form method="POST" action="{{ route('login.store') }}">
      @csrf
      <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
      <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
      <label style="display:flex;gap:8px;align-items:center;font-size:14px;margin-bottom:16px"><input type="checkbox" name="remember"> Remember me</label>
      <button class="btn btn-primary" type="submit" style="width:100%">Sign in</button>
    </form>
    <p class="muted" style="margin:16px 0 0;font-size:14px">No account? <a href="{{ route('register') }}" style="color:var(--brand);font-weight:600">Register</a></p>
  </div>
</div>
@endsection
