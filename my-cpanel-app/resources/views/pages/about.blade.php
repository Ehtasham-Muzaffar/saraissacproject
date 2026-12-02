@extends('layouts.store')
@section('title', 'About Us — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Discover the story, craftsmanship, and luxury pret & handcrafted jewelry heritage behind ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . '.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Our Heritage</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            About the Maison
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            Discover the passion, craftsmanship, and quiet elegance behind {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-12">

        <div class="bg-white border border-neutral-200/80 overflow-hidden scroll-reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Left: Editorial Portrait --}}
                <div class="lg:col-span-5 relative min-h-[380px] lg:min-h-[560px] bg-[#F3F1ED]">
                    <img src="/images/hero-banner-new.webp?v=2"
                         alt="About {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}"
                         class="absolute inset-0 w-full h-full object-cover object-right"
                         onerror="this.onerror=null;this.src='/images/hero-banner-new.jpg?v=2'">
                </div>

                {{-- Right: Narrative --}}
                <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center">
                    <span class="micro-label text-[#9A7B4F] block mb-3">The Philosophy</span>
                    <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-normal tracking-tight text-[#141414] leading-[1.1] mb-7">
                        Designed with Passion.<br>
                        <span class="italic text-[#9A7B4F]">Worn with Confidence.</span>
                    </h2>
                    <div class="space-y-5 text-[#6E6D6B] text-sm sm:text-base leading-relaxed font-light mb-10">
                        <p>
                            {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} was born out of a profound love for traditional Pakistani aesthetics blended seamlessly with modern elegance. We believe that what you wear is an extension of who you are, and every piece should tell a story of confidence and grace.
                        </p>
                        <p>
                            Our collections feature handcrafted heirloom jewelry and carefully curated clothing lines that celebrate the rich heritage of artisanal mastery. From luminous fabrics to intricate hand-finished detailing, every creation meets our highest atelier standards.
                        </p>
                    </div>

                    {{-- Architectural Pillars --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-8 border-t border-neutral-200/70">
                        <div class="p-6 bg-[#FAF9F6] border border-neutral-200/70">
                            <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">01 · Mission</span>
                            <p class="font-heading text-xl font-medium text-[#141414] mb-1.5">Our Mission</p>
                            <p class="text-xs text-[#6E6D6B] font-light leading-relaxed">To craft authentic, timeless fashion that empowers effortless individuality.</p>
                        </div>
                        <div class="p-6 bg-[#FAF9F6] border border-neutral-200/70">
                            <span class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] block mb-2">02 · Promise</span>
                            <p class="font-heading text-xl font-medium text-[#141414] mb-1.5">Our Promise</p>
                            <p class="text-xs text-[#6E6D6B] font-light leading-relaxed">Uncompromising craftsmanship paired with attentive personal service.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
