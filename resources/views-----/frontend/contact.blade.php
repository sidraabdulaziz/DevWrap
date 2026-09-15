@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container max-720">
    <div class="section-header" style="text-align:left">
      <span class="label">Contact</span>
      <h2>Get in touch</h2>
    </div>
    <div class="card">
      <form method="POST" action="{{ route('contact.submit') }}">
        @csrf
        <div class="form-row">
          <div class="form-group"><label>Name</label><input name="name" required></div>
          <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        </div>
        <div class="form-group"><label>Subject</label><input name="subject" required></div>
        <div class="form-group"><label>Message</label><textarea name="message" rows="5" required></textarea></div>
        <button type="submit" class="btn btn-primary">Send message</button>
      </form>
    </div>
  </div>
</section>
@endsection
