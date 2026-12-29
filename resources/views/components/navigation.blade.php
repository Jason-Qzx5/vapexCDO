<header class="site-header" data-header>
    <div class="nav-shell">
        <a class="wordmark" href="{{ route('home') }}" aria-label="VapeX home"><span>VAPE</span><b>X</b></a>
        <nav class="desktop-nav" aria-label="Primary navigation">
            <a class="{{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a>
            <a class="{{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}">About</a>
            <a class="{{ request()->routeIs('products*') ? 'is-active' : '' }}" href="{{ route('products') }}">Product Information</a>
            <a class="{{ request()->routeIs('contact') ? 'is-active' : '' }}" href="{{ route('contact') }}">Contact</a>
        </nav>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
            <span class="sr-only">Open navigation menu</span><span></span><span></span>
        </button>
    </div>
    <nav class="mobile-nav" id="mobile-menu" aria-label="Mobile navigation" data-mobile-nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('products') }}">Product Information</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
</header>
