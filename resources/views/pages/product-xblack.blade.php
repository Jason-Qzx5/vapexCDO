@extends('layouts.app')
@section('title', 'XBLACK Battery V3 — VapeX')
@section('content')
<section class="page-hero"><div class="shell"><p class="eyebrow">Product Identification</p><h1>XBLACK Battery V3.</h1></div></section>
<section class="content-section"><div class="shell detail-grid">
    <div class="detail-visual" data-reveal><span>X3</span><small>Product image pending verification</small></div>
    <article class="detail-info" data-reveal>
        <dl><div><dt>Brand</dt><dd>XBLACK</dd></div><div><dt>Model</dt><dd>Battery V3</dd></div><div><dt>Category</dt><dd>Battery</dd></div><div><dt>Manufacturer</dt><dd>Pending verification</dd></div><div><dt>Technical specifications</dt><dd>Pending manufacturer documentation</dd></div><div><dt>Compliance documentation</dt><dd>Not verified</dd></div></dl>
        <div class="notice">No performance, safety, certification, or regulatory claim is presented until supported by applicable source documentation.</div>
        <a class="text-link" href="{{ route('products') }}">← Back to product information</a>
    </article>
</div></section>
@endsection
