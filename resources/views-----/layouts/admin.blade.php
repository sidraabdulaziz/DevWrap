<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin') — {{ $siteName ?? 'SourceWrap' }}</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-logo">
      @if(!empty($siteLogo))
        <img src="{{ $siteLogo }}" alt="">
      @else
        <div class="logo-icon">◆</div>
      @endif
      <div>
        <span>{{ $siteName ?? 'SourceWrap' }}</span>
        <small>Admin Panel</small>
      </div>
    </div>
    <nav class="admin-nav">
      <div class="nav-label">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="icon">📊</span> Dashboard</a>
      <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
        <span class="icon">📦</span> Orders
        @if(($navCounts['pending_orders'] ?? 0) > 0)<span class="nav-badge orange">{{ $navCounts['pending_orders'] }}</span>@endif
      </a>
      <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}"><span class="icon">🛍️</span> Products</a>
      <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}"><span class="icon">📁</span> Categories</a>
      <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews*') ? 'active' : '' }}"><span class="icon">⭐</span> Reviews</a>
      <a href="{{ route('admin.coupons') }}" class="{{ request()->routeIs('admin.coupons*') ? 'active' : '' }}"><span class="icon">🎟️</span> Coupons</a>
      <a href="{{ route('admin.withdraws') }}" class="{{ request()->routeIs('admin.withdraws*') ? 'active' : '' }}">
        <span class="icon">💸</span> Withdraws
        @if(($navCounts['pending_withdraws'] ?? 0) > 0)<span class="nav-badge">{{ $navCounts['pending_withdraws'] }}</span>@endif
      </a>
      <a href="{{ route('admin.tickets') }}" class="{{ request()->routeIs('admin.tickets*') ? 'active' : '' }}">
        <span class="icon">💬</span> Tickets
        @if(($navCounts['open_tickets'] ?? 0) > 0)<span class="nav-badge">{{ $navCounts['open_tickets'] }}</span>@endif
      </a>
      <a href="{{ route('admin.pages') }}" class="{{ request()->routeIs('admin.pages*') ? 'active' : '' }}"><span class="icon">📄</span> Pages</a>
      <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}"><span class="icon">👥</span> Users</a>
      <div class="nav-label">System</div>
      <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}"><span class="icon">⚙️</span> Settings</a>
      <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><span class="icon">📈</span> Reports</a>
      <a href="{{ route('home') }}"><span class="icon">🏠</span> Storefront</a>
      <form action="{{ route('logout') }}" method="POST">@csrf
        <button type="submit" class="btn btn-secondary btn-sm" style="width:100%;margin-top:8px">🚪 Logout</button>
      </form>
    </nav>
    <div class="admin-sidebar-footer">
      <div class="admin-user-mini">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div class="info"><h5>{{ auth()->user()->name }}</h5><p>{{ auth()->user()->email }}</p></div>
      </div>
    </div>
  </aside>
  <main class="admin-main">
    @if(session('success'))<div class="alert alert-success mb-16">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-warning mb-16">{{ session('error') }}</div>@endif
    @yield('content')
  </main>
</div>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
