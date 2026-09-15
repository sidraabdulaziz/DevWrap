@extends('layouts.user')
@section('title', 'Withdraw')
@section('user-content')
<h2>Withdraw earnings</h2>
<p class="muted mb-20">Available: <strong style="color:var(--mint)">Rs. {{ number_format($user->affiliate_balance, 0) }}</strong> · Min Rs. 500 · Manual payout</p>
<form method="POST" action="{{ route('user.withdraw.store') }}" class="card max-560 mb-24">
  @csrf
  <div class="form-group"><label>Amount (Rs) *</label><input type="number" name="amount" min="500" max="{{ $user->affiliate_balance }}" required></div>
  <div class="form-group"><label>Receive via *</label>
    <select name="method" required>
      <option value="bank">Bank</option>
      <option value="jazzcash">JazzCash</option>
      <option value="easypaisa">EasyPaisa</option>
    </select>
  </div>
  <div class="form-group"><label>Account title *</label><input name="account_title" required></div>
  <div class="form-group"><label>Account / mobile *</label><input name="account_number" required></div>
  <div class="form-group"><label>Bank name</label><input name="bank_name"></div>
  <div class="form-group"><label>Notes</label><textarea name="notes"></textarea></div>
  <button class="btn btn-primary" type="submit">Submit request</button>
</form>
<h3 class="mb-16">Your requests</h3>
<table class="data-table">
  <thead><tr><th>Amount</th><th>Method</th><th>Account</th><th>Status</th><th>Date</th></tr></thead>
  <tbody>
  @forelse($requests as $r)
    <tr>
      <td>Rs. {{ number_format($r->amount, 0) }}</td>
      <td>{{ ucfirst($r->method) }}</td>
      <td>{{ $r->account_title }} · {{ $r->account_number }}</td>
      <td><span class="badge badge-{{ $r->status==='paid'?'success':($r->status==='pending'?'warning':'danger') }}">{{ ucfirst($r->status) }}</span></td>
      <td class="text-sm muted">{{ $r->created_at->format('d M Y') }}</td>
    </tr>
  @empty
    <tr><td colspan="5">No requests yet.</td></tr>
  @endforelse
  </tbody>
</table>
{{ $requests->links() }}
@endsection
