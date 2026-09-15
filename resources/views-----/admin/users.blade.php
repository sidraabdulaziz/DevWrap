@extends('layouts.admin')
@section('title','Users')
@section('content')
<div class="admin-header"><div><h1>Users</h1></div></div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>User</th><th>Phone</th><th>Orders</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($users as $u)
      <tr>
        <td><strong>{{ $u->name }}</strong><br><small>{{ $u->email }}</small></td>
        <td>{{ $u->phone ?? '—' }}</td>
        <td>{{ $u->orders_count }}</td>
        <td><span class="status {{ $u->is_blocked?'rejected':'active' }}">{{ $u->is_blocked?'Blocked':'Active' }}</span></td>
        <td>
          <form action="{{ route('admin.users.block',$u->id) }}" method="POST" style="display:inline">@csrf
            <button class="action-btn">{{ $u->is_blocked?'Unblock':'Block' }}</button>
          </form>
          <form action="{{ route('admin.users.destroy',$u->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')
            <button class="action-btn danger">🗑</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div style="padding:16px">{{ $users->links() }}</div>
</div>
@endsection
