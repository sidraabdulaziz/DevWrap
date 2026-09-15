@extends('layouts.admin')
@section('title', $page ? 'Edit Page' : 'New Page')
@section('content')
<div class="admin-header"><div><h1>{{ $page ? 'Edit' : 'New' }} Page</h1></div></div>
<div class="admin-card" style="padding:24px;max-width:800px">
  <form method="POST" action="{{ $page ? route('admin.pages.update',$page->id) : route('admin.pages.store') }}">
    @csrf
    @if($page) @method('PUT') @endif
    <div class="form-group"><label>Title *</label><input name="title" value="{{ old('title',$page->title??'') }}" required></div>
    <div class="form-group"><label>Slug</label><input name="slug" value="{{ old('slug',$page->slug??'') }}" placeholder="auto from title"></div>
    <div class="form-group"><label>Content (HTML allowed)</label>
      <textarea name="content" rows="14" style="font-family:monospace;font-size:.9rem">{{ old('content',$page->content??'') }}</textarea>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Meta title</label><input name="meta_title" value="{{ old('meta_title',$page->meta_title??'') }}"></div>
      <div class="form-group"><label>Sort order</label><input type="number" name="sort_order" value="{{ old('sort_order',$page->sort_order??0) }}"></div>
    </div>
    <div class="form-group"><label>Meta description</label><textarea name="meta_description" rows="2">{{ old('meta_description',$page->meta_description??'') }}</textarea></div>
    <div class="form-group" style="display:flex;gap:20px;flex-wrap:wrap">
      <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$page->is_published??true))> Published</label>
      <label><input type="checkbox" name="show_in_footer" value="1" @checked(old('show_in_footer',$page->show_in_footer??true))> Show in footer</label>
      <label><input type="checkbox" name="show_in_nav" value="1" @checked(old('show_in_nav',$page->show_in_nav??false))> Show in nav</label>
    </div>
    <button type="submit" class="btn btn-primary">Save Page</button>
  </form>
</div>
@endsection
