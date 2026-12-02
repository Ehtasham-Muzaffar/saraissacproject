@extends('layouts.store')
@section('title', 'Terms of Service — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Review the Terms of Service governing orders, pricing, shipping, intellectual property, and store policies at ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Legal</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Terms of Service
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            Please review these terms and conditions carefully before placing an order with our maison.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-neutral-200/80 p-8 sm:p-14 space-y-12 text-[#6E6D6B] text-sm font-light leading-relaxed scroll-reveal">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 01</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">General Conditions</h2>
                <p>By visiting our site and purchasing from us, you engage in our Service and agree to be bound by the following terms and conditions. We reserve the right to refuse service to anyone for any reason at any time.</p>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 02</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Products and Pricing</h2>
                <p>Prices for our products are subject to change without notice. We reserve the right at any time to modify or discontinue the Service without notice. We have made every effort to display as accurately as possible the colors and textures of our pieces.</p>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 03</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Accuracy of Billing</h2>
                <p>You agree to provide current, complete, and accurate purchase and account information for all orders placed at our store so that we can fulfill your transactions and contact you promptly.</p>
            </div>

            <hr class="border-neutral-200/70">

            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">Clause 04</span>
                <h2 class="font-heading text-3xl font-normal text-[#141414] mb-4">Governing Law</h2>
                <p>These Terms of Service and any separate agreements whereby we provide you Services shall be governed by and construed in accordance with the laws of Pakistan.</p>
            </div>

        </div>
    </div>
</section>
@endsection
