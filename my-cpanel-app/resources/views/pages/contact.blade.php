@extends('layouts.store')
@section('title', 'Contact Us — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))
@section('meta_description', 'Get in touch with ' . \App\Models\Setting::get('site_title', 'Sara & Issac') . ' customer care for order inquiries, sizing assistance, exchanges, and bespoke styling support.')
@section('content')

<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-16 lg:py-24" aria-labelledby="hero-heading">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 text-center scroll-reveal">
        <span class="micro-label text-[#9A7B4F] block mb-4">Atelier Concierge</span>
        <h1 id="hero-heading" class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-5">
            Contact Us
        </h1>
        <div class="champagne-rule mx-auto mb-6"></div>
        <p class="text-[#6E6D6B] text-base max-w-2xl mx-auto leading-relaxed font-light">
            Reach out for private styling advice, bespoke inquiries, or assistance with an existing order.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FAF9F6]">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-12">

        @if(session('success'))
            <div class="mb-10 p-6 bg-white border border-[#B89B5E] flex items-center gap-4 scroll-reveal max-w-6xl mx-auto">
                <div class="w-9 h-9 border border-[#B89B5E] flex items-center justify-center flex-shrink-0 text-[#9A7B4F]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                </div>
                <p class="text-[#141414] text-sm font-normal">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white border border-neutral-200/80 overflow-hidden scroll-reveal grid grid-cols-1 lg:grid-cols-12 max-w-6xl mx-auto">

            {{-- Left Obsidian Concierge Column --}}
            <div class="lg:col-span-5 p-8 sm:p-12 lg:p-14 bg-[#111111] text-[#FAF9F6] flex flex-col justify-between">
                <div>
                    <span class="micro-label text-[#B89B5E] block mb-3">Direct Channels</span>
                    <h2 class="font-heading text-3xl sm:text-4xl font-normal text-[#FAF9F6] mb-4">Private Concierge</h2>
                    <p class="text-[#FAF9F6]/60 text-sm font-light leading-relaxed mb-12">
                        For immediate styling assistance or order updates, message our team directly on WhatsApp.
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <svg class="w-5 h-5 text-[#B89B5E] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.22em] text-white/45 mb-1">WhatsApp / Phone</p>
                                <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your store.') }}"
                                   class="text-base text-[#FAF9F6] hover:text-[#D4BE8D] transition-colors">
                                    {{ \App\Models\Setting::get('contact_phone', '+92 311 7263637') }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <svg class="w-5 h-5 text-[#B89B5E] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.22em] text-white/45 mb-1">Email</p>
                                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}"
                                   class="text-base text-[#FAF9F6] hover:text-[#D4BE8D] transition-colors break-all">
                                    {{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <svg class="w-5 h-5 text-[#B89B5E] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.22em] text-white/45 mb-1">Atelier Hours</p>
                                <p class="text-base text-[#FAF9F6]">Mon – Sat: 10:00 AM – 7:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-10 mt-10 border-t border-white/10">
                    <p class="text-[10px] uppercase tracking-[0.22em] text-[#B89B5E]">Average Reply Time · Under 15 Minutes</p>
                </div>
            </div>

            {{-- Right Form Column --}}
            <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14">
                <span class="micro-label text-[#9A7B4F] block mb-2">Correspondence</span>
                <h2 class="font-heading text-3xl sm:text-4xl font-normal text-[#141414] mb-8">Send a Message</h2>

                <form action="{{ route('store.contact.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-medium text-[#6E6D6B] mb-2 uppercase tracking-[0.18em]">Full Name</label>
                            <input type="text" name="name" required placeholder="Ayesha Malik" class="editorial-input">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-[#6E6D6B] mb-2 uppercase tracking-[0.18em]">Email Address</label>
                            <input type="email" name="email" required placeholder="you@email.com" class="editorial-input">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-[#6E6D6B] mb-2 uppercase tracking-[0.18em]">Order Reference (Optional)</label>
                        <input type="text" name="order_number" placeholder="#ORD-10234" class="editorial-input">
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-[#6E6D6B] mb-2 uppercase tracking-[0.18em]">Your Message</label>
                        <textarea name="message" rows="5" required placeholder="How may our atelier assist you?" class="editorial-input resize-none"></textarea>
                    </div>

                    <button type="submit" class="btn-obsidian w-full py-4 text-[11px]">
                        <span>Send Correspondence</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>
@endsection
