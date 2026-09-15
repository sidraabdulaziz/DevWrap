@extends('layouts.user')
@section('title', 'Wishlist')
@section('user-content')
<h2>Wishlist</h2>
<div class="products-grid mt-16">
  @forelse($products ?? collect() as $p)
    <article class="product-card">
      <div class="product-thumb">{{ $p->category->icon ?? '📦' }}</div>
      <div class="product-body">
        <h3 class="product-title"><a href="{{ route('products.show', $p->id) }}">{{ $p->title }}</a></h3>
        <div class="product-footer">
          <div class="product-price">{!! \App\Helpers\Currency::format($p->price) !!}</div>
          <form action="{{ route('wishlist.destroy', $p->id) }}" method="POST">@csrf @method('DELETE')
            <button class="btn btn-secondary btn-sm" type="submit">Remove</button>
          </form>
        </div>
      </div>
    </article>
  @empty
    <p class="muted">Wishlist is empty.</p>
  @endforelse
</div>
@endsection
