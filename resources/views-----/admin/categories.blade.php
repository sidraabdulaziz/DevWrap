@extends('layouts.admin')
@section('title','Categories')
@section('content')
<div class="admin-header"><div><h1>Categories</h1></div></div>
<div class="admin-card" style="padding:20px;margin-bottom:20px;max-width:480px">
  <form method="POST" action="{{ route('admin.categories.store') }}">@csrf
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" required></div>
      <div class="form-group"><label>Icon</label><input name="icon" placeholder="🎨"></div>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">Add Category</button>
  </form>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($categories as $c)
      <tr>
        <td>{{ $c->icon }}</td><td>{{ $c->name }}</td><td>{{ $c->slug }}</td><td>{{ $c->products_count }}</td>
        <td><form action="{{ route('admin.categories.destroy',$c->id) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
          <button class="action-btn danger">🗑</button></form></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
