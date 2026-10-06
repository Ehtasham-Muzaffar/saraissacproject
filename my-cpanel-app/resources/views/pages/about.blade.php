@extends('layouts.store')
@section('title', 'About Us — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Our Heritage</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            About Us
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            Discover the passion, craftsmanship, and elegance behind {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-[2rem] shadow-card border border-gray-100 overflow-hidden scroll-reveal max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                {{-- Left: Image --}}
                <div class="relative h-[400px] lg:h-auto">
                    <img src="/images/hero-banner-new.jpg" alt="About {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}" class="absolute inset-0 w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1601004890684-d8cbf643f5f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                </div>
                
                {{-- Right: Content --}}
                <div class="p-10 lg:p-14 flex flex-col justify-center">
                    <h2 class="font-heading text-3xl font-bold text-gray-900 mb-6">
                        Designed with Passion.<br>
                        <span class="italic font-light" style="color: var(--c-emerald);">Worn with Confidence.</span>
                    </h2>
                    <div class="space-y-5 text-gray-500 text-sm leading-relaxed font-body mb-10">
                        <p>
                            {{ \App\Models\Setting::get('site_title', 'Sara & Issac') }} was born out of a profound love for traditional Pakistani aesthetics blended seamlessly with modern elegance. We believe that what you wear is an extension of who you are, and every piece should tell a story of confidence and grace.
                        </p>
                        <p>
                            Our collections feature premium, handcrafted jewelry and carefully curated clothing lines that celebrate the rich heritage of craftsmanship. From luxurious fabrics to intricate detailing, we ensure that every item meets our highest standards of quality.
                        </p>
                    </div>
                    
                    {{-- Feature Blocks --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-auto">
                        <div class="p-5 rounded-2xl border border-gray-100 hover:border-emerald-200 transition-all duration-300 group cursor-default" style="background: var(--c-emerald-lt);">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 transition-transform group-hover:scale-110 bg-white shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" style="color: var(--c-emerald);" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.315 48.315 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z"/></svg>
                            </div>
                            <p class="font-semibold text-gray-900 mb-1">Our Mission</p>
                            <p class="text-xs text-gray-500 leading-relaxed font-body">To provide premium, authentic fashion that empowers you.</p>
                        </div>
                        <div class="p-5 rounded-2xl border border-gray-100 hover:border-yellow-200 transition-all duration-300 group cursor-default" style="background: var(--c-gold-lt);">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 transition-transform group-hover:scale-110 bg-white shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" style="color: var(--c-gold-dk);" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                            </div>
                            <p class="font-semibold text-gray-900 mb-1">Our Promise</p>
                            <p class="text-xs text-gray-500 leading-relaxed font-body">Uncompromising quality and a seamless shopping experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
