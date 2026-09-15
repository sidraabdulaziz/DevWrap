@extends('layouts.app')
@section('title', 'Cart')
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container">
    <div class="section-header" style="text-align:left"><h2>🛒 Your cart</h2></div>
    @if($products->isEmpty())
      <div class="alert alert-info">Cart is empty. <a href="{{ route('products.index') }}" style="color:var(--brand);font-weight:700">Browse products</a></div>
    @else
    <div class="checkout-grid">
      <div class="card" style="padding:0;overflow:hidden">
        <table class="data-table" style="border:0;box-shadow:none">
          <thead><tr><th>Product</th><th>Price</th><th></th></tr></thead>
          <tbody>
          @foreach($products as $p)
            <tr>
              <td><strong>{{ $p->title }}</strong><br><span class="text-sm muted">{{ $p->category->name ?? '' }}</span></td>
              <td>{!! \App\Helpers\Currency::format($p->price) !!}</td>
              <td>
                <form action="{{ route('cart.remove', $p->id) }}" method="POST">@csrf @method('DELETE')
                  <button class="btn btn-secondary btn-sm" type="submit">Remove</button>
                </form>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>
      <div>
        <div class="card sticky-card">
          <h2 style="font-size:1.1rem;margin-bottom:12px">Summary</h2>
          <div class="summary-item"><span>Subtotal</span><span>{!! \App\Helpers\Currency::format($subtotal) !!}</span></div>
          @if($discount > 0)
            <div class="summary-item"><span>Discount</span><span style="color:var(--mint)">− {!! \App\Helpers\Currency::format($discount) !!}</span></div>
          @endif
          <div class="summary-item total"><span>Total</span><span class="val">{!! \App\Helpers\Currency::format($total) !!}</span></div>
          @auth
            <form method="POST" action="{{ route('cart.coupon') }}" class="row-between mt-16" style="gap:8px">
              @csrf
              <input name="code" placeholder="Coupon" style="flex:1;height:40px;padding:0 12px;border-radius:10px;border:1.5px solid var(--line)">
              <button class="btn btn-secondary btn-sm" type="submit">Apply</button>
            </form>
            @if($coupon)
              <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mt-16">@csrf @method('DELETE')
                <button class="btn btn-secondary btn-sm" type="submit">Remove coupon</button>
              </form>
            @endif
            <a href="{{ route('checkout') }}" class="btn btn-primary btn-block btn-lg mt-16">Checkout →</a>
          @else
            <div class="alert alert-info mt-16">Please <a href="{{ route('login') }}" style="color:var(--brand);font-weight:700">login</a> to checkout.</div>
          @endauth
        </div>
      </div>
    </div>
    @endif
  </div>
</section>
@endsection
