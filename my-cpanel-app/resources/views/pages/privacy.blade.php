@extends('layouts.store')
@section('title', 'Privacy Policy — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Learn how ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . ' collects, uses, and protects your personal information when you shop our luxury clothing and jewelry store.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Legal</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Privacy Policy
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            How we collect, safeguard, and respect your personal information.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-neutral-200/80 p-8 sm:p-14 space-y-12 text-[#6E6D6B] text-sm font-light leading-relaxed scroll-reveal">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 01</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Information Collection</h2>
                <p>We collect information from you when you register on our site, place an order, subscribe to our newsletter, or fill out a form. The collected information includes your name, email address, mailing address, and phone number.</p>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 02</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Use of Information</h2>
                <p class="mb-4">Any of the information we collect from you may be used in one of the following ways:</p>
                <ul class="space-y-2.5 pl-4 list-disc marker:text-[#B89B5E]">
                    <li>To personalize your experience and improve customer service.</li>
                    <li>To process transactions and deliver your purchased products.</li>
                    <li>To send periodic updates regarding your order or private atelier releases.</li>
                </ul>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 03</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Information Protection</h2>
                <p>We implement strict security measures to maintain the confidentiality and safety of your personal information whenever you place an order or access your details.</p>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 04</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Third-Party Disclosure</h2>
                <p>We do not sell, trade, or otherwise transfer to outside parties your personally identifiable information. This does not include trusted partners who assist us in operating our storefront, fulfilling deliveries, or servicing you under strict confidentiality.</p>
            </div>

        </div>
    </div>
</section>
@endsection
