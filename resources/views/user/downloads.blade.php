@extends('layouts.user')
@section('title', 'Downloads')
@section('user-content')
<h2>Downloads</h2>
<p class="muted mb-20">Approved orders only.</p>
@forelse($orders as $order)
  <div class="card mb-16">
    <div class="row-between mb-16">
      <strong>{{ $order->order_number }}</strong>
      <span class="text-sm muted">{{ $order->created_at->format('d M Y') }}</span>
    </div>
    @foreach($order->items as $item)
      <div class="item-row" style="padding:8px 0;border-top:1px solid var(--line-2)">
        <span>{{ $item->product_title }}</span>
        <a href="{{ route('user.orders.download', [$order->id, $item->id]) }}" class="btn btn-success btn-sm">⬇️ Download</a>
      </div>
    @endforeach
  </div>
@empty
  <div class="alert alert-info">No downloads yet.</div>
@endforelse
@endsection
