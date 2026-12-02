@extends('layouts.store')
@section('title', 'Shipping Information — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Nationwide shipping details, delivery timeframes for Lahore and across Pakistan, Cash on Delivery (COD), and complimentary delivery thresholds at ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Delivery Details</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Shipping Information
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            We prepare and package every atelier order with care so your pieces arrive impeccably across Pakistan.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 scroll-reveal">
            <div class="bg-white p-9 sm:p-11 border border-neutral-200/80">
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-3">01 · Dispatch</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Order Processing</h2>
                <p class="text-[#6E6D6B] text-sm font-light leading-relaxed">
                    Orders are typically processed within 1–2 business days after confirmation. Once dispatched, shipping details are shared via the contact information provided at checkout.
                </p>
            </div>

            <div class="bg-white p-9 sm:p-11 border border-neutral-200/80">
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-3">02 · Transit</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Delivery Timeframes</h2>
                <ul class="space-y-2.5 text-[#6E6D6B] text-sm font-light mb-5">
                    <li><strong class="text-[#141414] font-medium">Lahore:</strong> 2–4 business days</li>
                    <li><strong class="text-[#141414] font-medium">Other Cities Across Pakistan:</strong> 3–7 business days</li>
                </ul>
                <p class="text-xs text-[#6E6D6B]/80 italic border-t border-neutral-200/70 pt-4">
                    Transit times may vary slightly during public holidays or seasonal weather advisories.
                </p>
            </div>
        </div>

        <div class="bg-[#111111] text-[#FAF9F6] p-9 sm:p-14 scroll-reveal">
            <div class="flex flex-col md:flex-row gap-10 items-start md:items-center justify-between">
                <div class="space-y-5 max-w-xl">
                    <span class="micro-label text-[#B89B5E] block">03 · Rates &amp; Privileges</span>
                    <h2 class="font-heading text-3xl sm:text-4xl font-normal text-[#FAF9F6]">Shipping Charges</h2>
                    <div class="space-y-3 text-sm text-[#FAF9F6]/75 font-light leading-relaxed">
                        <p>— Standard flat delivery fee of <strong class="text-[#FAF9F6] font-medium">Rs. {{ number_format(\App\Models\Setting::get('shipping_flat_fee', 250)) }}</strong> applies to orders below Rs. {{ number_format(\App\Models\Setting::get('free_shipping_threshold', 5000)) }}.</p>
                        <p>— <strong class="text-[#D4BE8D] font-medium">COMPLIMENTARY DELIVERY</strong> is offered on all orders of Rs. {{ number_format(\App\Models\Setting::get('free_shipping_threshold', 5000)) }} or above nationwide.</p>
                    </div>
                </div>
                <div class="w-full md:w-64 border border-white/15 p-7 text-center bg-white/5">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-[#B89B5E] mb-2">Available Nationwide</p>
                    <p class="font-heading text-2xl font-normal text-[#FAF9F6] mb-1">Cash on Delivery</p>
                    <p class="text-xs text-[#FAF9F6]/60 font-light">Pay seamlessly at your doorstep across Pakistan.</p>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
