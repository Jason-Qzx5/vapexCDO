<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <a class="wordmark footer-wordmark" href="{{ route('home') }}" aria-label="VapeX home"><span>VAPE</span><b>X</b></a>
            <p>Neutral product and business information.</p>
        </div>
        <nav aria-label="Footer navigation">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('products') }}">Product Information</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
        <nav aria-label="Legal navigation">
            <a href="{{ route('privacy') }}">Privacy</a>
            <a href="{{ route('terms') }}">Terms</a>
            <a href="{{ route('legal') }}">Legal Information</a>
        </nav>
    </div>
    <div class="footer-meta">
        <p>&copy; {{ date('Y') }} VapeX. All rights reserved.</p>
        <p>Adults 21+ / Verify applicable age requirements.</p>
    </div>
</footer>
