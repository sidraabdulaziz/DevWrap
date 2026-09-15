@extends('layouts.app')
@section('title', ucfirst(str_replace('-', ' ', 'privacy')))
@section('content')
<section class="section" style="padding-top:36px">
  <div class="container max-720">
    <div class="alert alert-info">This page is managed from Admin → Pages. Visit <a href="{{ url('/p/privacy') }}" style="color:var(--brand);font-weight:700">/p/privacy</a>.</div>
  </div>
</section>
@endsection
