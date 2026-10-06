@extends('layouts.store')
@section('title', 'Frequently Asked Questions — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Support Center</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            FAQs
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            Find answers to your most common questions about ordering, shipping, and returns.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="space-y-4 scroll-reveal" x-data="{ active: null }">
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
            <div class="bg-white rounded-[1.25rem] shadow-card border border-gray-100 overflow-hidden transition-all duration-300 group hover:border-emerald-200">
                <button @click="active === {{ $index }} ? active = null : active = {{ $index }}" 
                        class="w-full text-left px-8 py-6 flex items-center justify-between focus:outline-none bg-white hover:bg-gray-50/50 transition-colors">
                    <span class="font-heading text-lg font-bold text-gray-900 pr-4 group-hover:text-emerald-700 transition-colors">{{ $faq['q'] }}</span>
                    <span class="flex-shrink-0 transition-transform duration-300 w-8 h-8 rounded-full flex items-center justify-center bg-gray-50 group-hover:bg-emerald-50"
                          style="color: var(--c-gold);"
                          :class="{'rotate-180': active === {{ $index }}}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="active === {{ $index }}" x-collapse x-cloak class="px-8 pb-6 bg-white">
                    <p class="font-body text-gray-600 leading-relaxed text-sm">{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
