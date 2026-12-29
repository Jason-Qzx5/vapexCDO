@extends('admin.layout')
@section('title','Products — VapeX Admin')
@section('content')
<header class="admin-header">
    <div><p class="eyebrow">Administration</p><h1>Products</h1></div>
    <a class="button button-primary" href="{{ route('admin.products.create') }}">Add product</a>
</header>
@if(session('status'))<div class="admin-status">{{ session('status') }}</div>@endif
<div class="admin-table">
    <table>
        <thead><tr><th>Product</th><th>Category</th><th>Status</th><th>Stock</th><th>Compliance</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $product)
        <tr>
            <td><strong>{{ $product->display_name }}</strong><small>{{ $product->slug }}</small></td>
            <td>{{ $product->category ?: '—' }}</td>
            <td><span class="status {{ $product->is_published ? 'status-live' : '' }}">{{ $product->is_published ? 'Published' : 'Draft' }}</span></td>
            <td>
                <div class="stock-control">
                    <form method="POST" action="{{ route('admin.products.stock', $product) }}">
                        @csrf
                        <input type="hidden" name="action" value="minus">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="stock-button" title="Subtract 1">−</button>
                    </form>
                    <form method="POST" action="{{ route('admin.products.stock', $product) }}" class="stock-set-form">
                        @csrf
                        <input type="hidden" name="action" value="set">
                        <input type="number" name="quantity" min="0" max="1000000" value="{{ $product->stock }}" aria-label="Stock quantity for {{ $product->display_name }}">
                    </form>
                    <form method="POST" action="{{ route('admin.products.stock', $product) }}">
                        @csrf
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="stock-button" title="Add 1">+</button>
                    </form>
                </div>
            </td>
            <td>{{ $product->compliance_status }}</td>
            <td class="row-actions">
                <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button type="submit">Delete</button></form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6">No products have been added.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="admin-pagination">{{ $products->links() }}</div>
@endsection
