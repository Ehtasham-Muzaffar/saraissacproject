@extends('layouts.store')
@section('title', 'Sitemap — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Browse the complete HTML sitemap for ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . ' including collections, client care, and store policy pages.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Directory</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Sitemap
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            Navigate every collection, client care resource, and maison directory page.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-neutral-200/80 p-8 sm:p-14 scroll-reveal">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">01</span>
                    <h3 class="font-heading text-2xl font-normal text-[#141414] pb-4 mb-6 border-b border-neutral-200/80">Shop</h3>
                    <ul class="space-y-3.5 text-sm text-[#6E6D6B]">
                        <li><a href="{{ route('store.shop') }}" class="hover:text-[#141414] transition-colors">All Products</a></li>
                        <li><a href="{{ route('store.shop', ['category' => 'clothes']) }}" class="hover:text-[#141414] transition-colors">Clothes &amp; Apparel</a></li>
                        <li><a href="{{ route('store.shop', ['category' => 'jewelry']) }}" class="hover:text-[#141414] transition-colors">Fine Jewelry</a></li>
                        <li><a href="{{ route('store.cart') }}" class="hover:text-[#141414] transition-colors">Shopping Bag</a></li>
                    </ul>
                </div>

                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">02</span>
                    <h3 class="font-heading text-2xl font-normal text-[#141414] pb-4 mb-6 border-b border-neutral-200/80">Client Care</h3>
                    <ul class="space-y-3.5 text-sm text-[#6E6D6B]">
                        <li><a href="{{ route('store.faq') }}" class="hover:text-[#141414] transition-colors">FAQs</a></li>
                        <li><a href="{{ route('store.returns') }}" class="hover:text-[#141414] transition-colors">Returns &amp; Exchanges</a></li>
                        <li><a href="{{ route('store.shipping') }}" class="hover:text-[#141414] transition-colors">Shipping Information</a></li>
                        <li><a href="{{ route('store.contact') }}" class="hover:text-[#141414] transition-colors">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">03</span>
                    <h3 class="font-heading text-2xl font-normal text-[#141414] pb-4 mb-6 border-b border-neutral-200/80">Maison &amp; Legal</h3>
                    <ul class="space-y-3.5 text-sm text-[#6E6D6B]">
                        <li><a href="{{ route('store.about') }}" class="hover:text-[#141414] transition-colors">About Us</a></li>
                        <li><a href="{{ route('store.privacy') }}" class="hover:text-[#141414] transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('store.terms') }}" class="hover:text-[#141414] transition-colors">Terms of Service</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
