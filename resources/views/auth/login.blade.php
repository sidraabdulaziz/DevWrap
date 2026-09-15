<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — {{ \App\Models\Setting::siteName() }}</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<section class="auth-page">
  <div class="auth-card">
    <a href="{{ route('home') }}" class="logo"><div class="logo-icon">💎</div> {{ \App\Models\Setting::siteName() }}</a>
    <h2>Welcome back</h2>
    <p class="sub">Login to buy, download & get support</p>
    @if(session('status'))<div class="alert alert-success mb-16">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-warning mb-16">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@email.com"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required placeholder="••••••••"></div>
      <div class="row-between mb-16 text-sm">
        <label class="muted"><input type="checkbox" name="remember" style="accent-color:var(--brand);margin-right:6px"> Remember me</label>
        <a href="{{ route('password.request') }}" style="color:var(--brand);font-weight:700">Forgot password?</a>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg">Login →</button>
    </form>
    <div class="auth-footer">No account? <a href="{{ route('register') }}">Create one</a></div>
  </div>
</section>
</body>
</html>
