@extends('layouts.admin')
@section('title','Pages')
@section('content')
<div class="admin-header">
  <div><h1>Pages (CMS)</h1><p>Edit Terms, FAQ, or create new pages</p></div>
  <a href="{{ route('admin.pages.create') }}" class="btn btn-primary btn-sm">+ New Page</a>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Title</th><th>Slug</th><th>Nav</th><th>Footer</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($pages as $p)
      <tr>
        <td><strong>{{ $p->title }}</strong></td>
        <td><a href="{{ url('/p/'.$p->slug) }}" target="_blank"><code>{{ $p->slug }}</code></a></td>
        <td>{{ $p->show_in_nav ? 'Yes' : '—' }}</td>
        <td>{{ $p->show_in_footer ? 'Yes' : '—' }}</td>
        <td><span class="status {{ $p->is_published?'active':'rejected' }}">{{ $p->is_published?'Live':'Draft' }}</span></td>
        <td>
          <a href="{{ route('admin.pages.edit',$p->id) }}" class="action-btn">✏️</a>
          <form action="{{ route('admin.pages.destroy',$p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete page?')">@csrf @method('DELETE')
            <button class="action-btn danger">🗑</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
