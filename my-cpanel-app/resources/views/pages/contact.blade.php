@extends('layouts.store')
@section('title', 'Contact Us — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('content')

<section class="relative py-20 overflow-hidden" aria-labelledby="hero-heading">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--c-emerald-mid) 0%, var(--c-emerald) 50%, #022c22 100%);"></div>
    <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center scroll-reveal">
        <span class="font-display text-xs tracking-[0.35em] uppercase font-semibold block mb-4"
              style="color: var(--c-gold);">Get In Touch</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl md:text-6xl font-bold text-white mb-4">
            Contact Us
        </h1>
        <p class="text-white/80 text-sm max-w-2xl mx-auto leading-relaxed font-body">
            We're here to help! Reach out to us for any questions regarding products, orders, or styling advice.
        </p>
    </div>
</section>

<section class="py-16" style="background: var(--c-offwhite); min-height: 50vh;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
        <div class="mb-10 p-5 rounded-2xl flex items-center gap-4 scroll-reveal" style="background: var(--c-emerald-lt); border: 1px solid rgba(6,78,59,0.1);">
            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0" style="background: var(--c-emerald);">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="font-body text-gray-800 text-sm font-semibold">{{ session('success') }}</p>
        </div>
        @endif

        <div class="bg-white rounded-[2rem] shadow-card border border-gray-100 overflow-hidden scroll-reveal flex flex-col lg:flex-row max-w-6xl mx-auto">
            
            {{-- Left Side: Contact Info --}}
            <div class="lg:w-2/5 p-10 lg:p-14 relative overflow-hidden" style="background: var(--c-emerald);">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-5"></div>
                <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 rounded-full opacity-10" style="background: var(--c-gold);"></div>
                
                <div class="relative z-10 h-full flex flex-col">
                    <h2 class="font-heading text-3xl font-bold text-white mb-3">Direct Contact</h2>
                    <p class="text-white/70 font-body text-sm leading-relaxed mb-12">
                        For immediate assistance, please message us on WhatsApp with your order details.
                    </p>
                    
                    <div class="space-y-8 font-body flex-1">
                        <div class="flex items-start gap-5 group">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 bg-white/10 backdrop-blur-sm border border-white/10 transition-colors group-hover:bg-white/20">
                                <svg class="w-5 h-5" style="color: var(--c-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-white/60 text-[10px] uppercase tracking-[0.2em] mb-1 font-bold">WhatsApp / Phone</p>
                                <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your store.') }}" class="text-lg text-white font-semibold hover:text-gray-200 transition-colors block">{{ \App\Models\Setting::get('contact_phone', '+92 311 7263637') }}</a>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-5 group">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 bg-white/10 backdrop-blur-sm border border-white/10 transition-colors group-hover:bg-white/20">
                                <svg class="w-5 h-5" style="color: var(--c-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-white/60 text-[10px] uppercase tracking-[0.2em] mb-1 font-bold">Email</p>
                                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}" class="text-lg text-white font-semibold hover:text-gray-200 transition-colors block">{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}</a>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-5 group">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 bg-white/10 backdrop-blur-sm border border-white/10 transition-colors group-hover:bg-white/20">
                                <svg class="w-5 h-5" style="color: var(--c-gold);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-white/60 text-[10px] uppercase tracking-[0.2em] mb-1 font-bold">Business Hours</p>
                                <p class="text-lg text-white font-semibold block">Mon - Sat: 10am - 7pm</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Right Side: Form --}}
            <div class="lg:w-3/5 p-10 lg:p-14">
                <h2 class="font-heading text-3xl font-bold text-gray-900 mb-8">Send a Message</h2>
                <form action="{{ route('store.contact.submit') }}" method="POST" class="space-y-7 font-body">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                        <div class="relative">
                            <label class="block text-[11px] font-bold text-gray-500 mb-2 uppercase tracking-widest">Full Name</label>
                            <input type="text" name="name" required placeholder="Jane Doe" 
                                   class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl px-5 py-3.5 focus:ring-2 focus:bg-white focus:outline-none transition-all placeholder-gray-400"
                                   onfocus="this.style.borderColor='var(--c-emerald)'; this.style.boxShadow='0 0 0 3px rgba(6,78,59,0.1)';"
                                   onblur="this.style.borderColor=''; this.style.boxShadow='';">
                        </div>
                        <div class="relative">
                            <label class="block text-[11px] font-bold text-gray-500 mb-2 uppercase tracking-widest">Email Address</label>
                            <input type="email" name="email" required placeholder="you@email.com" 
                                   class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl px-5 py-3.5 focus:ring-2 focus:bg-white focus:outline-none transition-all placeholder-gray-400"
                                   onfocus="this.style.borderColor='var(--c-emerald)'; this.style.boxShadow='0 0 0 3px rgba(6,78,59,0.1)';"
                                   onblur="this.style.borderColor=''; this.style.boxShadow='';">
                        </div>
                    </div>
                    
                    <div class="relative">
                        <label class="block text-[11px] font-bold text-gray-500 mb-2 uppercase tracking-widest">Order Number (Optional)</label>
                        <input type="text" name="order_number" placeholder="#10234" 
                               class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl px-5 py-3.5 focus:ring-2 focus:bg-white focus:outline-none transition-all placeholder-gray-400"
                               onfocus="this.style.borderColor='var(--c-emerald)'; this.style.boxShadow='0 0 0 3px rgba(6,78,59,0.1)';"
                               onblur="this.style.borderColor=''; this.style.boxShadow='';">
                    </div>
                    
                    <div class="relative">
                        <label class="block text-[11px] font-bold text-gray-500 mb-2 uppercase tracking-widest">Your Message</label>
                        <textarea name="message" rows="5" required placeholder="How can we help you?" 
                                  class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl px-5 py-3.5 focus:ring-2 focus:bg-white focus:outline-none transition-all placeholder-gray-400 resize-none"
                                  onfocus="this.style.borderColor='var(--c-emerald)'; this.style.boxShadow='0 0 0 3px rgba(6,78,59,0.1)';"
                                  onblur="this.style.borderColor=''; this.style.boxShadow='';"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full btn-gold px-8 py-4 rounded-xl text-sm font-bold uppercase tracking-widest text-center shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-3 mt-2">
                        Send Message
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>
            </div>
            
        </div>
    </div>
</section>
@endsection
