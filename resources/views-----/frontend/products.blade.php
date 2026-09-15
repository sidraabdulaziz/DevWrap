@extends('layouts.app')
@section('title', 'Products')
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container">
    <div class="section-header">
      <span class="label">Catalog</span>
      <h2>All products</h2>
    </div>
    <form method="GET" action="{{ route('products.index') }}" class="filters-bar">
      <div class="filter-group">
        <a href="{{ route('products.index') }}" class="filter-btn {{ !request('cat') ? 'active' : '' }}">All</a>
        @foreach($categories as $c)
          <a href="{{ route('products.index', ['cat' => $c->slug]) }}" class="filter-btn {{ request('cat')==$c->slug ? 'active' : '' }}">{{ $c->name }}</a>
        @endforeach
      </div>
      <div class="row-between" style="gap:10px">
        <div class="search-box">
          <span>🔍</span>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products...">
        </div>
        <select name="sort" onchange="this.form.submit()" class="form-group" style="margin:0;height:42px;padding:0 12px;border-radius:11px;border:1.5px solid var(--line)">
          <option value="newest" @selected(request('sort','newest')=='newest')>Newest</option>
          <option value="price_asc" @selected(request('sort')=='price_asc')>Price ↑</option>
          <option value="price_desc" @selected(request('sort')=='price_desc')>Price ↓</option>
          <option value="popular" @selected(request('sort')=='popular')>Popular</option>
        </select>
      </div>
    </form>

    <div class="products-grid">
      @forelse($products as $p)
        <article class="product-card">
          <div class="product-thumb">
            {{ $p->category->icon ?? '📦' }}
            @if($p->badge)<span class="badge badge-danger">{{ $p->badge }}</span>@endif
          </div>
          <div class="product-body">
            <div class="product-cat">{{ $p->category->name ?? '' }}</div>
            <h3 class="product-title"><a href="{{ route('products.show', $p->id) }}">{{ $p->title }}</a></h3>
            <p class="product-desc">{{ Str::limit($p->description, 80) }}</p>
            <div class="product-footer">
              <div class="product-price">{!! \App\Helpers\Currency::format($p->price) !!}</div>
              <a href="{{ route('products.show', $p->id) }}" class="btn btn-primary btn-sm">View</a>
            </div>
          </div>
        </article>
      @empty
        <p class="muted">No products found.</p>
      @endforelse
    </div>
    <div class="mt-16">{{ $products->links() }}</div>
  </div>
</section>
@endsection
