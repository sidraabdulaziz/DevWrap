@extends('layouts.user')
@section('title', 'Support Tickets')
@section('user-content')
<div class="page-head">
  <h2>Support tickets</h2>
  <a href="{{ route('user.tickets.create') }}" class="btn btn-primary btn-sm">+ New ticket</a>
</div>
<table class="data-table">
  <thead><tr><th>Ticket</th><th>Subject</th><th>Status</th><th>Updated</th></tr></thead>
  <tbody>
  @forelse($tickets as $t)
    <tr>
      <td><a href="{{ route('user.tickets.show', $t->id) }}" style="color:var(--brand);font-weight:700">{{ $t->ticket_number }}</a></td>
      <td>{{ $t->subject }}</td>
      <td><span class="badge badge-{{ $t->status==='closed'?'danger':($t->status==='answered'?'success':'warning') }}">{{ ucfirst($t->status) }}</span></td>
      <td class="muted text-sm">{{ optional($t->last_reply_at)->diffForHumans() ?? $t->created_at->diffForHumans() }}</td>
    </tr>
  @empty
    <tr><td colspan="4">No tickets yet. <a href="{{ route('user.tickets.create') }}" style="color:var(--brand);font-weight:700">Open one</a></td></tr>
  @endforelse
  </tbody>
</table>
{{ $tickets->links() }}
@endsection
