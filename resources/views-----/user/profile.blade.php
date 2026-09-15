@extends('layouts.user')
@section('title', 'Profile')
@section('user-content')
<h2>Profile</h2>
<form method="POST" action="{{ route('user.profile.update') }}" class="card max-560 mt-16">
  @csrf @method('PUT')
  <div class="form-group"><label>Name</label><input name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
  <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required></div>
  <div class="form-group"><label>Phone</label><input name="phone" value="{{ old('phone', auth()->user()->phone) }}"></div>
  <div class="form-group"><label>New password</label><input type="password" name="password" placeholder="Leave blank to keep"></div>
  <div class="form-group"><label>Confirm password</label><input type="password" name="password_confirmation"></div>
  <button type="submit" class="btn btn-primary">Save profile</button>
</form>
@endsection
