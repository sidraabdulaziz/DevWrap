@extends('layouts.user')
@section('title', 'New Ticket')
@section('user-content')
<h2>Open support ticket</h2>
<form method="POST" action="{{ route('user.tickets.store') }}" enctype="multipart/form-data" class="card max-560 mt-16">
  @csrf
  <div class="form-group"><label>Subject *</label><input name="subject" required placeholder="e.g. Download issue"></div>
  <div class="form-group"><label>Priority</label>
    <select name="priority">
      <option value="low">Low</option>
      <option value="medium" selected>Medium</option>
      <option value="high">High</option>
    </select>
  </div>
  <div class="form-group"><label>Message *</label><textarea name="message" rows="5" required></textarea></div>
  <div class="form-group"><label>Attachment</label><input type="file" name="attachment" accept="image/*,.pdf"></div>
  <button type="submit" class="btn btn-primary">Submit ticket</button>
</form>
@endsection
