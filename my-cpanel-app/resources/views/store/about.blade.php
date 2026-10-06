@extends('layouts.store')

@section('title', 'About Us — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))

@section('content')

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 1. HERO SECTION                                                    --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="relative h-[60vh] min-h-[450px] max-h-[600px] flex items-center justify-center overflow-hidden" aria-label="About Us Hero">
    
    {{-- Background: Emerald gradient similar to the homepage overlays --}}
    <div class="absolute inset-0 w-full h-full bg-[#064E3B]">
        <div class="absolute inset-0"
             style="background: linear-gradient(135deg, rgba(6,78,59,0.95) 0%, rgba(4,120,87,0.85) 100%);"></div>
        <div class="absolute inset-0"
             style="background: linear-gradient(to top, rgba(2,44,34,0.7) 0%, transparent 70%);"></div>
    </div>

    {{-- Hero Content --}}
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mt-12">
        
        <span class="inline-flex items-center gap-2 mb-6 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-[0.25em] border border-yellow-300/40 text-yellow-200 scroll-reveal"
              style="background: rgba(212,175,55,0.15);">
            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 inline-block animate-pulse"></span>
            {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
        </span>
        
        <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-white leading-[1.08] mb-6 drop-shadow-lg scroll-reveal" style="transition-delay: 100ms;">
            About Us
        </h1>
        
        <p class="text-white/85 text-lg md:text-xl font-body max-w-2xl mx-auto leading-relaxed scroll-reveal" style="transition-delay: 200ms;">
            Welcome to {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}, a fashion brand built on a love for beautiful design, timeless elegance, and confident individuality.
        </p>

    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 2. FOUNDER SECTION                                                 --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white" aria-labelledby="founder-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            
            {{-- Left: Image Placeholder (Matches homepage category cards) --}}
            <div class="relative w-full aspect-[3/4] rounded-3xl overflow-hidden shadow-card border border-gray-100 group scroll-reveal">
                
                <div class="absolute inset-0 bg-gray-50 flex flex-col items-center justify-center text-gray-300 transition-transform duration-700 group-hover:scale-105">
                     <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                     </svg>
                     <span class="text-xs uppercase tracking-widest font-bold">Sara Isaac Jacob</span>
                </div>

                {{-- Emerald overlay on hover --}}
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500" 
                     style="background: linear-gradient(to top, rgba(6,78,59,0.3) 0%, transparent 50%); pointer-events: none;"></div>
            </div>

            {{-- Right: Text --}}
            <div class="scroll-reveal" style="transition-delay: 200ms;">
                
                <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-2" style="color: var(--c-emerald);">
                    Meet the Founder
                </span>
                
                <h2 id="founder-heading" class="font-heading text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-4">
                    Sara Isaac Jacob
                </h2>
                
                {{-- Gold Rule from Homepage --}}
                <div class="gold-rule ml-0 mb-6" style="width: 80px;"></div>
                
                <p class="text-sm font-bold uppercase tracking-widest mb-10" style="color: var(--c-gold);">
                    Founder & Creative Director — {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
                </p>

                <div class="space-y-6 text-gray-600 font-body text-lg leading-relaxed">
                    <p>
                        Founded by Sara Isaac Jacob, {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} was created with a simple vision: to bring stylish, comfortable, and thoughtfully designed clothing to women who love expressing themselves through fashion.
                    </p>
                    <p>
                        I believe that fashion is not just about following trends. It is about finding pieces that make you feel confident, comfortable, and uniquely you. Every design and collection at {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} is selected with careful attention to style, quality, detail, and versatility.
                    </p>
                    <p>
                        From elegant everyday wear to outfits for special occasions, our aim is to offer pieces that become a beautiful part of your wardrobe.
                    </p>
                </div>

            </div>
        </div>

    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
{{-- 3. OUR PROMISE SECTION                                             --}}
{{-- ═══════════════════════════════════════════════════════════════════ --}}
<section class="py-24" style="background: var(--c-offwhite);" aria-labelledby="promise-heading">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        
        <span class="text-xs font-display tracking-[0.3em] uppercase font-semibold block mb-2" style="color: var(--c-emerald);">
            Our Promise
        </span>
        
        <h2 id="promise-heading" class="font-heading text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
            A Commitment to Quality
        </h2>
        
        <div class="gold-rule mx-auto mb-12" style="width: 80px;"></div>

        <div class="space-y-8 text-gray-600 font-body text-xl md:text-2xl leading-relaxed max-w-4xl mx-auto font-light">
            <p>
                At {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}, we are committed to creating a shopping experience built on quality, style, trust, and personal attention. As a growing fashion brand, every customer matters to us, and every order is handled with care.
            </p>
            <p>
                What began with a passion for fashion is becoming a brand shaped by creativity, dedication, and the support of our customers.
            </p>
            <p>
                Thank you for being part of the {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} journey.
            </p>
        </div>

        {{-- Quote --}}
        <div class="mt-20 mb-20 scroll-reveal">
            <p class="font-heading text-3xl md:text-4xl text-gray-900 italic font-medium" style="color: var(--c-emerald);">
                "Designed with Passion. Worn with Confidence."
            </p>
        </div>

        {{-- Sign-off --}}
        <div class="inline-flex flex-col items-center scroll-reveal">
            <div class="w-12 h-[2px] mb-6" style="background: var(--c-gold);"></div>
            <p class="font-heading text-2xl font-bold text-gray-900 mb-1">Sara Isaac Jacob</p>
            <p class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-1 mt-2">Founder & Creative Director</p>
            <p class="text-xs font-bold uppercase tracking-widest mt-1" style="color: var(--c-gold);">{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}</p>
        </div>

    </div>
</section>

@endsection
