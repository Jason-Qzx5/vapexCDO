<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#08090b">
    <meta name="description" content="@yield('meta_description', 'VapeX provides neutral product and business information.')">
    <title>@yield('title', 'VapeX')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('components.navigation')
    <main id="main-content">@yield('content')</main>
    @include('components.footer')
</body>
</html>
