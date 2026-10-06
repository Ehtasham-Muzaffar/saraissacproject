@extends('layouts.store')
@section('title', 'Privacy Policy — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Legal</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            Privacy Policy
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            How we collect, use, and protect your personal information.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-[2rem] shadow-card overflow-hidden scroll-reveal border border-gray-100">
            <div class="p-10 sm:p-16 space-y-12 font-body text-gray-600 text-sm leading-relaxed">
                
                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-emerald);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">1. Information Collection</h2>
                    <p>We collect information from you when you register on our site, place an order, subscribe to our newsletter, or fill out a form. The collected information includes your name, email address, mailing address, and phone number.</p>
                </div>
                
                <hr class="border-gray-100">

                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-gold);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">2. Use of Information</h2>
                    <p class="mb-4">Any of the information we collect from you may be used in one of the following ways:</p>
                    <ul class="list-disc pl-5 space-y-3 marker:text-gray-300">
                        <li>To personalize your experience and improve customer service.</li>
                        <li>To process transactions and deliver your purchased products.</li>
                        <li>To send periodic emails regarding your order or other products and services.</li>
                    </ul>
                </div>
                
                <hr class="border-gray-100">

                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-emerald);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">3. Information Protection</h2>
                    <p>We implement a variety of security measures to maintain the safety of your personal information when you place an order or enter, submit, or access your personal information.</p>
                </div>
                
                <hr class="border-gray-100">

                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-gold);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">4. Third-Party Disclosure</h2>
                    <p>We do not sell, trade, or otherwise transfer to outside parties your personally identifiable information. This does not include trusted third parties who assist us in operating our website, conducting our business, or servicing you, so long as those parties agree to keep this information confidential.</p>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
