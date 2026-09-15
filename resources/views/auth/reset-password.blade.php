<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Password</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<section class="auth-page">
  <div class="auth-card">
    <h2>Set new password</h2>
    @if($errors->any())<div class="alert alert-warning mb-16">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ $email }}" required></div>
      <div class="form-group"><label>New password</label><input type="password" name="password" required minlength="6"></div>
      <div class="form-group"><label>Confirm</label><input type="password" name="password_confirmation" required></div>
      <button type="submit" class="btn btn-primary btn-block">Update password</button>
    </form>
  </div>
</section>
</body>
</html>
