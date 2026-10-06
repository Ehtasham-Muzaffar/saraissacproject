@extends('layouts.store')
@section('title', 'Terms of Service — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Legal</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            Terms of Service
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            Please read these terms and conditions carefully before using our website.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-[2rem] shadow-card overflow-hidden scroll-reveal border border-gray-100">
            <div class="p-10 sm:p-16 space-y-12 font-body text-gray-600 text-sm leading-relaxed">
                
                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-emerald);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">1. General Conditions</h2>
                    <p>By visiting our site and/ or purchasing something from us, you engage in our "Service" and agree to be bound by the following terms and conditions. We reserve the right to refuse service to anyone for any reason at any time.</p>
                </div>
                
                <hr class="border-gray-100">

                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-gold);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">2. Products and Pricing</h2>
                    <p>Prices for our products are subject to change without notice. We reserve the right at any time to modify or discontinue the Service (or any part or content thereof) without notice at any time. We have made every effort to display as accurately as possible the colors and images of our products.</p>
                </div>
                
                <hr class="border-gray-100">

                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-emerald);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">3. Accuracy of Billing</h2>
                    <p>You agree to provide current, complete and accurate purchase and account information for all purchases made at our store. You agree to promptly update your account and other information so that we can complete your transactions and contact you as needed.</p>
                </div>
                
                <hr class="border-gray-100">

                <div class="relative group">
                    <div class="absolute -left-5 sm:-left-8 top-0 w-1.5 h-full rounded-r-md transition-colors" style="background: var(--c-gold);"></div>
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-5 group-hover:text-emerald-700 transition-colors">4. Governing Law</h2>
                    <p>These Terms of Service and any separate agreements whereby we provide you Services shall be governed by and construed in accordance with the laws of Pakistan.</p>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
