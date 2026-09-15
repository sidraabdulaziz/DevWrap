@extends('layouts.app')

@section('title', 'Home')

@section('content')

<style>
:root {
  --primary: #4f46e5;
  --primary-dark: #4338ca;
  --dark: #0f172a;
  --gray: #64748b;
  --light: #f8fafc;
  --border: #e2e8f0;
}

/* ========== HERO ========== */
.hero {
  background: linear-gradient(160deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
  color: #fff;
  padding: 90px 0 80px;
  position: relative;
  overflow: hidden;
}
.hero-inner {
  display: grid;
  grid-template-columns: 1.05fr 0.95fr;
  gap: 50px;
  align-items: center;
}
.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.15);
  padding: 6px 14px;
  border-radius: 50px;
  font-size: 13px;
  margin-bottom: 20px;
}
.hero-badge .dot {
  width: 8px;
  height: 8px;
  background: #22c55e;
  border-radius: 50%;
}
.hero h1 {
  font-size: 46px;
  font-weight: 800;
  line-height: 1.15;
  margin-bottom: 18px;
}
.hero h1 span {
  color: #a5b4fc;
}
.hero p {
  font-size: 17px;
  color: #cbd5e1;
  max-width: 480px;
  margin-bottom: 28px;
  line-height: 1.6;
}
.hero-search {
  display: flex;
  gap: 10px;
  max-width: 460px;
  margin-bottom: 24px;
}
.hero-search input {
  flex: 1;
  padding: 15px 18px;
  border-radius: 10px;
  border: none;
  font-size: 15px;
  outline: none;
}
.hero-search button {
  background: var(--primary);
  color: #fff;
  border: none;
  padding: 0 24px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
}
.hero-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 13px 24px;
  border-radius: 10px;
  font-weight: 600;
  font-size: 15px;
  text-decoration: none;
  transition: 0.2s;
  border: none;
  cursor: pointer;
}
.btn-primary {
  background: var(--primary);
  color: #fff;
}
.btn-primary:hover {
  background: var(--primary-dark);
  color: #fff;
}
.btn-ghost {
  background: transparent;
  color: #fff;
  border: 1.5px solid rgba(255,255,255,0.3);
}
.btn-ghost:hover {
  background: rgba(255,255,255,0.1);
}
.btn-outline {
  background: transparent;
  color: var(--dark);
  border: 1.5px solid var(--border);
}
.btn-outline:hover {
  border-color: var(--primary);
  color: var(--primary);
}

/* ===== PREMIUM TILTED VISUAL ===== */
.hero-visual {
  position: relative;
  height: 380px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.premium-card {
  position: absolute;
  width: 200px;
  height: 250px;
  border-radius: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: 0 25px 50px rgba(0,0,0,0.35);
  transition: 0.3s ease;
}
.premium-card .icon {
  font-size: 46px;
  margin-bottom: 14px;
}
.premium-card span {
  font-size: 14px;
  font-weight: 600;
  opacity: 0.9;
}
.card-main {
  background: linear-gradient(145deg, #4f46e5, #6366f1);
  z-index: 3;
  transform: rotate(-6deg);
}
.card-left {
  background: linear-gradient(145deg, #1e1b4b, #312e81);
  left: 20px;
  top: 45px;
  z-index: 2;
  transform: rotate(-16deg) scale(0.92);
}
.card-right {
  background: linear-gradient(145deg, #312e81, #4c1d95);
  right: 20px;
  top: 55px;
  z-index: 1;
  transform: rotate(12deg) scale(0.9);
}
.premium-card:hover {
  transform: rotate(0deg) scale(1.04);
  z-index: 5;
}

/* Payment strip */
.payment-strip {
  background: #fff;
  border-bottom: 1px solid var(--border);
  padding: 14px 0;
}
.payment-strip-inner {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 28px;
  flex-wrap: wrap;
  font-size: 14px;
  color: var(--gray);
}
.payment-strip-inner strong {
  color: var(--dark);
}
.pay-tag {
  background: var(--light);
  padding: 5px 12px;
  border-radius: 6px;
  font-weight: 600;
  color: var(--dark);
  font-size: 13px;
}

/* Stats */
.stats {
  background: var(--dark);
  color: #fff;
  padding: 40px 0;
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  text-align: center;
}
.stats-grid strong {
  display: block;
  font-size: 30px;
  font-weight: 800;
  margin-bottom: 4px;
}
.stats-grid span {
  font-size: 13px;
  opacity: 0.7;
}

/* Section common */
.section {
  padding: 70px 0;
}
.section-alt {
  background: var(--light);
}
.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 32px;
}
.section-header.center {
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.section-header .label {
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--primary);
  margin-bottom: 6px;
}
.section-header h2 {
  font-size: 28px;
  font-weight: 800;
  color: var(--dark);
  margin: 0;
}

/* Categories */
.cat-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}
.cat-chip {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 50px;
  padding: 10px 18px;
  text-decoration: none;
  color: var(--dark);
  font-weight: 600;
  font-size: 14px;
  transition: 0.2s;
}
.cat-chip:hover {
  border-color: var(--primary);
  background: #eef2ff;
  color: var(--primary);
}
.cat-chip .emoji {
  font-size: 18px;
}
.cat-chip .count {
  background: var(--light);
  color: var(--gray);
  font-size: 12px;
  padding: 2px 8px;
  border-radius: 20px;
  font-weight: 500;
}

/* Products */
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
  gap: 24px;
}
.product-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 14px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  transition: 0.25s;
  display: flex;
  flex-direction: column;
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 16px 40px rgba(0,0,0,0.1);
}
.product-thumb {
  height: 180px;
  background: linear-gradient(145deg, #e0e7ff, #c7d2fe);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}
.product-thumb .emoji {
  font-size: 58px;
}
.product-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  background: var(--primary);
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  padding: 4px 11px;
  border-radius: 20px;
}
.product-body {
  padding: 18px 18px 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
}
.product-cat {
  font-size: 11px;
  color: var(--primary);
  font-weight: 600;
  text-transform: uppercase;
  margin-bottom: 5px;
}
.product-title {
  font-size: 16px;
  font-weight: 700;
  color: var(--dark);
  margin-bottom: 6px;
  line-height: 1.3;
}
.product-desc {
  font-size: 13px;
  color: var(--gray);
  margin-bottom: 14px;
  flex: 1;
  line-height: 1.45;
}
.product-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.product-price {
  font-size: 17px;
  font-weight: 800;
  color: var(--dark);
}
.product-price .old {
  font-size: 13px;
  color: #94a3b8;
  text-decoration: line-through;
  margin-right: 5px;
  font-weight: 500;
}
.product-link {
  font-size: 13px;
  font-weight: 600;
  color: var(--primary);
}

/* Features */
.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
.feature-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 26px 20px;
}
.feature-card .icon {
  width: 44px;
  height: 44px;
  background: #eef2ff;
  color: var(--primary);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  margin-bottom: 14px;
}
.feature-card h3 {
  font-size: 16px;
  font-weight: 700;
  color: var(--dark);
  margin-bottom: 8px;
}
.feature-card p {
  font-size: 14px;
  color: var(--gray);
  margin: 0;
  line-height: 1.5;
}

/* Timeline */
.timeline {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
}
.timeline-item {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 24px 16px;
  text-align: center;
}
.timeline-item .step {
  width: 40px;
  height: 40px;
  background: var(--primary);
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 16px;
  margin: 0 auto 14px;
}
.timeline-item h3 {
  font-size: 15px;
  font-weight: 700;
  color: var(--dark);
  margin-bottom: 6px;
}
.timeline-item p {
  font-size: 13px;
  color: var(--gray);
  margin: 0;
  line-height: 1.45;
}

/* Testimonials */
.testimonial-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
.testimonial-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 24px;
}
.testimonial-card .stars {
  color: #f59e0b;
  margin-bottom: 12px;
  font-size: 14px;
}
.testimonial-card p {
  font-size: 14px;
  color: #334155;
  line-height: 1.6;
  margin-bottom: 16px;
}
.testimonial-author {
  display: flex;
  align-items: center;
  gap: 10px;
}
.testimonial-author .avatar {
  width: 38px;
  height: 38px;
  background: #e0e7ff;
  color: var(--primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
}
.testimonial-author strong {
  display: block;
  font-size: 14px;
  color: var(--dark);
}
.testimonial-author span {
  font-size: 12px;
  color: var(--gray);
}

/* FAQ */
.faq-list {
  max-width: 720px;
  margin: 0 auto;
}
.faq-item {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 12px;
  margin-bottom: 10px;
  overflow: hidden;
}
.faq-item summary {
  padding: 16px 20px;
  font-weight: 600;
  font-size: 15px;
  color: var(--dark);
  cursor: pointer;
  list-style: none;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.faq-item summary::-webkit-details-marker { display: none; }
.faq-item summary::after {
  content: '+';
  font-size: 18px;
  color: var(--primary);
}
.faq-item[open] summary::after { content: '−'; }
.faq-item p {
  padding: 0 20px 16px;
  margin: 0;
  font-size: 14px;
  color: var(--gray);
  line-height: 1.55;
}

/* Newsletter */
.newsletter {
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  padding: 60px 0;
  color: #fff;
  text-align: center;
}
.newsletter h2 {
  font-size: 28px;
  font-weight: 800;
  margin-bottom: 10px;
}
.newsletter p {
  font-size: 16px;
  opacity: 0.9;
  margin-bottom: 24px;
}
.newsletter-form {
  display: flex;
  gap: 10px;
  max-width: 440px;
  margin: 0 auto;
}
.newsletter-form input {
  flex: 1;
  padding: 14px 18px;
  border-radius: 10px;
  border: none;
  font-size: 14px;
  outline: none;
}
.newsletter-form button {
  background: var(--dark);
  color: #fff;
  border: none;
  padding: 0 24px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
}

/* Responsive */
@media (max-width: 992px) {
  .hero-inner { grid-template-columns: 1fr; gap: 50px; }
  .hero h1 { font-size: 36px; }
  .hero-visual { height: 320px; }
  .stats-grid, .features-grid, .timeline, .testimonial-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 576px) {
  .hero h1 { font-size: 28px; }
  .hero-search { flex-direction: column; }
  .premium-card { width: 150px; height: 190px; }
  .stats-grid, .features-grid, .timeline, .testimonial-grid,
  .product-grid {
    grid-template-columns: 1fr;
  }
  .newsletter-form { flex-direction: column; }
  .section-header { flex-direction: column; align-items: flex-start; gap: 12px; }
}
</style>

{{-- ================= HERO ================= --}}
<section class="hero">
  <div class="container">
    <div class="hero-inner">
      {{-- Left Content --}}
      <div>
        <div class="hero-badge">
          <span class="dot"></span> Digital Marketplace
        </div>
        <h1>Ready-Made <span>Code, Templates & Digital Tools</span></h1>
        <p>Buy scripts, website templates, UI kits and tools. Pay with JazzCash, EasyPaisa or bank transfer and download after quick verification.</p>

        <form action="{{ route('products.index') }}" method="GET" class="hero-search">
          <input type="text" name="q" placeholder="Search code, templates, scripts...">
          <button type="submit">Search</button>
        </form>

        <div class="hero-actions">
          <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
          <a href="{{ route('page.show', 'how-it-works') }}" class="btn btn-ghost">How it works</a>
        </div>
      </div>

      {{-- Right Side - Premium Tilted Visual --}}
      <div class="hero-visual">
        <div class="premium-card card-left">
          <div class="icon">🎨</div>
          <span>Templates</span>
        </div>
        <div class="premium-card card-main">
          <div class="icon">💻</div>
          <span>Scripts</span>
        </div>
        <div class="premium-card card-right">
          <div class="icon">🛠️</div>
          <span>Tools</span>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= PAYMENT STRIP ================= --}}
<div class="payment-strip">
  <div class="container">
    <div class="payment-strip-inner">
      <strong>Accepted payments:</strong>
      <span class="pay-tag">JazzCash</span>
      <span class="pay-tag">EasyPaisa</span>
      <span class="pay-tag">Bank Transfer</span>
      <span class="pay-tag">All Local Banks</span>
    </div>
  </div>
</div>

{{-- ================= STATS ================= --}}
<section class="stats">
  <div class="container">
    <div class="stats-grid">
      <div><strong>2,500+</strong><span>Customers</span></div>
      <div><strong>180+</strong><span>Products</span></div>
      <div><strong>30 min</strong><span>Avg. Approval</span></div>
      <div><strong>4.9/5</strong><span>Rating</span></div>
    </div>
  </div>
</section>

{{-- ================= CATEGORIES ================= --}}
@if(isset($categories) && $categories->count())
<section class="section">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="label">Browse</div>
        <h2>Shop by Category</h2>
      </div>
      <a href="{{ route('categories') }}" class="btn btn-outline">All Categories</a>
    </div>

    <div class="cat-chips">
      @foreach($categories as $c)
        <a href="{{ route('products.index', ['cat' => $c->slug]) }}" class="cat-chip">
          <span class="emoji">{{ $c->icon ?? '📁' }}</span>
          {{ $c->name }}
          <span class="count">{{ $c->products_count ?? 0 }}</span>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ================= PRODUCTS GRID ================= --}}
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="label">Featured</div>
        <h2>Popular Products</h2>
      </div>
      <a href="{{ route('products.index') }}" class="btn btn-outline">View All</a>
    </div>

    <div class="product-grid">
      @foreach(($featured ?? $products ?? collect())->take(8) as $p)
        <a href="{{ route('products.show', $p->id) }}" class="product-card">
          <div class="product-thumb">
            <span class="emoji">{{ $p->category->icon ?? '📦' }}</span>
            @if($p->badge)
              <span class="product-badge">{{ $p->badge }}</span>
            @endif
          </div>
          <div class="product-body">
            <div class="product-cat">{{ $p->category->name ?? 'General' }}</div>
            <h3 class="product-title">{{ $p->title }}</h3>
            <p class="product-desc">{{ Str::limit($p->description, 80) }}</p>
            <div class="product-footer">
              <div class="product-price">
                @if($p->compare_price)
                  <span class="old">{!! \App\Helpers\Currency::format($p->compare_price) !!}</span>
                @endif
                {!! \App\Helpers\Currency::format($p->price) !!}
              </div>
              <span class="product-link">View →</span>
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= WHY CHOOSE US ================= --}}
<section class="section">
  <div class="container">
    <div class="section-header center">
      <div class="label">Benefits</div>
      <h2>Why Buy From Us</h2>
    </div>

    <div class="features-grid">
      <div class="feature-card">
        <div class="icon">🔒</div>
        <h3>Secure Process</h3>
        <p>Every payment is manually verified for safety.</p>
      </div>
      <div class="feature-card">
        <div class="icon">⚡</div>
        <h3>Fast Approval</h3>
        <p>Most orders approved within 30 minutes.</p>
      </div>
      <div class="feature-card">
        <div class="icon">💳</div>
        <h3>Local Payments</h3>
        <p>JazzCash, EasyPaisa and bank transfer supported.</p>
      </div>
      <div class="feature-card">
        <div class="icon">📥</div>
        <h3>Instant Download</h3>
        <p>Files available right after verification.</p>
      </div>
      <div class="feature-card">
        <div class="icon">🛠️</div>
        <h3>Quality Code</h3>
        <p>Clean and working scripts & templates.</p>
      </div>
      <div class="feature-card">
        <div class="icon">💬</div>
        <h3>Support</h3>
        <p>Quick help whenever you need it.</p>
      </div>
    </div>
  </div>
</section>

{{-- ================= HOW IT WORKS ================= --}}
<section class="section section-alt">
  <div class="container">
    <div class="section-header center">
      <div class="label">Process</div>
      <h2>How It Works</h2>
    </div>

    <div class="timeline">
      <div class="timeline-item">
        <div class="step">1</div>
        <h3>Choose Product</h3>
        <p>Select the code or template you need.</p>
      </div>
      <div class="timeline-item">
        <div class="step">2</div>
        <h3>Make Payment</h3>
        <p>Pay via JazzCash, EasyPaisa or bank.</p>
      </div>
      <div class="timeline-item">
        <div class="step">3</div>
        <h3>Upload Receipt</h3>
        <p>Submit TID and screenshot.</p>
      </div>
      <div class="timeline-item">
        <div class="step">4</div>
        <h3>Download</h3>
        <p>Get your files after verification.</p>
      </div>
    </div>
  </div>
</section>

{{-- ================= TESTIMONIALS ================= --}}
<section class="section">
  <div class="container">
    <div class="section-header center">
      <div class="label">Reviews</div>
      <h2>Customer Feedback</h2>
    </div>

    <div class="testimonial-grid">
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <p>“Received the files within 20 minutes. Very smooth process.”</p>
        <div class="testimonial-author">
          <div class="avatar">A</div>
          <div>
            <strong>Ali Raza</strong>
            <span>Lahore</span>
          </div>
        </div>
      </div>
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <p>“Paid with JazzCash and got approved quickly. Recommended.”</p>
        <div class="testimonial-author">
          <div class="avatar">S</div>
          <div>
            <strong>Sara Khan</strong>
            <span>Karachi</span>
          </div>
        </div>
      </div>
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <p>“Good quality products and easy buying experience.”</p>
        <div class="testimonial-author">
          <div class="avatar">U</div>
          <div>
            <strong>Usman Ahmed</strong>
            <span>Islamabad</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= FAQ ================= --}}
<section class="section section-alt">
  <div class="container">
    <div class="section-header center">
      <div class="label">FAQ</div>
      <h2>Frequently Asked Questions</h2>
    </div>

    <div class="faq-list">
      <details class="faq-item">
        <summary>How do I pay?</summary>
        <p>You can pay using JazzCash, EasyPaisa or bank transfer. After payment, upload the receipt and transaction ID.</p>
      </details>
      <details class="faq-item">
        <summary>How long does verification take?</summary>
        <p>Most orders are verified within 15–30 minutes during working hours.</p>
      </details>
      <details class="faq-item">
        <summary>When can I download the files?</summary>
        <p>Download links become available immediately after your payment is verified.</p>
      </details>
      <details class="faq-item">
        <summary>Do you offer refunds?</summary>
        <p>Refunds are only possible in case of a verified technical issue with the product.</p>
      </details>
    </div>
  </div>
</section>

{{-- ================= NEWSLETTER ================= --}}
<section class="newsletter">
  <div class="container">
    <h2>Get New Products First</h2>
    <p>Subscribe to receive updates about new code, templates and tools.</p>
    <form class="newsletter-form" action="#" method="POST">
      @csrf
      <input type="email" name="email" placeholder="Your email address" required>
      <button type="submit">Subscribe</button>
    </form>
  </div>
</section>

@endsection