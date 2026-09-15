@extends('layouts.user')
@section('title', $ticket->ticket_number)
@section('user-content')
<div class="page-head">
  <div>
    <h2>{{ $ticket->ticket_number }}</h2>
    <p>{{ $ticket->subject }} ·
      <span class="badge badge-{{ $ticket->status==='closed'?'danger':($ticket->status==='answered'?'success':'warning') }}">{{ ucfirst($ticket->status) }}</span>
    </p>
  </div>
  <a href="{{ route('user.tickets') }}" class="btn btn-secondary btn-sm">← All tickets</a>
</div>

<div class="actions-bar">
  @if($ticket->status === 'closed')
    <form action="{{ route('user.tickets.reopen', $ticket->id) }}" method="POST">@csrf
      <button type="submit" class="btn btn-primary btn-sm">🔓 Reopen Ticket</button>
    </form>
  @else
    <form action="{{ route('user.tickets.close', $ticket->id) }}" method="POST" onsubmit="return confirm('Close this ticket?')">@csrf
      <button type="submit" class="btn btn-secondary btn-sm">🔒 Close Ticket</button>
    </form>
  @endif
</div>

<div class="chat-shell">
  <div class="chat-scroll" id="chat-scroll">
    @foreach($ticket->messages as $m)
      <div class="chat-row {{ $m->is_admin ? 'them' : 'me' }}">
        <div class="chat-bubble {{ $m->is_admin ? 'them' : 'me' }}">
          <div class="chat-meta">{{ $m->is_admin ? 'Support' : 'You' }} · {{ $m->created_at->format('d M H:i') }}</div>
          @if($m->message)<div>{{ $m->message }}</div>@endif
          @if($m->attachment)
            @php $url = asset('storage/'.$m->attachment); $ext = strtolower(pathinfo($m->attachment, PATHINFO_EXTENSION)); @endphp
            @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
              <a href="{{ $url }}" target="_blank"><img src="{{ $url }}" class="chat-attach" alt=""></a>
            @else
              <a href="{{ $url }}" target="_blank" class="text-sm">📎 Attachment</a>
            @endif
          @endif
        </div>
      </div>
    @endforeach
  </div>
  @if(!$ticket->isClosed())
  <form method="POST" action="{{ route('user.tickets.reply', $ticket->id) }}" enctype="multipart/form-data" class="chat-composer">
    @csrf
    <div style="flex:1">
      <textarea name="message" rows="2" placeholder="Type a message..."></textarea>
      <input type="file" name="attachment" accept="image/*,.pdf" class="text-sm mt-16" style="margin-top:8px">
    </div>
    <button type="submit" class="btn btn-primary">Send</button>
  </form>
  @else
  <div class="chat-closed">Ticket closed. Press <strong>Reopen</strong> to continue.</div>
  @endif
</div>
@endsection
@push('scripts')
<script>const el=document.getElementById('chat-scroll');if(el)el.scrollTop=el.scrollHeight;</script>
@endpush
