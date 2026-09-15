<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<section class="auth-page">
  <div class="auth-card">
    <a href="{{ route('home') }}" class="logo"><div class="logo-icon">💎</div> SourceWrap</a>
    <h2>Reset password</h2>
    <p class="sub">We'll email you a reset link</p>
    @if(session('status'))<div class="alert alert-success mb-16">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <button type="submit" class="btn btn-primary btn-block">Send reset link</button>
    </form>
    <div class="auth-footer"><a href="{{ route('login') }}">← Back to login</a></div>
  </div>
</section>
</body>
</html>
