<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — {{ \App\Models\Setting::siteName() }}</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<section class="auth-page">
  <div class="auth-card">
    <a href="{{ route('home') }}" class="logo"><div class="logo-icon">💎</div> {{ \App\Models\Setting::siteName() }}</a>
    <h2>Create account</h2>
    <p class="sub">Join and start downloading premium products</p>
    @if($errors->any())<div class="alert alert-warning mb-16">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group"><label>Full name</label><input name="name" value="{{ old('name') }}" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
      <div class="form-group"><label>Phone</label><input name="phone" value="{{ old('phone') }}" placeholder="Optional"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required minlength="6"></div>
      <div class="form-group"><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">Create account →</button>
    </form>
    <div class="auth-footer">Already registered? <a href="{{ route('login') }}">Login</a></div>
  </div>
</section>
</body>
</html>
