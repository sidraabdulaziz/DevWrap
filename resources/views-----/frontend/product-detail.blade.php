@extends('layouts.app')
@section('title', $product->title)
@section('content')
<section class="detail-section">
  <div class="container">
    <div class="detail-grid">
      <div class="detail-gallery">{{ $product->category->icon ?? '📦' }}</div>
      <div class="detail-info">
        <div class="detail-meta">
          <span class="badge badge-primary">{{ $product->category->name ?? '' }}</span>
          @if($product->badge)<span class="badge badge-danger">{{ $product->badge }}</span>@endif
        </div>
        <h1>{{ $product->title }}</h1>

        <div class="rating-row">
          <span class="stars">
            @php $full = (int) floor($avgRating); $half = ($avgRating - $full) >= 0.5; @endphp
            @for($i = 1; $i <= 5; $i++)
              @if($i <= $full)★@elseif($i == $full + 1 && $half)☆@else☆@endif
            @endfor
          </span>
          <strong>{{ number_format($avgRating, 1) }}</strong>
          <span class="muted text-sm">({{ $reviewsCount }} reviews)</span>
        </div>

        <div class="detail-price">
          @if($product->compare_price)
            <span class="old muted" style="text-decoration:line-through;margin-right:8px">{!! \App\Helpers\Currency::format($product->compare_price) !!}</span>
          @endif
          {!! \App\Helpers\Currency::format($product->price) !!}
        </div>

        <p class="detail-desc">{{ $product->description }}</p>

        <div class="actions-bar">
          @auth
            <form action="{{ route('cart.add', $product->id) }}" method="POST">@csrf
              <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
            </form>
            <a href="{{ route('checkout', ['product' => $product->id]) }}" class="btn btn-secondary btn-lg">Buy Now</a>
            <form action="{{ route('wishlist.store') }}" method="POST">@csrf
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <button type="submit" class="btn btn-outline btn-lg">♡ Wishlist</button>
            </form>
            @if($product->demo_url)
              <a href="{{ $product->demo_url }}" target="_blank" class="btn btn-outline btn-lg">Live Demo</a>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login to Buy</a>
            <a href="{{ route('login') }}" class="btn btn-secondary btn-lg">♡ Wishlist</a>
          @endauth
        </div>
        @guest
          <div class="alert alert-info mt-16">Login required to purchase or review.</div>
        @endguest
      </div>
    </div>

    <div class="mt-16" style="margin-top:48px">
      <div class="section-header" style="text-align:left;margin-bottom:24px">
        <span class="label">Reviews</span>
        <h2>Customer Reviews</h2>
      </div>

      @auth
        <div class="card mb-24">
          <h3 class="mb-16">{{ $userReview ? 'Update your review' : 'Write a review' }}</h3>
          <p class="text-sm muted mb-16">Available after your purchase is approved.</p>
          <form method="POST" action="{{ route('reviews.store', $product->id) }}">
            @csrf
            <div class="form-group">
              <label>Your rating *</label>
              <div class="star-input">
                @for($i = 1; $i <= 5; $i++)
                  <label>
                    <input type="radio" name="rating" value="{{ $i }}" {{ old('rating', $userReview->rating ?? 5) == $i ? 'checked' : '' }} style="display:none" required>
                    <span class="star-pick {{ $i <= old('rating', $userReview->rating ?? 5) ? 'on' : '' }}" data-v="{{ $i }}">★</span>
                  </label>
                @endfor
              </div>
            </div>
            <div class="form-group">
              <label>Comment</label>
              <textarea name="comment" rows="3" placeholder="Share your experience...">{{ old('comment', $userReview->comment ?? '') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Review</button>
          </form>
        </div>
      @else
        <div class="alert alert-info mb-24"><a href="{{ route('login') }}" style="color:var(--brand);font-weight:700">Login</a> to write a review.</div>
      @endauth

      @forelse($reviews as $review)
        <div class="card review-card">
          <div class="row-between">
            <div>
              <strong>{{ $review->user->name ?? 'User' }}</strong>
              <div class="stars">@for($i=1;$i<=5;$i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor</div>
            </div>
            <span class="text-sm muted">{{ $review->created_at->diffForHumans() }}</span>
          </div>
          @if($review->comment)<p class="prose mt-16" style="margin-top:8px">{{ $review->comment }}</p>@endif
        </div>
      @empty
        <p class="muted">No reviews yet. Be the first!</p>
      @endforelse
      <div class="mt-16">{{ $reviews->links() }}</div>
    </div>
  </div>
</section>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.star-pick').forEach(star => {
  star.addEventListener('click', function () {
    const v = parseInt(this.dataset.v);
    document.querySelectorAll('.star-pick').forEach(s => {
      s.classList.toggle('on', parseInt(s.dataset.v) <= v);
    });
    this.closest('label').querySelector('input').checked = true;
  });
});
</script>
@endpush
