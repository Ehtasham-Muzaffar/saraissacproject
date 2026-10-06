@extends('layouts.store')
@section('title', 'Sitemap — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Navigation</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            Sitemap
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            Navigate through our store easily.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-[2rem] shadow-card border border-gray-100 p-10 sm:p-14 scroll-reveal">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 font-body">
                
                {{-- Column 1 --}}
                <div class="p-6 rounded-2xl border border-gray-50 hover:border-emerald-100 transition-colors bg-gray-50/50">
                    <h3 class="font-heading text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4">Shop</h3>
                    <ul class="space-y-4 text-gray-600 text-sm font-semibold">
                        <li><a href="{{ route('store.shop') }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-gold);"></span> All Products</a></li>
                        <li><a href="{{ route('store.shop', ['category' => 'clothes']) }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-gold);"></span> Clothes & Apparel</a></li>
                        <li><a href="{{ route('store.shop', ['category' => 'jewelry']) }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-gold);"></span> Jewelry</a></li>
                        <li><a href="{{ route('store.cart') }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-gold);"></span> My Cart</a></li>
                    </ul>
                </div>
                
                {{-- Column 2 --}}
                <div class="p-6 rounded-2xl border border-gray-50 hover:border-emerald-100 transition-colors bg-gray-50/50">
                    <h3 class="font-heading text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4">Support</h3>
                    <ul class="space-y-4 text-gray-600 text-sm font-semibold">
                        <li><a href="{{ route('store.faq') }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-emerald);"></span> FAQs</a></li>
                        <li><a href="{{ route('store.returns') }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-emerald);"></span> Return Policy</a></li>
                        <li><a href="{{ route('store.shipping') }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-emerald);"></span> Shipping Info</a></li>
                        <li><a href="{{ route('store.contact') }}" class="hover:text-emerald-700 transition-colors flex items-center group"><span class="w-1.5 h-1.5 rounded-full mr-4 group-hover:scale-150 transition-transform" style="background: var(--c-emerald);"></span> Contact Us</a></li>
                    </ul>
                </div>
                
                {{-- Column 3 --}}
                <div class="p-6 rounded-2xl border border-gray-50 hover:border-emerald-100 transition-colors bg-gray-50/50">
                    <h3 class="font-heading text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4">Legal</h3>
                    <ul class="space-y-4 text-gray-600 text-sm font-semibold">
                        <li><a href="{{ route('store.about') }}" class="hover:text-gray-900 transition-colors flex items-center group"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-4 group-hover:scale-150 transition-transform"></span> About Us</a></li>
                        <li><a href="{{ route('store.privacy') }}" class="hover:text-gray-900 transition-colors flex items-center group"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-4 group-hover:scale-150 transition-transform"></span> Privacy Policy</a></li>
                        <li><a href="{{ route('store.terms') }}" class="hover:text-gray-900 transition-colors flex items-center group"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-4 group-hover:scale-150 transition-transform"></span> Terms of Service</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
