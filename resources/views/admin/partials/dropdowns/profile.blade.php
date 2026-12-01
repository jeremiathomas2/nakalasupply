@auth
@php
  $nsUser = auth()->user();
  $nsInitials = \Illuminate\Support\Str::of($nsUser->name)->explode(' ')->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
  $nsRole = $nsUser->getRoleNames()->first() ?? 'Admin';
@endphp
{{-- Header profile dropdown. --}}
<div class="wrap">
  <button class="avatar" id="profileBtn" type="button" aria-haspopup="true" aria-expanded="false" title="{{ $nsUser->name }}">
    {{ $nsInitials }}
  </button>
  <div class="menu" id="profileMenu" role="menu" hidden>
    <div class="menu-user">
      <div class="avatar sm">{{ $nsInitials }}</div>
      <div class="who"><b>{{ $nsUser->name }}</b><span>{{ $nsRole }}</span></div>
    </div>
    <div class="menu-sep"></div>
    <button class="menu-item" type="button" data-go="dashboard">
      <svg class="i" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
      <span data-i18n="accDashboard">Dashboard</span>
    </button>
    <button class="menu-item" type="button" data-go="settings">
      <svg class="i" viewBox="0 0 24 24"><path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M14 4v4M8 10v4M16 16v4"/></svg>
      <span data-i18n="accSettings">Settings</span>
    </button>
    <button class="menu-item" type="button" data-go="access">
      <svg class="i" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg>
      <span data-i18n="accAccess">Users &amp; access</span>
    </button>
    <div class="menu-sep"></div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="menu-item" type="submit">
        <svg class="i" viewBox="0 0 24 24"><path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H3"/></svg>
        <span data-i18n="accLogout">Log out</span>
      </button>
    </form>
  </div>
</div>
@endauth
