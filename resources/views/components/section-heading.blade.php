@props(['eyebrow', 'title', 'description' => null])
<header class="section-heading" data-reveal>
    <p class="eyebrow">{{ $eyebrow }}</p>
    <h2>{{ $title }}</h2>
    @if($description)<p class="section-description">{{ $description }}</p>@endif
</header>
