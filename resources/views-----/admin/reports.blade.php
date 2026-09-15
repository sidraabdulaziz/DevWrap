@extends('layouts.admin')
@section('title','Reports')
@section('content')
<div class="admin-header"><div><h1>Reports</h1></div></div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">Rs. {{ number_format($stats['revenue'],0) }}</div><div class="stat-label">Revenue</div></div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">{{ $stats['orders'] }}</div><div class="stat-label">Orders</div></div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">Rs. {{ number_format($stats['avg'],0) }}</div><div class="stat-label">Avg Order</div></div></div></div>
  <div class="stat-card"><div class="stat-top"><div><div class="stat-value">{{ $stats['approval_rate'] }}%</div><div class="stat-label">Approval Rate</div></div></div></div>
</div>
<div class="admin-card">
  <div class="admin-card-header"><h3>Top Products</h3></div>
  <table class="admin-table">
    <thead><tr><th>Product</th><th>Sales</th><th>Price</th></tr></thead>
    <tbody>
    @foreach($topProducts as $p)
      <tr><td>{{ $p->title }}</td><td>{{ $p->sales_count }}</td><td>Rs. {{ number_format($p->price,0) }}</td></tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
