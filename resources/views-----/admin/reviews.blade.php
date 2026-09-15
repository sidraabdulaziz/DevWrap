@extends('layouts.admin')
@section('title','Reviews')
@section('content')
<div class="admin-header"><div><h1>Product Reviews</h1></div></div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Product</th><th>User</th><th>Rating</th><th>Comment</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($reviews as $r)
      <tr>
        <td>{{ $r->product->title ?? '—' }}</td>
        <td>{{ $r->user->name ?? '—' }}</td>
        <td style="color:#f59e0b">@for($i=1;$i<=5;$i++){{ $i <= $r->rating ? '★' : '☆' }}@endfor</td>
        <td style="max-width:220px">{{ Str::limit($r->comment, 80) }}</td>
        <td><span class="status {{ $r->is_approved?'active':'rejected' }}">{{ $r->is_approved?'Visible':'Hidden' }}</span></td>
        <td>
          <form action="{{ route('admin.reviews.toggle',$r->id) }}" method="POST" style="display:inline">@csrf
            <button class="action-btn">{{ $r->is_approved?'Hide':'Show' }}</button>
          </form>
          <form action="{{ route('admin.reviews.destroy',$r->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
            <button class="action-btn danger">🗑</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div style="padding:16px">{{ $reviews->links() }}</div>
</div>
@endsection
