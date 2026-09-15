@extends('layouts.user')
@section('title', 'Dashboard')
@section('user-content')
<h2>My orders</h2>
<div class="stat-mini-grid">
  <div class="stat-mini"><div class="num">{{ $stats['total'] ?? 0 }}</div><div class="lbl">Total</div></div>
  <div class="stat-mini"><div class="num" style="color:var(--mint)">{{ $stats['approved'] ?? 0 }}</div><div class="lbl">Approved</div></div>
  <div class="stat-mini"><div class="num" style="color:var(--amber)">{{ $stats['pending'] ?? 0 }}</div><div class="lbl">Pending</div></div>
</div>
<table class="data-table">
  <thead><tr><th>Order</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
  <tbody>
  @forelse($orders as $o)
    <tr>
      <td><a href="{{ route('user.orders.show', $o->id) }}" style="color:var(--brand);font-weight:700">{{ $o->order_number }}</a></td>
      <td>{!! \App\Helpers\Currency::format($o->amount) !!}</td>
      <td><span class="badge badge-{{ $o->status==='approved'?'success':($o->status==='pending'?'warning':'danger') }}">{{ ucfirst($o->status) }}</span></td>
      <td class="muted text-sm">{{ $o->created_at->format('d M Y') }}</td>
    </tr>
  @empty
    <tr><td colspan="4">No orders yet. <a href="{{ route('products.index') }}" style="color:var(--brand);font-weight:700">Browse products</a></td></tr>
  @endforelse
  </tbody>
</table>
@endsection
