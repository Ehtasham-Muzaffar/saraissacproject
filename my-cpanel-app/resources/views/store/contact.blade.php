@extends('layouts.store')

@section('title', 'Contact Us — Sara & Issac')

@section('content')

{{-- PAGE HEADER --}}
<section class="bg-gray-50 border-b border-gray-100 py-16 sm:py-24 text-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-display tracking-[0.2em] uppercase font-semibold block mb-4" style="color: var(--c-gold-dk);">Get in Touch</span>
        <h1 class="font-heading text-4xl sm:text-5xl font-bold text-gray-900 mb-6">Contact Us</h1>
        <p class="text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Whether you have a question about our collections, need styling advice, or require assistance with an order, our dedicated team is here to help.
        </p>
    </div>
</section>

<section class="py-16 sm:py-24 bg-white relative overflow-hidden">
    
    {{-- Decorative Background Elements --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-50 rounded-full blur-3xl opacity-50 -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 xl:gap-24 items-start">
            
            {{-- LEFT: CONTACT INFO --}}
            <div class="scroll-reveal">
                <h2 class="font-heading text-3xl font-bold text-gray-900 mb-8">We're Here for You</h2>
                
                <div class="space-y-8">
                    {{-- WhatsApp / Phone --}}
                    <div class="flex items-start gap-5 group">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:-translate-y-1" style="background: var(--c-emerald-lt); color: var(--c-emerald);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">WhatsApp & Call</h3>
                            <p class="text-sm text-gray-500 mb-2">Our preferred method of contact for instant replies.</p>
                            <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I would like to inquire about your collections.') }}" target="_blank" class="text-emerald-700 font-semibold hover:underline">{{ \App\Models\Setting::get('contact_phone', '+92 311 7263637') }}</a>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-5 group">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:-translate-y-1" style="background: var(--c-emerald-lt); color: var(--c-emerald);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Email</h3>
                            <p class="text-sm text-gray-500 mb-2">For business inquiries or detailed support.</p>
                            <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}" class="text-emerald-700 font-semibold hover:underline">{{ \App\Models\Setting::get('contact_email', 'info@designbymeenu.com') }}</a>
                        </div>
                    </div>

                    {{-- Address --}}
                    <div class="flex items-start gap-5 group">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0 transition-transform group-hover:-translate-y-1" style="background: var(--c-emerald-lt); color: var(--c-emerald);">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Studio Address</h3>
                            <p class="text-sm text-gray-500 mb-2">Visit us by appointment only.</p>
                            <p class="text-gray-900 font-medium">{{ \App\Models\Setting::get('store_address', 'Lahore, Punjab, Pakistan') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Working Hours --}}
                <div class="mt-12 p-8 bg-gray-50 rounded-3xl border border-gray-100">
                    <h3 class="font-heading text-xl font-bold text-gray-900 mb-4">Hours of Operation</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-gray-500">Monday - Friday</span>
                            <span class="font-semibold text-gray-900">10:00 AM - 7:00 PM</span>
                        </li>
                        <li class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-gray-500">Saturday</span>
                            <span class="font-semibold text-gray-900">11:00 AM - 5:00 PM</span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-gray-500">Sunday</span>
                            <span class="font-semibold text-red-500">Closed</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            {{-- RIGHT: CONTACT FORM --}}
            <div class="scroll-reveal" style="animation-delay: 0.1s;">
                <div class="bg-white p-8 sm:p-10 rounded-[2rem] shadow-[0_8px_40px_rgba(0,0,0,0.08)] border border-gray-100">
                    <h2 class="font-heading text-2xl font-bold text-gray-900 mb-8">Send us a Message</h2>
                    
                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">First Name</label>
                                <input type="text" name="first_name" required class="w-full px-4 py-3.5 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Sara">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name</label>
                                <input type="text" name="last_name" required class="w-full px-4 py-3.5 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Khan">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" required class="w-full px-4 py-3.5 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="you@email.com">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                            <select name="subject" required class="w-full px-4 py-3.5 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white text-gray-600">
                                <option value="">Select a topic</option>
                                <option value="order">Order Inquiry</option>
                                <option value="product">Product Information</option>
                                <option value="styling">Styling Advice</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-3.5 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white resize-none" placeholder="How can we help you?"></textarea>
                        </div>

                        <button type="button" onclick="alert('Message sent successfully! We will get back to you soon.')" class="w-full flex justify-center items-center gap-3 py-4 sm:py-5 px-6 rounded-xl font-bold uppercase tracking-[0.1em] text-sm text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 active:scale-[0.98] mt-2" style="background-color: var(--c-emerald);">
                            <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- FAQ OR PROMISE SECTION --}}
<section class="py-16 bg-emerald-900 text-center" style="background-color: var(--c-emerald);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <svg class="w-12 h-12 text-gold-400 mx-auto mb-6 opacity-80" style="color: var(--c-gold);" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        <h2 class="font-heading text-3xl font-bold text-white mb-4">Our Promise</h2>
        <p class="text-emerald-100 text-lg leading-relaxed">
            We are committed to providing you with the highest quality of service. Every inquiry is treated with the utmost care, ensuring you receive a personalized response within 24 hours.
        </p>
    </div>
</section>

@endsection
