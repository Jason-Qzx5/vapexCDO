@extends('layouts.app')
@section('title', $product->display_name.' — VapeX')
@section('content')
<section class="page-hero"><div class="shell"><p class="eyebrow">Product Identification</p><h1>{{ $product->display_name }}.</h1></div></section>
<section class="content-section"><div class="shell detail-grid">
    <div class="detail-visual" data-reveal>
        @if($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->display_name }}">
        @else
            <span>{{ strtoupper(substr($product->brand, 0, 1).substr($product->name, 0, 1)) }}</span>
            <small>Product image pending verification</small>
        @endif
    </div>
    <article class="detail-info" data-reveal>
        <dl>
            <div><dt>Brand</dt><dd>{{ $product->brand }}</dd></div>
            <div><dt>Model</dt><dd>{{ $product->name }}</dd></div>
            <div><dt>Category</dt><dd>{{ $product->category ?: 'Pending verification' }}</dd></div>
            <div><dt>Manufacturer</dt><dd>{{ $product->manufacturer ?: 'Pending verification' }}</dd></div>
            <div><dt>Compliance documentation</dt><dd>{{ $product->compliance_status }}</dd></div>
            <div><dt>Available stock</dt><dd class="{{ $product->stock === 0 ? 'stock-empty' : '' }}">{{ number_format($product->stock) }} {{ $product->stock === 1 ? 'unit' : 'units' }}</dd></div>
        </dl>
        <section class="product-profile" aria-label="Product profile">
            <p class="eyebrow">Profile / 6</p>
            @foreach([
                'Menthol' => $product->menthol_rating,
                'Flavor' => $product->flavor_rating,
                'Sweetness' => $product->sweetness_rating,
                'Sensation' => $product->sensation_rating,
            ] as $label => $rating)
                <div class="profile-row">
                    <div class="profile-label"><span>{{ $label }}</span><strong>{{ $rating }} / 6</strong></div>
                    <div class="profile-stars" role="meter" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="6" aria-valuenow="{{ $rating }}">
                        @for($segment = 1; $segment <= 6; $segment++)
                            <span class="{{ $segment <= $rating ? 'is-filled' : '' }}" aria-hidden="true">★</span>
                        @endfor
                    </div>
                </div>
            @endforeach
            @if($product->recommendation)
                <div class="recommendation">
                    <span>Recommendation</span>
                    <p>{{ $product->recommendation }}</p>
                </div>
            @endif
        </section>
        @if($product->description)<div class="notice">{{ $product->description }}</div>@endif
        <div class="notice">No performance, safety, certification, or regulatory claim is presented unless supported by applicable source documentation.</div>
        <a class="button button-primary order-messenger-button" href="https://www.facebook.com/messages/t/" target="_blank" rel="noopener noreferrer" data-product-name="{{ $product->display_name }}">
            Order via Messenger
        </a>
        <a class="text-link detail-back-link" href="{{ route('products') }}">← Back to product information</a>
    </article>
</div></section>
@endsection
