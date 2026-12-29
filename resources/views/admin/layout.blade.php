<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','VapeX Admin')</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="wordmark" href="{{ route('admin.dashboard') }}"><span>VAPE</span><b>X</b></a>
        <nav>
            <a class="is-active" href="{{ route('admin.products.index') }}">Products</a>
            <a href="{{ route('home') }}">View website</a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sign out</button></form>
    </aside>
    <main class="admin-main">@yield('content')</main>
</div>
</body></html>
