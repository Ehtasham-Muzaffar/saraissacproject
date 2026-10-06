@extends('layouts.store')
@section('title', 'Return & Exchange Policy — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Customer Care</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            Returns & Exchanges
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            We want you to love your purchase. Every order is carefully checked before dispatch.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-[2rem] shadow-card overflow-hidden scroll-reveal border border-gray-100">
            <div class="p-10 sm:p-16 space-y-12">
                
                {{-- Section 1 --}}
                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-gold);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">1. Exchange Policy</h2>
                    <ul class="space-y-4 font-body text-gray-600 text-sm leading-relaxed">
                        <li class="flex items-start">
                            <span class="mr-3 font-bold text-lg leading-none" style="color: var(--c-gold);">•</span>
                            <span>Exchange requests must be made within 3 days of receiving the order.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-3 font-bold text-lg leading-none" style="color: var(--c-gold);">•</span>
                            <span>The item must be unused, unworn, unwashed, and have its original tags and packaging intact.</span>
                        </li>
                        <li class="flex items-start">
                            <span class="mr-3 font-bold text-lg leading-none" style="color: var(--c-gold);">•</span>
                            <span>Exchange is available for size issues or if the wrong product is sent, subject to availability.</span>
                        </li>
                    </ul>
                </div>

                <hr class="border-gray-100">

                {{-- Section 2 --}}
                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-emerald);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">2. Damaged or Wrong Product</h2>
                    <div class="space-y-4 font-body text-gray-600 text-sm leading-relaxed">
                        <p>If you receive a damaged, defective, or incorrect item, please contact us within 3 days and send clear photos/videos of the product and packaging.</p>
                        <p>If the issue is confirmed to be from our side, {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} will cover the applicable return/exchange delivery cost.</p>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- Section 3 --}}
                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-gold);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">3. Refund Policy</h2>
                    <div class="space-y-4 font-body text-gray-600 text-sm leading-relaxed">
                        <p>For approved refund cases, the refund will be processed after the returned product has been received and inspected.</p>
                        <p>For COD orders, the customer may be asked to provide accurate bank/mobile-wallet details for the refund.</p>
                        <p>Original delivery charges are generally non-refundable, except when the error or defect is confirmed to be from our side.</p>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- Section 4 --}}
                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full bg-red-600 rounded-r-md transition-colors"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-red-600 transition-colors">4. Non-Returnable Items</h2>
                    <ul class="space-y-4 font-body text-gray-600 text-sm">
                        <li class="flex items-start"><span class="text-red-500 mr-3 font-bold text-sm bg-red-50 w-5 h-5 flex items-center justify-center rounded-full leading-none">✕</span> <span class="pt-0.5">Items that have been worn or washed</span></li>
                        <li class="flex items-start"><span class="text-red-500 mr-3 font-bold text-sm bg-red-50 w-5 h-5 flex items-center justify-center rounded-full leading-none">✕</span> <span class="pt-0.5">Items that have been altered or damaged by the customer</span></li>
                        <li class="flex items-start"><span class="text-red-500 mr-3 font-bold text-sm bg-red-50 w-5 h-5 flex items-center justify-center rounded-full leading-none">✕</span> <span class="pt-0.5">Items without original tags/packaging</span></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
