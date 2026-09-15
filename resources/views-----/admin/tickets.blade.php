@extends('layouts.admin')
@section('title', 'Tickets')
@section('content')
<div class="admin-header">
  <div><h1>Support tickets</h1></div>
  <div class="filter-group">
    <a href="{{ route('admin.tickets') }}" class="filter-btn">All</a>
    <a href="{{ route('admin.tickets', ['status'=>'open']) }}" class="filter-btn">Open</a>
    <a href="{{ route('admin.tickets', ['status'=>'answered']) }}" class="filter-btn">Answered</a>
    <a href="{{ route('admin.tickets', ['status'=>'closed']) }}" class="filter-btn">Closed</a>
  </div>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Ticket</th><th>User</th><th>Subject</th><th>Priority</th><th>Status</th><th>Last reply</th><th></th></tr></thead>
    <tbody>
    @foreach($tickets as $t)
      <tr>
        <td><strong style="color:var(--brand)">{{ $t->ticket_number }}</strong></td>
        <td>{{ $t->user->name ?? '—' }}<br><span class="text-sm muted">{{ $t->user->email ?? '' }}</span></td>
        <td>{{ $t->subject }}</td>
        <td>{{ ucfirst($t->priority) }}</td>
        <td><span class="status {{ $t->status==='closed'?'closed':($t->status==='answered'?'active':'pending') }}">{{ ucfirst($t->status) }}</span></td>
        <td class="text-sm muted">{{ optional($t->last_reply_at)->diffForHumans() ?? '—' }}</td>
        <td><a href="{{ route('admin.tickets.show', $t->id) }}" class="btn btn-primary btn-sm">Open chat</a></td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div style="padding:16px">{{ $tickets->links() }}</div>
</div>
@endsection
