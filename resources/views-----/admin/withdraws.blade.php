@extends('layouts.admin')
@section('title','Withdraws')
@section('content')
<div class="admin-header">
  <div><h1>Withdraw Requests</h1></div>
  <div class="filter-group">
    <a href="{{ route('admin.withdraws') }}" class="filter-btn">All</a>
    <a href="{{ route('admin.withdraws',['status'=>'pending']) }}" class="filter-btn">Pending</a>
    <a href="{{ route('admin.withdraws',['status'=>'paid']) }}" class="filter-btn">Paid</a>
  </div>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>User</th><th>Amount</th><th>Method</th><th>Account</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($requests as $r)
      <tr>
        <td>{{ $r->user->name ?? '—' }}<br><small>{{ $r->user->email ?? '' }}</small></td>
        <td>Rs. {{ number_format($r->amount,0) }}</td>
        <td>{{ ucfirst($r->method) }}</td>
        <td>{{ $r->account_title }}<br><small>{{ $r->account_number }} {{ $r->bank_name }}</small></td>
        <td><span class="status {{ $r->status==='paid'?'active':($r->status==='pending'?'pending':'rejected') }}">{{ ucfirst($r->status) }}</span></td>
        <td>
          @if($r->isPending())
            <form action="{{ route('admin.withdraws.approve',$r->id) }}" method="POST" style="display:inline">@csrf<button class="action-btn success">Pay</button></form>
            <form action="{{ route('admin.withdraws.reject',$r->id) }}" method="POST" style="display:inline">@csrf<button class="action-btn danger">Reject</button></form>
          @else — @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div style="padding:16px">{{ $requests->links() }}</div>
</div>
@endsection
