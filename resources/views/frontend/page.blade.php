@extends('layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container max-800">
    <h1 style="font-size:1.85rem;font-weight:800;letter-spacing:-0.03em;margin-bottom:20px">{{ $page->title }}</h1>
    <div class="card prose">{!! $page->content !!}</div>
  </div>
</section>
@endsection
