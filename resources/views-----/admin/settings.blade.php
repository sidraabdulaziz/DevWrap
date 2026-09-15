@extends('layouts.admin')
@section('title','Settings')
@section('content')
<div class="admin-header"><div><h1>Site Settings</h1><p>Brand · Bank · SMTP — SourceWrap easy setup</p></div></div>
@if(session('error'))<div class="alert alert-warning" style="margin-bottom:16px">{{ session('error') }}</div>@endif

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
  @csrf @method('PUT')

  <div class="admin-card" style="padding:24px;margin-bottom:16px">
    <h3 style="margin-bottom:14px">🌐 Website / Branding</h3>
    <div class="form-row">
      <div class="form-group"><label>Site Name</label><input name="site_name" value="{{ $settings['site_name'] ?? 'SourceWrap' }}"></div>
      <div class="form-group"><label>Tagline</label><input name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}"></div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Logo (PNG/SVG/JPG)</label>
        <input type="file" name="site_logo" accept="image/*">
        @if(!empty($settings['site_logo']))
          <img src="{{ asset('storage/'.$settings['site_logo']) }}" alt="Logo" style="max-height:48px;margin-top:8px;display:block">
        @endif
      </div>
      <div class="form-group">
        <label>Favicon</label>
        <input type="file" name="site_favicon" accept="image/*">
        @if(!empty($settings['site_favicon']))
          <img src="{{ asset('storage/'.$settings['site_favicon']) }}" alt="Icon" style="max-height:32px;margin-top:8px;display:block">
        @endif
      </div>
    </div>
    <div class="form-group"><label>Footer text</label><input name="footer_text" value="{{ $settings['footer_text'] ?? '' }}"></div>
    <div class="form-group"><label>Currency</label><input name="currency_symbol" value="{{ $settings['currency_symbol'] ?? 'Rs.' }}" style="max-width:100px"></div>
  </div>

  
  <div class="admin-card" style="padding:24px;margin-bottom:16px">
    <h3 style="margin-bottom:14px">💱 Currency (PKR + USD)</h3>
    <p style="font-size:.88rem;color:var(--text-muted);margin-bottom:12px">Prices are stored in PKR. USD is shown using your exchange rate.</p>
    <div class="form-row">
      <div class="form-group"><label>PKR Symbol</label><input name="currency_symbol" value="{{ $settings['currency_symbol'] ?? 'Rs.' }}"></div>
      <div class="form-group"><label>1 USD = ? PKR</label><input type="number" step="0.01" name="usd_to_pkr" value="{{ $settings['usd_to_pkr'] ?? '278' }}"></div>
    </div>
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
      <input type="checkbox" name="show_usd" value="1" @checked(($settings['show_usd'] ?? '1') == '1' || ($settings['show_usd'] ?? '1') === true)>
      Show USD under PKR prices
    </label>
  </div>

  <div class="admin-card" style="padding:24px;margin-bottom:16px">
    <h3 style="margin-bottom:14px">🏦 Bank (single payment account)</h3>
    @foreach(['bank_name'=>'Bank Name','account_title'=>'Account Title','account_number'=>'Account Number','iban'=>'IBAN','branch_code'=>'Branch Code'] as $key=>$label)
      <div class="form-group"><label>{{ $label }}</label><input name="{{ $key }}" value="{{ $settings[$key] ?? ($bank[$key] ?? '') }}"></div>
    @endforeach
  </div>

  <div class="admin-card" style="padding:24px;margin-bottom:16px">
    <h3 style="margin-bottom:14px">📧 SMTP Email</h3>
    <div class="form-row">
      <div class="form-group"><label>Mailer</label>
        <select name="mail_mailer">
          <option value="smtp" @selected(($settings['mail_mailer'] ?? 'smtp')==='smtp')>SMTP</option>
          <option value="log" @selected(($settings['mail_mailer'] ?? '')==='log')>Log (dev)</option>
        </select>
      </div>
      <div class="form-group"><label>Host</label><input name="mail_host" value="{{ $settings['mail_host'] ?? '' }}" placeholder="smtp.gmail.com"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Port</label><input name="mail_port" value="{{ $settings['mail_port'] ?? '587' }}"></div>
      <div class="form-group"><label>Encryption</label>
        <select name="mail_encryption">
          <option value="tls" @selected(($settings['mail_encryption'] ?? 'tls')==='tls')>TLS</option>
          <option value="ssl" @selected(($settings['mail_encryption'] ?? '')==='ssl')>SSL</option>
          <option value="">None</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Username</label><input name="mail_username" value="{{ $settings['mail_username'] ?? '' }}" autocomplete="off"></div>
      <div class="form-group"><label>Password</label><input type="password" name="mail_password" value="{{ $settings['mail_password'] ?? '' }}" autocomplete="new-password"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>From Email</label><input name="mail_from_address" value="{{ $settings['mail_from_address'] ?? '' }}"></div>
      <div class="form-group"><label>From Name</label><input name="mail_from_name" value="{{ $settings['mail_from_name'] ?? '' }}"></div>
    </div>
  </div>

  <div class="admin-card" style="padding:24px;margin-bottom:16px">
    <h3 style="margin-bottom:14px">📱 Support & Social</h3>
    <div class="form-group"><label>WhatsApp</label><input name="whatsapp" value="{{ $settings['whatsapp'] ?? '' }}"></div>
    <div class="form-group"><label>Support Email</label><input name="support_email" value="{{ $settings['support_email'] ?? '' }}"></div>
    <div class="form-row">
      <div class="form-group"><label>Facebook</label><input name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}"></div>
      <div class="form-group"><label>Instagram</label><input name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Twitter / X</label><input name="twitter_url" value="{{ $settings['twitter_url'] ?? '' }}"></div>
      <div class="form-group"><label>YouTube</label><input name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}"></div>
    </div>
    <div class="form-group"><label>Affiliate %</label><input type="number" step="0.1" name="affiliate_commission_rate" value="{{ $settings['affiliate_commission_rate'] ?? '10' }}" style="max-width:120px"></div>
  </div>

  <button type="submit" class="btn btn-primary btn-lg">💾 Save All Settings</button>
</form>

<div class="admin-card" style="padding:20px;margin-top:16px">
  <h3 style="margin-bottom:10px">Send Test Email</h3>
  <form method="POST" action="{{ route('admin.settings.testmail') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end">
    @csrf
    <div class="form-group" style="margin:0;flex:1;min-width:220px">
      <label>Email</label>
      <input type="email" name="test_email" value="{{ auth()->user()->email }}" required>
    </div>
    <button type="submit" class="btn btn-secondary">Send Test</button>
  </form>
</div>
@endsection
