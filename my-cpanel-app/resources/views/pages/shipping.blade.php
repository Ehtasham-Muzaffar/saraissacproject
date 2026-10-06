@extends('layouts.store')
@section('title', 'Shipping Information — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Delivery Details</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            Shipping Info
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            We take great care in preparing and packaging every order so that your purchase reaches you safely and on time.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-5xl mx-auto">
            
            {{-- Main Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12 scroll-reveal">
                
                <div class="bg-white rounded-[2rem] p-10 shadow-card border border-gray-100 hover:border-emerald-200 transition-all hover:shadow-xl group">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 border border-emerald-100 transition-transform group-hover:scale-110" style="background: var(--c-emerald-lt);">
                        <svg class="w-7 h-7" style="color: var(--c-emerald);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-4 group-hover:text-emerald-700 transition-colors">Order Processing</h2>
                    <p class="font-body text-gray-500 text-sm leading-relaxed">Orders are usually processed within 1–2 business days after confirmation. Once your order has been dispatched, you may receive an order or shipping confirmation through the contact details provided at checkout.</p>
                </div>

                <div class="bg-white rounded-[2rem] p-10 shadow-card border border-gray-100 hover:border-yellow-200 transition-all hover:shadow-xl group">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 border border-yellow-200 transition-transform group-hover:scale-110" style="background: var(--c-gold-lt);">
                        <svg class="w-7 h-7" style="color: var(--c-gold-dk);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-4 group-hover:text-yellow-700 transition-colors">Delivery Time</h2>
                    <ul class="space-y-3 font-body text-gray-600 mb-4 text-sm">
                        <li class="flex items-center"><span class="w-2 h-2 rounded-full mr-3 shadow-sm" style="background: var(--c-gold);"></span><strong>Lahore:</strong>&nbsp;2–4 business days</li>
                        <li class="flex items-center"><span class="w-2 h-2 rounded-full mr-3 shadow-sm" style="background: var(--c-gold);"></span><strong>Other cities:</strong>&nbsp;3–7 business days</li>
                    </ul>
                    <p class="font-body text-xs text-gray-400 italic mt-6 border-t border-gray-100 pt-4">Delivery times may vary due to courier operations, weather conditions, or public holidays.</p>
                </div>

            </div>

            {{-- Shipping Charges Card --}}
            <div class="rounded-[2rem] p-10 sm:p-14 shadow-card mb-12 scroll-reveal relative overflow-hidden" style="background: var(--c-emerald);">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-5"></div>
                <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 rounded-full opacity-10" style="background: var(--c-gold);"></div>
                
                <h2 class="font-display text-3xl mb-8" style="color: var(--c-gold);">Shipping Charges</h2>
                <div class="flex flex-col md:flex-row gap-10 items-start md:items-center relative z-10">
                    <div class="flex-1 space-y-5 font-body text-white/90">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 mr-4 flex-shrink-0 mt-0.5" style="color: var(--c-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p class="text-base leading-relaxed">Rs. {{ number_format(\App\Models\Setting::get('shipping_flat_fee', 250)) }} delivery charges apply to orders below Rs. {{ number_format(\App\Models\Setting::get('free_shipping_threshold', 5000)) }}.</p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-6 h-6 mr-4 flex-shrink-0 mt-0.5" style="color: var(--c-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p class="text-base leading-relaxed"><strong>FREE DELIVERY</strong> is available on orders of Rs. {{ number_format(\App\Models\Setting::get('free_shipping_threshold', 5000)) }} or above within Pakistan.</p>
                        </div>
                    </div>
                    <div class="w-full md:w-auto bg-white/10 rounded-2xl p-8 backdrop-blur-md border border-white/20 text-center shadow-lg min-w-[240px]">
                        <div class="w-12 h-12 text-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md" style="background: var(--c-gold);">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <p class="font-heading text-xl font-bold mb-1" style="color: var(--c-gold-lt);">Cash on Delivery</p>
                        <p class="font-body text-sm text-white/80 max-w-xs mx-auto">Available within Pakistan.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
