@extends('layouts.app')
@section('content')
<section class="dash-section">
  <div class="container">
    <div class="dash-layout">
      <aside class="dash-sidebar">
        <div class="dash-user">
          <div class="dash-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
          <div>
            <strong>{{ auth()->user()->name }}</strong>
            <div class="text-sm muted">{{ auth()->user()->email }}</div>
          </div>
        </div>
        <nav class="dash-nav">
          <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">📦 My Orders</a>
          <a href="{{ route('user.downloads') }}" class="{{ request()->routeIs('user.downloads*') ? 'active' : '' }}">⬇️ Downloads</a>
          <a href="{{ route('wishlist') }}">♡ Wishlist
            @if(($navCounts['wishlist'] ?? 0) > 0)<span class="nav-badge">{{ $navCounts['wishlist'] }}</span>@endif
          </a>
          <a href="{{ route('user.tickets') }}" class="{{ request()->routeIs('user.tickets*') ? 'active' : '' }}">💬 Support
            @if(($navCounts['user_open_tickets'] ?? 0) > 0)<span class="nav-badge orange">{{ $navCounts['user_open_tickets'] }}</span>@endif
          </a>
          <a href="{{ route('user.affiliate') }}">🤝 Affiliate</a>
          <a href="{{ route('user.withdraw') }}">💸 Withdraw</a>
          <a href="{{ route('user.profile') }}">👤 Profile</a>
          <a href="{{ route('home') }}">🏠 Store</a>
        </nav>
      </aside>
      <div class="dash-content">
        @if(session('success'))<div class="alert alert-success mb-16">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-warning mb-16">{{ session('error') }}</div>@endif
        @yield('user-content')
      </div>
    </div>
  </div>
</section>
@endsection
