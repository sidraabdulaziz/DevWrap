@extends('layouts.admin')
@section('title','Products')
@section('content')
<div class="admin-header">
  <div><h1>Products</h1></div>
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ Add Product</a>
</div>
<div class="admin-card">
  <table class="admin-table">
    <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Sales</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($products as $p)
      <tr>
        <td><strong>{{ $p->title }}</strong></td>
        <td>{{ $p->category->name ?? '—' }}</td>
        <td>Rs. {{ number_format($p->price,0) }}</td>
        <td>{{ $p->sales_count }}</td>
        <td><span class="status {{ $p->is_active?'active':'rejected' }}">{{ $p->is_active?'Active':'Off' }}</span></td>
        <td>
          <a href="{{ route('admin.products.edit',$p->id) }}" class="action-btn">✏️</a>
          <form action="{{ route('admin.products.destroy',$p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
            <button class="action-btn danger">🗑</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div style="padding:16px">{{ $products->links() }}</div>
</div>
@endsection
