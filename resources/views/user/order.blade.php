@extends('layouts.user')
@section('title', 'Order '.$order->order_number)
@section('user-content')
<div class="page-head">
  <div>
    <h2>{{ $order->order_number }}</h2>
    <p>
      <span class="badge badge-{{ $order->status==='approved'?'success':($order->status==='pending'?'warning':'danger') }}">{{ ucfirst($order->status) }}</span>
      · {{ $order->created_at->format('d M Y H:i') }}
    </p>
  </div>
</div>
<div class="card mb-20">
  <div class="summary-item"><span>Subtotal</span><span>{!! \App\Helpers\Currency::format($order->subtotal ?? $order->amount) !!}</span></div>
  @if(($order->discount ?? 0) > 0)
    <div class="summary-item"><span>Discount</span><span>− {!! \App\Helpers\Currency::format($order->discount) !!}</span></div>
  @endif
  <div class="summary-item total"><span>Total</span><span class="val">{!! \App\Helpers\Currency::format($order->amount) !!}</span></div>
  <p class="text-sm muted mt-16">TID: <code>{{ $order->transaction_id }}</code></p>
  @if($order->admin_note)<div class="alert alert-info mt-16">Admin note: {{ $order->admin_note }}</div>@endif
</div>
<h3 class="mb-16">Items</h3>
@foreach($order->items as $item)
  <div class="card item-row">
    <div><strong>{{ $item->product_title }}</strong><br><span class="text-sm muted">{!! \App\Helpers\Currency::format($item->price) !!}</span></div>
    @if($order->isApproved())
      <a href="{{ route('user.orders.download', [$order->id, $item->id]) }}" class="btn btn-success btn-sm">⬇️ Download</a>
    @else
      <span class="download-btn disabled">⏳ Pending</span>
    @endif
  </div>
@endforeach
@endsection
