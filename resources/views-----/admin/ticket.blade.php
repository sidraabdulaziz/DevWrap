@extends('layouts.admin')
@section('title', $ticket->ticket_number)
@section('content')
<div class="admin-header">
  <div>
    <h1>{{ $ticket->ticket_number }}</h1>
    <p>{{ $ticket->subject }} · {{ $ticket->user->name ?? '' }} ({{ $ticket->user->email ?? '' }}) · {{ ucfirst($ticket->priority) }}</p>
  </div>
  <a href="{{ route('admin.tickets') }}" class="btn btn-secondary btn-sm">← All Tickets</a>
</div>

<div class="actions-bar">
  <span class="badge badge-{{ $ticket->status==='closed'?'danger':($ticket->status==='answered'?'success':'warning') }}">Status: {{ strtoupper($ticket->status) }}</span>
  @if($ticket->status === 'closed')
    <form action="{{ route('admin.tickets.reopen', $ticket->id) }}" method="POST">@csrf
      <button type="submit" class="btn btn-primary btn-sm">🔓 Reopen Ticket</button>
    </form>
  @else
    <form action="{{ route('admin.tickets.close', $ticket->id) }}" method="POST" onsubmit="return confirm('Close this ticket?')">@csrf
      <button type="submit" class="btn btn-secondary btn-sm">🔒 Close Ticket</button>
    </form>
  @endif
</div>

<div class="chat-shell">
  <div class="chat-scroll" id="chat-scroll">
    @foreach($ticket->messages as $m)
      <div class="chat-row {{ $m->is_admin ? 'me' : 'them' }}">
        <div class="chat-bubble {{ $m->is_admin ? 'me' : 'them' }}">
          <div class="chat-meta">{{ $m->is_admin ? 'You (Admin)' : ($m->user->name ?? 'Customer') }} · {{ $m->created_at->format('d M H:i') }}</div>
          @if($m->message)<div>{{ $m->message }}</div>@endif
          @if($m->attachment)
            @php $url = asset('storage/'.$m->attachment); $ext = strtolower(pathinfo($m->attachment, PATHINFO_EXTENSION)); @endphp
            @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
              <a href="{{ $url }}" target="_blank"><img src="{{ $url }}" class="chat-attach" alt=""></a>
            @else
              <a href="{{ $url }}" target="_blank">📎 File</a>
            @endif
          @endif
        </div>
      </div>
    @endforeach
  </div>
  @if(!$ticket->isClosed())
  <form method="POST" action="{{ route('admin.tickets.reply', $ticket->id) }}" enctype="multipart/form-data" class="chat-composer">
    @csrf
    <div style="flex:1">
      <textarea name="message" rows="2" placeholder="Reply to customer..."></textarea>
      <input type="file" name="attachment" accept="image/*,.pdf" class="text-sm" style="margin-top:8px">
    </div>
    <button type="submit" class="btn btn-primary">Send</button>
  </form>
  @else
  <div class="chat-closed">Closed — use Reopen above to continue.</div>
  @endif
</div>
@endsection
@push('scripts')
<script>const el=document.getElementById('chat-scroll');if(el)el.scrollTop=el.scrollHeight;</script>
@endpush
