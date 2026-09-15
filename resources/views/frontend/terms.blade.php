@extends('layouts.app')
@section('title', ucfirst(str_replace('-', ' ', 'terms')))
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container max-720">
    <div class="alert alert-info">This page is managed from Admin → Pages. Visit <a href="{{ url('/p/terms') }}" style="color:var(--brand);font-weight:700">/p/terms</a>.</div>
  </div>
</section>
@endsection
