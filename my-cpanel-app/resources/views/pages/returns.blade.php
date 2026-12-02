@extends('layouts.store')
@section('title', 'Return & Exchange Policy — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Read the official Return, Exchange & Refund Policy for ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '. Learn about our 3-day exchange window, damaged item coverage, COD refunds, and return eligibility across Pakistan.')
@section('content')

@php
    $returnsHost = preg_replace('/^www\./i', '', request()->getHost());
    $returnsIsLive = !in_array($returnsHost, ['localhost', '127.0.0.1']);
    $returnsScheme = $returnsIsLive ? 'https://' : (request()->isSecure() ? 'https://' : 'http://');
    $returnsUrl = $returnsScheme . $returnsHost . '/return-exchange-policy';
    $returnsPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Return & Exchange Policy — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'),
        'url' => $returnsUrl,
        'description' => 'Official 3-day return, exchange, and refund policy for orders placed with ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . ' in Pakistan.',
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($returnsPageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Client Care</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Returns &amp; Exchanges
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            Every creation undergoes attentive inspection prior to dispatch. Should you require an exchange, our atelier makes the process transparent.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white border border-neutral-200/80 p-8 sm:p-14 space-y-12 scroll-reveal">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Section 01</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-5">Exchange Policy</h2>
                <ul class="space-y-3 text-[#6E6D6B] text-sm font-light leading-relaxed">
                    <li class="flex items-start gap-3"><span class="text-[#B89B5E] mt-0.5">—</span><span>Exchange requests must be made within 3 days of receiving the order.</span></li>
                    <li class="flex items-start gap-3"><span class="text-[#B89B5E] mt-0.5">—</span><span>The item must be unused, unworn, unwashed, and have its original tags and packaging intact.</span></li>
                    <li class="flex items-start gap-3"><span class="text-[#B89B5E] mt-0.5">—</span><span>Exchange is available for size issues or if the wrong product is sent, subject to availability.</span></li>
                </ul>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Section 02</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-5">Damaged or Wrong Product</h2>
                <div class="space-y-4 text-[#6E6D6B] text-sm font-light leading-relaxed">
                    <p>If you receive a damaged, defective, or incorrect item, please contact us within 3 days and send clear photos or videos of the product and packaging.</p>
                    <p>If the issue is confirmed to be from our side, {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} will cover the applicable return or exchange delivery cost.</p>
                </div>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Section 03</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-5">Refund Policy</h2>
                <div class="space-y-4 text-[#6E6D6B] text-sm font-light leading-relaxed">
                    <p>For approved refund cases, the refund will be processed after the returned product has been received and inspected.</p>
                    <p>For COD orders, the customer may be asked to provide accurate bank or mobile-wallet details for the refund.</p>
                    <p>Original delivery charges are generally non-refundable, except when the error or defect is confirmed to be from our side.</p>
                </div>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Section 04</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-5">Non-Returnable Items</h2>
                <ul class="space-y-3 text-[#6E6D6B] text-sm font-light leading-relaxed">
                    <li class="flex items-start gap-3"><span class="text-[#141414]">×</span><span>Items that have been worn or washed</span></li>
                    <li class="flex items-start gap-3"><span class="text-[#141414]">×</span><span>Items that have been altered or damaged by the customer</span></li>
                    <li class="flex items-start gap-3"><span class="text-[#141414]">×</span><span>Items without original tags or packaging</span></li>
                </ul>
            </div>

        </div>
    </div>
</section>
@endsection
