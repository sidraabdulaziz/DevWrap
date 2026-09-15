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
  @stack('styles')
</head>
<body>

{{-- ========== LIGHT PREMIUM NAVBAR ========== --}}
<header class="navbar">
  <div class="container navbar-inner">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="navbar-brand">
      @if(!empty($siteLogo))
        <img src="{{ $siteLogo }}" alt="{{ $siteName ?? 'Logo' }}" class="navbar-logo">
      @else
        <span class="navbar-logo-mark">◆</span>
        <span class="navbar-logo-text">{{ $siteName ?? 'SourceWrap' }}</span>
      @endif
    </a>

    {{-- Center Links --}}
    <nav class="navbar-links" id="navbarLinks">
      <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
      <a href="{{ route('categories') }}" class="nav-link {{ request()->routeIs('categories') ? 'active' : '' }}">Categories</a>
      @foreach($navPages ?? [] as $np)
        <a href="{{ route('page.show', $np->slug) }}" class="nav-link">{{ $np->title }}</a>
      @endforeach
      <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    </nav>

    {{-- Right Actions --}}
    <div class="navbar-actions">
      <a href="{{ route('cart.index') }}" class="nav-icon" title="Cart">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        @if(($navCounts['cart'] ?? 0) > 0)
          <span class="nav-badge">{{ $navCounts['cart'] }}</span>
        @endif
      </a>

      @auth
        <a href="{{ route('wishlist') }}" class="nav-icon" title="Wishlist">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
          @if(($navCounts['wishlist'] ?? 0) > 0)
            <span class="nav-badge">{{ $navCounts['wishlist'] }}</span>
          @endif
        </a>

        <a href="{{ route('user.dashboard') }}" class="nav-icon" title="Account">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>

        @if(auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="nav-btn nav-btn-soft">Admin</a>
        @endif

        <form action="{{ route('logout') }}" method="POST" style="display:inline">
          @csrf
          <button type="submit" class="nav-btn nav-btn-primary">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="nav-btn nav-btn-ghost">Login</a>
        <a href="{{ route('register') }}" class="nav-btn nav-btn-primary">Sign up</a>
      @endauth

      <button class="nav-burger" id="navBurger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

@if(session('success'))
  <div class="container" style="padding-top:16px">
    <div class="flash flash-ok">{{ session('success') }}</div>
  </div>
@endif
@if(session('error'))
  <div class="container" style="padding-top:16px">
    <div class="flash flash-err">{{ session('error') }}</div>
  </div>
@endif

<main class="main">
  @yield('content')
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand-block">
        <a href="{{ route('home') }}" class="navbar-brand">
          @if(!empty($siteLogo))
            <img src="{{ $siteLogo }}" alt="" class="navbar-logo">
          @else
            <span class="navbar-logo-mark">◆</span>
            <span class="navbar-logo-text" style="color:#0f172a">{{ $siteName ?? 'SourceWrap' }}</span>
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
          @auth
            <a href="{{ route('user.tickets') }}">Support tickets</a>
          @endauth
          <a href="{{ route('page.show', 'faq') }}">FAQ</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© {{ date('Y') }} {{ $siteName ?? 'SourceWrap' }}. All rights reserved.</p>
    </div>
  </div>
</footer>

<script>
  const burger = document.getElementById('navBurger');
  const links = document.getElementById('navbarLinks');
  burger?.addEventListener('click', () => {
    burger.classList.toggle('open');
    links?.classList.toggle('open');
  });
</script>
<script src="{{ asset('js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
