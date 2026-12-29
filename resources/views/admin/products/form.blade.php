@extends('admin.layout')
@section('title', ($product->exists ? 'Edit' : 'Add').' Product — VapeX Admin')
@section('content')
<header class="admin-header">
    <div><p class="eyebrow">Products</p><h1>{{ $product->exists ? 'Edit product' : 'Add product' }}</h1></div>
    <a class="text-link" href="{{ route('admin.products.index') }}">← Back</a>
</header>
@if($errors->any())<div class="notice">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form class="admin-form" method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <div class="form-grid">
        <label>Brand<input name="brand" value="{{ old('brand', $product->brand) }}" required></label>
        <label>Product name / model<input name="name" value="{{ old('name', $product->name) }}" required></label>
        <label>Category<input name="category" value="{{ old('category', $product->category) }}"></label>
        <label>Manufacturer<input name="manufacturer" value="{{ old('manufacturer', $product->manufacturer) }}" placeholder="Pending verification"></label>
        <label>Compliance status<input name="compliance_status" value="{{ old('compliance_status', $product->compliance_status ?: 'Pending verification') }}" required></label>
        <label>Published<select name="is_published"><option value="1" @selected(old('is_published', $product->is_published ?? true))>Published</option><option value="0" @selected(!old('is_published', $product->is_published ?? true))>Draft</option></select></label>
        <label>Available stock<input type="number" name="stock" min="0" max="1000000" value="{{ old('stock', $product->stock ?? 0) }}" required></label>
    </div>
    <fieldset class="rating-fields">
        <legend>Product profile — 0 to 6</legend>
        <div class="form-grid">
            <label>Menthol<input type="number" name="menthol_rating" min="0" max="6" value="{{ old('menthol_rating', $product->menthol_rating ?? 0) }}" required></label>
            <label>Flavor<input type="number" name="flavor_rating" min="0" max="6" value="{{ old('flavor_rating', $product->flavor_rating ?? 0) }}" required></label>
            <label>Sweetness<input type="number" name="sweetness_rating" min="0" max="6" value="{{ old('sweetness_rating', $product->sweetness_rating ?? 0) }}" required></label>
            <label>Sensation<input type="number" name="sensation_rating" min="0" max="6" value="{{ old('sensation_rating', $product->sensation_rating ?? 0) }}" required></label>
        </div>
    </fieldset>
    <label>Recommendation<textarea name="recommendation" rows="3" maxlength="500" placeholder="Example: A cool, balanced profile suited to menthol-oriented users.">{{ old('recommendation', $product->recommendation) }}</textarea></label>
    <label>Description<textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea></label>
    <label>Product image<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
    @if($product->image_path)<div class="admin-preview"><img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->display_name }}"></div>@endif
    <div class="form-actions"><button class="button button-primary" type="submit">{{ $product->exists ? 'Save changes' : 'Create product' }}</button></div>
</form>
@endsection
