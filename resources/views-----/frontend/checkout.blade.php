@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<section class="checkout-section">
  <div class="container">
    <div class="section-header" style="text-align:left;margin-bottom:28px">
      <span class="label">Checkout</span>
      <h2>Pay to our bank account</h2>
      <p class="muted mt-16">All payments (Bank, JazzCash, EasyPaisa) go to the same account below.</p>
    </div>

    <div class="checkout-grid">
      <div>
        <div class="card mb-20">
          <h2 style="font-size:1.15rem;margin-bottom:8px">🏦 Bank details</h2>
          <div class="bank-box">
            <div class="bank-row"><span class="label">Bank</span><span class="value">{{ $bank['bank_name'] }} <button type="button" class="copy-btn" data-copy="{{ $bank['bank_name'] }}">Copy</button></span></div>
            <div class="bank-row"><span class="label">Title</span><span class="value">{{ $bank['account_title'] }} <button type="button" class="copy-btn" data-copy="{{ $bank['account_title'] }}">Copy</button></span></div>
            <div class="bank-row"><span class="label">Account</span><span class="value">{{ $bank['account_number'] }} <button type="button" class="copy-btn" data-copy="{{ $bank['account_number'] }}">Copy</button></span></div>
            <div class="bank-row"><span class="label">IBAN</span><span class="value">{{ $bank['iban'] }} <button type="button" class="copy-btn" data-copy="{{ $bank['iban'] }}">Copy</button></span></div>
          </div>
          <div class="steps-grid" style="margin-top:16px">
            <div class="pay-steps">
              <h4>🏦 Any bank</h4>
              <ol>
                <li>Open bank app / IBFT</li>
                <li>Enter account / IBAN</li>
                <li>Send exact total</li>
                <li>Save receipt & TID</li>
              </ol>
            </div>
            <div class="pay-steps">
              <h4>📱 JazzCash → Bank</h4>
              <ol>
                <li>Send Money → Bank</li>
                <li>Select bank + account</li>
                <li>Transfer exact amount</li>
                <li>Screenshot success</li>
              </ol>
            </div>
            <div class="pay-steps">
              <h4>💚 EasyPaisa → Bank</h4>
              <ol>
                <li>Send Money → Bank</li>
                <li>Enter bank details</li>
                <li>Pay exact amount</li>
                <li>Save TID</li>
              </ol>
            </div>
          </div>
          <div class="alert alert-warning mt-16">Order stays pending until admin verifies your receipt.</div>
        </div>

        <div class="card">
          <h2 style="font-size:1.15rem;margin-bottom:16px">📝 Your details & receipt</h2>
          <form method="POST" action="{{ route('checkout.submit') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
              <div class="form-group"><label>Name *</label><input name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
              <div class="form-group"><label>Email *</label><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required></div>
            </div>
            <div class="form-row">
              <div class="form-group"><label>Phone *</label><input name="phone" value="{{ old('phone', auth()->user()->phone) }}" required></div>
              <div class="form-group"><label>Transaction ID *</label><input name="transaction_id" value="{{ old('transaction_id') }}" required placeholder="From receipt"></div>
            </div>
            <div class="form-group">
              <label>Receipt *</label>
              <div class="file-upload" onclick="document.getElementById('receipt-upload').click()">
                <div class="icon">📤</div>
                <p>Upload screenshot or PDF</p>
              </div>
              <input type="file" name="receipt" id="receipt-upload" accept="image/*,.pdf" required style="display:none">
              @error('receipt')<div class="text-sm" style="color:var(--rose)">{{ $message }}</div>@enderror
            </div>
            <div class="form-group"><label>Notes</label><textarea name="notes">{{ old('notes') }}</textarea></div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">Submit order →</button>
          </form>
        </div>
      </div>

      <div>
        <div class="card sticky-card">
          <h2 style="font-size:1.1rem;margin-bottom:12px">Order summary</h2>
          @foreach($products as $p)
            <div class="summary-item"><span>{{ $p->title }}</span><span>{!! \App\Helpers\Currency::format($p->price) !!}</span></div>
          @endforeach
          <div class="summary-item"><span>Subtotal</span><span>{!! \App\Helpers\Currency::format($subtotal) !!}</span></div>
          @if($discount > 0)
            <div class="summary-item"><span>Discount</span><span style="color:var(--mint)">− {!! \App\Helpers\Currency::format($discount) !!}</span></div>
          @endif
          <div class="summary-item total"><span>Pay exactly</span><span class="val">{!! \App\Helpers\Currency::format($total) !!}</span></div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
