@extends('layouts.admin')
@section('title','Orders')
@section('content')
<div class="admin-header">
  <div><h1>Orders</h1></div>
  <div class="filter-group">
    <a href="{{ route('admin.orders') }}" class="filter-btn {{ !request('status')?'active':'' }}">All</a>
    <a href="{{ route('admin.orders',['status'=>'pending']) }}" class="filter-btn">Pending</a>
    <a href="{{ route('admin.orders',['status'=>'approved']) }}" class="filter-btn">Approved</a>
    <a href="{{ route('admin.orders',['status'=>'rejected']) }}" class="filter-btn">Rejected</a>
  </div>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Order</th><th>Customer</th><th>Product</th><th>Amount</th><th>Txn</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($orders as $o)
      <tr>
        <td><a href="{{ route('admin.orders.show',$o->id) }}" style="color:var(--primary);font-weight:600">{{ $o->order_number }}</a></td>
        <td>{{ $o->customer_name }}<br><small>{{ $o->customer_email }}</small></td>
        <td>{{ $o->product->title ?? '—' }}</td>
        <td>Rs. {{ number_format($o->amount,0) }}</td>
        <td><code style="font-size:0.78rem">{{ $o->transaction_id }}</code></td>
        <td><span class="status {{ $o->status }}">{{ ucfirst($o->status) }}</span></td>
        <td>
          @if($o->isPending())
            <form action="{{ route('admin.orders.approve',$o->id) }}" method="POST" style="display:inline">@csrf<button class="action-btn success">✓</button></form>
            <form action="{{ route('admin.orders.reject',$o->id) }}" method="POST" style="display:inline">@csrf<button class="action-btn danger">✕</button></form>
          @else
            <span style="font-size:0.82rem;color:var(--text-muted)">—</span>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div style="padding:16px">{{ $orders->withQueryString()->links() }}</div>
</div>
@endsection
