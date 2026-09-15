@extends('layouts.admin')
@section('title', $product ? 'Edit Product' : 'Add Product')
@section('content')
<div class="admin-header"><div><h1>{{ $product ? 'Edit' : 'Add' }} Product</h1></div></div>
<div class="admin-card" style="padding:24px;max-width:640px">
  <form method="POST" action="{{ $product ? route('admin.products.update',$product->id) : route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    @if($product) @method('PUT') @endif
    <div class="form-group"><label>Title *</label><input name="title" value="{{ old('title',$product->title??'') }}" required></div>
    <div class="form-group"><label>Category *</label>
      <select name="category_id" required>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(old('category_id',$product->category_id??'')==$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Price *</label><input type="number" step="0.01" name="price" value="{{ old('price',$product->price??'') }}" required></div>
      <div class="form-group"><label>Compare Price</label><input type="number" step="0.01" name="compare_price" value="{{ old('compare_price',$product->compare_price??'') }}"></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description">{{ old('description',$product->description??'') }}</textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Badge</label><input name="badge" value="{{ old('badge',$product->badge??'') }}" placeholder="Hot, New..."></div>
      <div class="form-group"><label>File Format</label><input name="file_format" value="{{ old('file_format',$product->file_format??'') }}"></div>
    </div>
    <div class="form-group"><label>Product File (ZIP/PDF)</label><input type="file" name="file"></div>
    <div class="form-group">
      <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active??true))> Active</label>
      <label style="margin-left:16px"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured??false))> Featured</label>
    </div>
    <button type="submit" class="btn btn-primary">Save Product</button>
  </form>
</div>
@endsection
