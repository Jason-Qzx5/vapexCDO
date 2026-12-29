@extends('layouts.app')
@section('title', 'Product Information — VapeX')
@section('content')
<section class="page-hero"><div class="shell"><p class="eyebrow">Catalog / Reference</p><h1>Product Information.</h1></div></section>
<section class="content-section"><div class="shell">
    <x-section-heading eyebrow="Verified data only" title="Known references" description="Manufacturer names, specifications, and compliance documents are not listed until source documentation is available." />
    <div class="product-grid">
        @forelse($products as $product)
        <article class="product-card" data-reveal>
            <div class="product-visual {{ $loop->even ? 'product-visual-silver' : '' }}">
                @if($product->image_path)
                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->display_name }}" loading="lazy">
                @else
                    <span>{{ strtoupper(substr($product->brand, 0, 1).substr($product->name, 0, 1)) }}</span>
                    <small>Product image pending</small>
                @endif
            </div>
            <div class="product-card-body">
                <p class="eyebrow">{{ $product->brand }}</p>
                <h3>{{ $product->name }}</h3>
                <dl>
                    <div><dt>Category</dt><dd>{{ $product->category ?: 'Pending verification' }}</dd></div>
                    <div><dt>Available stock</dt><dd class="{{ $product->stock === 0 ? 'stock-empty' : '' }}">{{ number_format($product->stock) }} {{ $product->stock === 1 ? 'unit' : 'units' }}</dd></div>
                </dl>
                <a class="text-link" href="{{ route('products.show', $product->slug) }}">View product details <span>→</span></a>
            </div>
        </article>
        @empty
        <div class="notice">No published products are available yet.</div>
        @endforelse
    </div>
</div></section>
@endsection
