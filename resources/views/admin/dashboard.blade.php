@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="admin-header"><div><h1>Dashboard</h1><p>Store overview</p></div>
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Product</a>
</div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">Rs. {{ number_format($stats['revenue'],0) }}</div><div class="stat-label">Revenue</div></div><div class="stat-icon purple">💰</div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">{{ $stats['orders'] }}</div><div class="stat-label">Orders</div></div><div class="stat-icon cyan">📦</div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-label">Pending</div></div><div class="stat-icon orange">⏳</div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">{{ $stats['users'] }}</div><div class="stat-label">Users</div></div><div class="stat-icon green">👥</div></div></div>
</div>
<div class="admin-card">
  <div class="admin-card-header"><h3>Pending Orders</h3><a href="{{ route('admin.orders',['status'=>'pending']) }}" class="btn btn-secondary btn-sm">View all</a></div>
  <table class="admin-table">
    <thead><tr><th>Order</th><th>Customer</th><th>Product</th><th>Amount</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($pendingOrders as $o)
      <tr>
        <td>{{ $o->order_number }}</td>
        <td>{{ $o->customer_name }}<br><small>{{ $o->customer_email }}</small></td>
        <td>{{ $o->product->title ?? '—' }}</td>
        <td>Rs. {{ number_format($o->amount,0) }}</td>
        <td>
          <form action="{{ route('admin.orders.approve',$o->id) }}" method="POST" style="display:inline">@csrf<button class="action-btn success">✓</button></form>
          <form action="{{ route('admin.orders.reject',$o->id) }}" method="POST" style="display:inline">@csrf<button class="action-btn danger">✕</button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5">No pending orders</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
