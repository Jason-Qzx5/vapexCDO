@extends('layouts.app')
@section('title', 'FAQ — VapeX')
@section('content')
<section class="page-hero"><div class="shell"><p class="eyebrow">Answers / Reference</p><h1>Frequently Asked Questions.</h1></div></section>
<section class="content-section"><div class="shell faq-list">
    @foreach([
        ['What is this website for?', 'This website provides neutral information about VapeX, known product references, and general business contact status.'],
        ['Can I place an order here?', 'The website does not process orders or payments. Use the Facebook link on a product page to contact VapeX about an item.'],
        ['Does VapeX have a physical pickup location?', 'No verified location has been supplied. Pickup details will be published only after approval.'],
        ['Where are product specifications sourced?', 'Specifications are displayed only after manufacturer-provided documentation is verified. Current technical specifications remain pending.'],
        ['Is compliance information verified?', 'No compliance status is asserted unless applicable documentation has been reviewed and verified.'],
        ['How is personal information handled?', 'See the Privacy Policy for current general information about data handling.'],
    ] as $item)
    <details data-reveal><summary>{{ $item[0] }}<span aria-hidden="true">+</span></summary><p>{{ $item[1] }}</p></details>
    @endforeach
</div></section>
@endsection
