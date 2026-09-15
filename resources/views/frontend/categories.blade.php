@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container">
    <div class="section-header"><span class="label">Browse</span><h2>Categories</h2></div>
    <div class="cat-grid">
      @foreach($categories as $c)
        <a href="{{ route('products.index', ['cat' => $c->slug]) }}" class="cat-card">
          <div class="icon">{{ $c->icon ?? '📁' }}</div>
          <h3>{{ $c->name }}</h3>
          <p class="text-sm muted">{{ $c->products_count ?? '' }} products</p>
        </a>
      @endforeach
    </div>
  </div>
</section>
@endsection
