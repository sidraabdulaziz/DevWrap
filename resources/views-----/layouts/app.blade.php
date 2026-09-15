<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', $siteName ?? 'SourceWrap') — {{ $siteName ?? 'SourceWrap' }}</title>
  @php $fav = \App\Models\Setting::get('site_favicon'); @endphp
  @if($fav)<link rel="icon" href="{{ asset('storage/'.$fav) }}">@endif
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="site-header">
  <div class="container header-bar">
    <a href="{{ route('home') }}" class="brand">
      @if(!empty($siteLogo))
        <img src="{{ $siteLogo }}" alt="{{ $siteName ?? 'Logo' }}" class="brand-img">
      @else
        <span class="brand-mark">◆</span>
        <span class="brand-name">{{ $siteName ?? 'SourceWrap' }}</span>
      @endif
    </a>

    <nav class="main-nav">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
      <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'is-active' : '' }}">Products</a>
      <a href="{{ route('categories') }}">Categories</a>
      @foreach($navPages ?? [] as $np)
        <a href="{{ route('page.show', $np->slug) }}">{{ $np->title }}</a>
      @endforeach
      <a href="{{ route('contact') }}">Contact</a>
    </nav>

    <div class="header-actions">
      <a href="{{ route('cart.index') }}" class="icon-btn" title="Cart" aria-label="Cart">
        <span class="icon">🛒</span>
        @if(($navCounts['cart'] ?? 0) > 0)<span class="count">{{ $navCounts['cart'] }}</span>@endif
      </a>
      @auth
        <a href="{{ route('wishlist') }}" class="icon-btn" title="Wishlist">
          <span class="icon">♡</span>
          @if(($navCounts['wishlist'] ?? 0) > 0)<span class="count">{{ $navCounts['wishlist'] }}</span>@endif
        </a>
        <a href="{{ route('user.tickets') }}" class="icon-btn" title="Support">
          <span class="icon">💬</span>
          @if(($navCounts['user_open_tickets'] ?? 0) > 0)<span class="count warn">{{ $navCounts['user_open_tickets'] }}</span>@endif
        </a>
        <a href="{{ route('user.dashboard') }}" class="icon-btn" title="Account"><span class="icon">👤</span></a>
        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm">Admin
            @if((($navCounts['pending_orders'] ?? 0) + ($navCounts['open_tickets'] ?? 0)) > 0)
              <span class="count">{{ ($navCounts['pending_orders'] ?? 0) + ($navCounts['open_tickets'] ?? 0) }}</span>
            @endif
          </a>
        @endif
        <form action="{{ route('logout') }}" method="POST" class="inline-form">@csrf
          <button type="submit" class="btn btn-dark btn-sm">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Login</a>
        <a href="{{ route('register') }}" class="btn btn-dark btn-sm">Sign up</a>
      @endauth
      <button class="menu-toggle" type="button" aria-label="Menu">☰</button>
    </div>
  </div>
</header>

@if(session('success'))
  <div class="container flash-wrap"><div class="flash flash-ok">{{ session('success') }}</div></div>
@endif
@if(session('error'))
  <div class="container flash-wrap"><div class="flash flash-err">{{ session('error') }}</div></div>
@endif

<main class="main">
  @yield('content')
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand-block">
        <a href="{{ route('home') }}" class="brand">
          @if(!empty($siteLogo))
            <img src="{{ $siteLogo }}" alt="" class="brand-img">
          @else
            <span class="brand-mark">◆</span>
            <span class="brand-name">{{ $siteName ?? 'SourceWrap' }}</span>
          @endif
        </a>
        <p class="footer-tag">{{ $siteTagline ?? 'Premium digital products for creators.' }}</p>
      </div>
      <div class="footer-cols">
        <div class="footer-col">
          <h5>Shop</h5>
          <a href="{{ route('products.index') }}">Products</a>
          <a href="{{ route('categories') }}">Categories</a>
          <a href="{{ route('cart.index') }}">Cart</a>
        </div>
        <div class="footer-col">
          <h5>Company</h5>
          @foreach($footerPages ?? [] as $fp)
            <a href="{{ route('page.show', $fp->slug) }}">{{ $fp->title }}</a>
          @endforeach
        </div>
        <div class="footer-col">
          <h5>Help</h5>
          <a href="{{ route('contact') }}">Contact</a>
          @auth<a href="{{ route('user.tickets') }}">Support tickets</a>@endauth
          <a href="{{ route('page.show', 'faq') }}">FAQ</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© {{ date('Y') }} {{ $siteName ?? 'SourceWrap' }}. All rights reserved.</p>
    </div>
  </div>
</footer>
<script src="{{ asset('js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
