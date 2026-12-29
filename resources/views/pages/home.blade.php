@extends('layouts.app')
@section('title', 'VapeX — Business & Product Information')
@section('meta_description', 'VapeX neutral business and product information for XBLACK and ZFLAVA.')
@section('content')
<section class="hero-section">
    <div class="hero-grid" aria-hidden="true"></div>
    <div class="hero-orbit hero-orbit-one"></div>
    <div class="hero-orbit hero-orbit-two"></div>
    <div class="hero-content" data-hero>
        <p class="eyebrow">Precision / Identification / Information</p>
        <h1>Technology in<br><span>clear focus.</span></h1>
        <p class="hero-description">VapeX presents verified product identification and general business information through a focused, neutral interface.</p>
        <div class="hero-actions">
            <a class="button button-primary" href="{{ route('products') }}">View Product Information</a>
            <a class="text-link" href="{{ route('about') }}">Discover VapeX <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>

<section class="products-section">
    <div class="shell">
        <x-section-heading eyebrow="02 / Product Information" title="Known product references" description="Identification and documentation status only. Specifications remain pending until manufacturer-provided details are verified." />
        <div class="product-grid">
            <article class="product-card" data-reveal>
                <div class="product-visual"><span>X3</span><small>Product image pending</small></div>
                <div class="product-card-body">
                    <p class="eyebrow">XBLACK / Battery</p>
                    <h3>Battery V3</h3>
                    <dl><div><dt>Category</dt><dd>Battery</dd></div><div><dt>Documentation</dt><dd>Pending verification</dd></div></dl>
                    <a class="text-link" href="{{ route('products.xblack') }}">View identification <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <article class="product-card" data-reveal>
                <div class="product-visual product-visual-silver"><span>Z2</span><small>Product image pending</small></div>
                <div class="product-card-body">
                    <p class="eyebrow">ZFLAVA / Clear</p>
                    <h3>V2 Long Clear</h3>
                    <dl><div><dt>Category</dt><dd>V2 Long Clear</dd></div><div><dt>Documentation</dt><dd>Pending verification</dd></div></dl>
                    <a class="text-link" href="{{ route('products.zflava') }}">View identification <span aria-hidden="true">→</span></a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="business-section">
    <div class="shell business-grid">
        <x-section-heading eyebrow="03 / Business" title="Information, not transactions." />
        <div class="business-card" data-reveal>
            <p class="eyebrow">Operating model</p><h3>Pickup-based information</h3><p>Location and fulfillment details have not been supplied and will not be fabricated.</p>
        </div>
        <div class="business-card" data-reveal>
            <p class="eyebrow">Website phase</p><h3>Frontend information only</h3><p>No checkout, payment, ordering, promotion, or inventory transaction is implemented.</p>
        </div>
    </div>
</section>

<section class="contact-band">
    <div class="shell contact-band-inner" data-reveal>
        <div><p class="eyebrow">General information</p><h2>Start with a clear inquiry.</h2></div>
        <a class="button button-secondary" href="{{ route('contact') }}">Contact Information</a>
    </div>
</section>
@endsection
