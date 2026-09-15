@extends('layouts.admin')
@section('title','Order '.$order->order_number)
@section('content')
<div class="admin-header">
  <div><h1>{{ $order->order_number }}</h1><p>{{ $order->customer_name }} · {{ $order->customer_email }} · {{ $order->customer_phone }}</p></div>
  <div style="display:flex;gap:8px">
    @if($order->isPending())
      <form action="{{ route('admin.orders.approve',$order->id) }}" method="POST">@csrf<button class="btn btn-primary btn-sm">✓ Approve</button></form>
      <form action="{{ route('admin.orders.reject',$order->id) }}" method="POST">@csrf
        <input type="hidden" name="admin_note" value="Payment not verified">
        <button class="btn btn-secondary btn-sm">✕ Reject</button>
      </form>
    @endif
  </div>
</div>
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">Rs. {{ number_format($order->amount,0) }}</div><div class="stat-label">Total</div></div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">{{ ucfirst($order->status) }}</div><div class="stat-label">Status</div></div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value" style="font-size:1rem">{{ $order->transaction_id }}</div><div class="stat-label">TID</div></div></div></div>
</div>
<div class="admin-card" style="padding:20px;margin-bottom:16px">
  <h3>Receipt</h3>
  @if($order->receipt_path)
    @php $url = asset('storage/'.$order->receipt_path); $ext = pathinfo($order->receipt_path, PATHINFO_EXTENSION); @endphp
    @if(in_array(strtolower($ext),['jpg','jpeg','png','gif','webp']))
      <img src="{{ $url }}" alt="Receipt" style="max-width:100%;max-height:420px;border-radius:8px;border:1px solid #e2e8f0">
    @else
      <a href="{{ $url }}" target="_blank" class="btn btn-secondary btn-sm">Open receipt file</a>
    @endif
  @else
    <p>No receipt uploaded.</p>
  @endif
</div>
<div class="admin-card">
  <div class="admin-card-header"><h3>Items</h3></div>
  <table class="admin-table">
    <thead><tr><th>Product</th><th>Price</th></tr></thead>
    <tbody>
    @forelse($order->items as $item)
      <tr><td>{{ $item->product_title }}</td><td>Rs. {{ number_format($item->price,0) }}</td></tr>
    @empty
      <tr><td>{{ $order->product->title ?? '—' }}</td><td>Rs. {{ number_format($order->amount,0) }}</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
