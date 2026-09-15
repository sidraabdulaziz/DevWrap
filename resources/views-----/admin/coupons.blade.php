@extends('layouts.admin')
@section('title','Coupons')
@section('content')
<div class="admin-header"><div><h1>Coupons</h1></div></div>
<div class="admin-card" style="padding:20px;margin-bottom:16px;max-width:560px">
  <form method="POST" action="{{ route('admin.coupons.store') }}">@csrf
    <div class="form-row">
      <div class="form-group"><label>Code</label><input name="code" required placeholder="SAVE10"></div>
      <div class="form-group"><label>Type</label>
        <select name="type"><option value="percent">Percent %</option><option value="fixed">Fixed Rs</option></select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Value</label><input type="number" step="0.01" name="value" required></div>
      <div class="form-group"><label>Min order</label><input type="number" name="min_order" value="0"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Max uses</label><input type="number" name="max_uses" placeholder="Unlimited"></div>
      <div class="form-group"><label>Expires</label><input type="date" name="expires_at"></div>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">Create Coupon</button>
  </form>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Used</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($coupons as $c)
      <tr>
        <td><code>{{ $c->code }}</code></td>
        <td>{{ $c->type }}</td>
        <td>{{ $c->type==='percent' ? $c->value.'%' : 'Rs. '.$c->value }}</td>
        <td>{{ $c->used_count }}{{ $c->max_uses ? ' / '.$c->max_uses : '' }}</td>
        <td>{{ $c->is_active ? 'Active' : 'Off' }}</td>
        <td><form action="{{ route('admin.coupons.destroy',$c->id) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
          <button class="action-btn danger">🗑</button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
