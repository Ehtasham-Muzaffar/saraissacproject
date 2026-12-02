@extends('layouts.store')
@section('title', 'Frequently Asked Questions — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Find answers to frequently asked questions about ordering, Cash on Delivery, nationwide Pakistan delivery, sizing, and exchanges at ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Client Care</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Frequently Asked Questions
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            Essential guidance on ordering, sizing, nationwide delivery, and exchanges.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white border border-neutral-200/80 divide-y divide-neutral-200/70 scroll-reveal" x-data="{ active: 0 }">
            @php
                $storeName = \App\Models\Setting::get('site_title', 'Sara & Issac');
                $flatFee = number_format(\App\Models\Setting::get('shipping_flat_fee', 250));
                $freeAbove = number_format(\App\Models\Setting::get('free_shipping_threshold', 5000));
                $faqs = [
                    ['q' => 'How can I place an order?', 'a' => 'You can place your order directly through our website. Select your desired product, choose the required size or options, add it to your cart, and proceed to checkout.'],
                    ['q' => 'Do you offer Cash on Delivery (COD)?', 'a' => 'Yes, Cash on Delivery is available within Pakistan for eligible orders.'],
                    ['q' => 'What are the delivery charges?', 'a' => "Delivery charges are Rs. {$flatFee} for orders below Rs. {$freeAbove}. Orders of Rs. {$freeAbove} or above qualify for FREE delivery within Pakistan."],
                    ['q' => 'How long does delivery take?', 'a' => 'Orders are generally delivered within 2–7 business days, depending on your location and courier service.'],
                    ['q' => 'Can I exchange my order?', 'a' => 'Yes. Exchanges are available according to our Return & Exchange Policy. Please contact us within 3 days of receiving your order.'],
                    ['q' => 'Can I return an item for a refund?', 'a' => 'Refunds may be available for approved cases according to our Refund & Return Policy. The product will be inspected before a refund is processed.'],
                    ['q' => 'What if I receive a damaged or wrong product?', 'a' => 'Please contact us within 3 days of receiving your order and send clear photos/videos of the product and packaging. We will review the issue and provide an appropriate solution.'],
                    ['q' => 'Can I change or cancel my order?', 'a' => 'If you need to change or cancel your order, please contact us as soon as possible before the order is dispatched. Once an order has been shipped, cancellation may no longer be possible.'],
                    ['q' => 'How can I choose the right size?', 'a' => 'Please check our Size Guide before placing your order. If you are unsure about your size, you can contact us for assistance.'],
                    ['q' => 'Are sale items exchangeable?', 'a' => 'Sale or clearance items may be non-returnable and non-exchangeable, unless the item is received damaged or incorrect.'],
                    ['q' => 'How can I track my order?', 'a' => 'Once your order has been dispatched, tracking information may be shared with you through the contact details provided at checkout.'],
                    ['q' => "How can I contact {$storeName}?", 'a' => 'For questions about products, orders, delivery, or exchanges, please contact us through the WhatsApp number, phone number, or contact form available on our website.'],
                    ['q' => 'Do you deliver all over Pakistan?', 'a' => "Yes, {$storeName} delivers across Pakistan, subject to courier service availability in your area."],
                ];
            @endphp

            @foreach($faqs as $index => $faq)
                <div>
                    <button type="button"
                            @click="active === {{ $index }} ? active = null : active = {{ $index }}"
                            class="w-full text-left px-7 sm:px-10 py-6 flex items-center justify-between gap-4 focus:outline-none group">
                        <span class="font-heading text-xl sm:text-2xl font-normal text-[#141414] group-hover:text-[#9A7B4F] transition-colors">
                            {{ $faq['q'] }}
                        </span>
                        <span class="flex-shrink-0 text-[#6E6D6B] transition-transform duration-300"
                              :class="{'rotate-45 text-[#141414]': active === {{ $index }}}">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                                <path stroke-linecap="round" d="M12 5v14m7-7H5"/>
                            </svg>
                        </span>
                    </button>
                    <div x-show="active === {{ $index }}" x-collapse x-cloak class="px-7 sm:px-10 pb-7">
                        <p class="text-[#6E6D6B] font-light leading-relaxed text-sm">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
