@extends('layouts.user')
@section('title', 'Affiliate')
@section('user-content')
<h2>Affiliate program</h2>
<p class="muted mb-20">Earn <strong>{{ $stats['rate'] }}%</strong> when referred users buy and orders are approved.</p>
<div class="stat-mini-grid">
  <div class="stat-mini"><div class="num" style="color:var(--mint)">Rs. {{ number_format($stats['balance'], 0) }}</div><div class="lbl">Balance</div></div>
  <div class="stat-mini"><div class="num">Rs. {{ number_format($stats['total_earned'], 0) }}</div><div class="lbl">Earned</div></div>
  <div class="stat-mini"><div class="num">{{ $stats['referrals'] }}</div><div class="lbl">Referrals</div></div>
  <div class="stat-mini"><div class="num">{{ $stats['rate'] }}%</div><div class="lbl">Rate</div></div>
</div>
<div class="card mb-20">
  <h3 class="mb-16">Your referral link</h3>
  <div class="row-between">
    <input type="text" readonly value="{{ $user->referralLink() }}" id="ref-link" style="flex:1;min-width:180px">
    <button type="button" class="btn btn-primary btn-sm copy-btn" data-copy="{{ $user->referralLink() }}">Copy</button>
  </div>
  <p class="text-sm muted mt-16">Code: <code>{{ $user->referral_code }}</code></p>
</div>
<h3 class="mb-16">Commission history</h3>
<table class="data-table">
  <thead><tr><th>Order</th><th>Buyer</th><th>Amount</th><th>Commission</th><th>Status</th><th>Date</th></tr></thead>
  <tbody>
  @forelse($commissions as $c)
    <tr>
      <td>{{ $c->order->order_number ?? '#' }}</td>
      <td>{{ $c->buyer->name ?? '—' }}</td>
      <td>Rs. {{ number_format($c->order_amount, 0) }}</td>
      <td><strong>Rs. {{ number_format($c->commission_amount, 0) }}</strong></td>
      <td><span class="badge badge-{{ in_array($c->status,['approved','paid'])?'success':($c->status==='pending'?'warning':'danger') }}">{{ ucfirst($c->status) }}</span></td>
      <td class="text-sm muted">{{ $c->created_at->format('d M Y') }}</td>
    </tr>
  @empty
    <tr><td colspan="6">No commissions yet.</td></tr>
  @endforelse
  </tbody>
</table>
{{ $commissions->links() }}
@endsection
