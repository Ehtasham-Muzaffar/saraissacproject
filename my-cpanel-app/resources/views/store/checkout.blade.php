@extends('layouts.store')

@section('title', 'Checkout — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))

@section('content')

{{-- EDITORIAL CHECKOUT HEADER --}}
<section class="bg-[#F3F1ED] border-b border-neutral-200/80 py-12 lg:py-16">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-[10px] uppercase tracking-[0.22em] text-[#6E6D6B] mb-3" aria-label="Breadcrumb">
                <a href="{{ route('store.cart') }}" class="hover:text-[#141414] transition-colors">Shopping Bag</a>
                <span>/</span>
                <span class="text-[#141414]">Checkout</span>
            </nav>
            <h1 class="font-heading text-4xl sm:text-5xl font-normal tracking-tight text-[#141414]">
                Secure Checkout
            </h1>
        </div>
        <div class="flex items-center gap-2 text-[11px] uppercase tracking-[0.18em] text-[#6E6D6B]">
            <svg class="w-4 h-4 text-[#9A7B4F]" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
            </svg>
            <span>Encrypted Atelier Checkout</span>
        </div>
    </div>
</section>

<section class="py-12 lg:py-20 bg-[#FAF9F6] min-h-[60vh]">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-12">

        @php
            $defaultMethod = $settings['cod_enabled'] ? 'cod' : ($settings['jazzcash_enabled'] ? 'jazzcash' : ($settings['bank_enabled'] ? 'bank_transfer' : ($settings['easypaisa_enabled'] ? 'easypaisa' : 'cod')));
        @endphp

        <form action="{{ route('store.checkout.store') }}"
              method="POST"
              class="flex flex-col lg:flex-row gap-10 lg:gap-16 items-start"
              x-data="{ paymentMethod: '{{ $defaultMethod }}' }">
            @csrf

            {{-- LEFT: CHECKOUT FORM SECTIONS --}}
            <div class="w-full lg:flex-1 space-y-8">

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="p-5 bg-white border border-red-300 text-red-700 text-sm">
                        <p class="text-[11px] uppercase tracking-[0.2em] font-medium mb-2">Please review the highlighted details</p>
                        <ul class="list-disc pl-5 space-y-1 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-5 bg-white border border-red-300 text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- 01. CONTACT INFORMATION --}}
                <div class="bg-white border border-neutral-200/80 p-7 sm:p-10">
                    <div class="flex items-baseline gap-4 pb-5 mb-7 border-b border-neutral-200/70">
                        <span class="font-heading text-2xl italic text-[#B89B5E]">01</span>
                        <h2 class="font-heading text-2xl sm:text-3xl font-normal text-[#141414]">Contact Information</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                Full Name <span class="text-[#9A7B4F]">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="editorial-input" placeholder="Sara Khan">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                Email Address <span class="text-[#9A7B4F]">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="editorial-input" placeholder="you@email.com">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                Phone Number <span class="text-[#9A7B4F]">*</span>
                            </label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required
                                   class="editorial-input" placeholder="0311 1234567">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                WhatsApp Number <span class="normal-case tracking-normal text-[#6E6D6B]/70">(For dispatch &amp; concierge updates)</span>
                            </label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}"
                                   class="editorial-input" placeholder="0311 1234567">
                        </div>
                    </div>
                </div>

                {{-- 02. SHIPPING ADDRESS --}}
                <div class="bg-white border border-neutral-200/80 p-7 sm:p-10">
                    <div class="flex items-baseline gap-4 pb-5 mb-7 border-b border-neutral-200/70">
                        <span class="font-heading text-2xl italic text-[#B89B5E]">02</span>
                        <h2 class="font-heading text-2xl sm:text-3xl font-normal text-[#141414]">Delivery Address</h2>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                Delivery Street Address <span class="text-[#9A7B4F]">*</span>
                            </label>
                            <textarea name="address" required rows="2"
                                      class="editorial-input resize-none"
                                      placeholder="House #, Street name, Sector / Area">{{ old('address') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                    City <span class="text-[#9A7B4F]">*</span>
                                </label>
                                <input type="text" name="city" value="{{ old('city') }}" required
                                       class="editorial-input" placeholder="Lahore, Karachi, Islamabad...">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                    Province
                                </label>
                                <select name="province" class="editorial-input">
                                    <option value="Punjab" {{ old('province') === 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                    <option value="Sindh" {{ old('province') === 'Sindh' ? 'selected' : '' }}>Sindh</option>
                                    <option value="Khyber Pakhtunkhwa" {{ old('province') === 'Khyber Pakhtunkhwa' ? 'selected' : '' }}>Khyber Pakhtunkhwa</option>
                                    <option value="Balochistan" {{ old('province') === 'Balochistan' ? 'selected' : '' }}>Balochistan</option>
                                    <option value="Islamabad Capital" {{ old('province') === 'Islamabad Capital' ? 'selected' : '' }}>Islamabad Capital Territory</option>
                                    <option value="Azad Kashmir" {{ old('province') === 'Azad Kashmir' ? 'selected' : '' }}>Azad Kashmir</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium uppercase tracking-[0.18em] text-[#6E6D6B] mb-2">
                                Order Notes <span class="normal-case tracking-normal text-[#6E6D6B]/70">(Optional delivery instructions)</span>
                            </label>
                            <input type="text" name="notes" value="{{ old('notes') }}"
                                   class="editorial-input" placeholder="Nearest landmark, preferred delivery window, gift note...">
                        </div>
                    </div>
                </div>

                {{-- 03. PAYMENT METHOD --}}
                <div class="bg-white border border-neutral-200/80 p-7 sm:p-10">
                    <div class="flex items-baseline gap-4 pb-5 mb-7 border-b border-neutral-200/70">
                        <span class="font-heading text-2xl italic text-[#B89B5E]">03</span>
                        <h2 class="font-heading text-2xl sm:text-3xl font-normal text-[#141414]">Payment Method</h2>
                    </div>

                    <div class="space-y-4">
                        {{-- COD --}}
                        @if($settings['cod_enabled'])
                            <label class="flex items-start gap-4 p-5 border cursor-pointer transition-colors"
                                   :class="paymentMethod === 'cod' ? 'border-[#141414] bg-[#FAF9F6]' : 'border-neutral-200/80 hover:border-neutral-400'">
                                <div class="flex items-center h-5 mt-0.5">
                                    <input type="radio" name="payment_method" value="cod" x-model="paymentMethod"
                                           class="w-4 h-4 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0">
                                </div>
                                <div class="w-full">
                                    <span class="block text-sm font-medium text-[#141414] mb-1">Cash on Delivery (COD)</span>
                                    <span class="block text-xs text-[#6E6D6B] font-light">{{ $settings['cod_instructions'] }}</span>
                                </div>
                            </label>
                        @endif

                        {{-- JazzCash --}}
                        @if($settings['jazzcash_enabled'])
                            <label class="flex items-start gap-4 p-5 border cursor-pointer transition-colors"
                                   :class="paymentMethod === 'jazzcash' ? 'border-[#141414] bg-[#FAF9F6]' : 'border-neutral-200/80 hover:border-neutral-400'">
                                <div class="flex items-center h-5 mt-0.5">
                                    <input type="radio" name="payment_method" value="jazzcash" x-model="paymentMethod"
                                           class="w-4 h-4 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0">
                                </div>
                                <div class="w-full">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="block text-sm font-medium text-[#141414] mb-1">JazzCash Mobile Account</span>
                                        <span class="text-[10px] uppercase tracking-[0.18em] text-[#9A7B4F] border border-[#B89B5E]/40 px-2 py-0.5">Instant</span>
                                    </div>
                                    <span class="block text-xs text-[#6E6D6B] font-light">Transfer payment securely to our verified JazzCash account.</span>

                                    <div x-show="paymentMethod === 'jazzcash'" x-collapse x-cloak class="mt-5 p-5 bg-white border border-neutral-200/80 text-xs text-[#6E6D6B] space-y-2">
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-[#9A7B4F] font-medium">JazzCash Account Details</p>
                                        <p>Account Title: <strong class="text-[#141414] font-medium">{{ $settings['jazzcash_title'] }}</strong></p>
                                        <p>JazzCash Number: <strong class="text-[#141414] text-sm font-medium">{{ $settings['jazzcash_number'] }}</strong></p>
                                        <p class="leading-relaxed">{{ $settings['jazzcash_instructions'] }}</p>

                                        <div class="pt-3">
                                            <label class="block text-[10px] uppercase tracking-[0.18em] text-[#141414] font-medium mb-1.5">Transaction ID / TID (Optional)</label>
                                            <input type="text" name="transaction_id" :disabled="paymentMethod !== 'jazzcash'"
                                                   placeholder="e.g. 12345678901"
                                                   class="editorial-input py-2.5 text-xs">
                                            <p class="mt-1.5 text-[11px] text-[#6E6D6B]/80">You may also share your transfer receipt on WhatsApp after confirming.</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endif

                        {{-- Direct Bank Transfer --}}
                        @if($settings['bank_enabled'])
                            <label class="flex items-start gap-4 p-5 border cursor-pointer transition-colors"
                                   :class="paymentMethod === 'bank_transfer' ? 'border-[#141414] bg-[#FAF9F6]' : 'border-neutral-200/80 hover:border-neutral-400'">
                                <div class="flex items-center h-5 mt-0.5">
                                    <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod"
                                           class="w-4 h-4 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0">
                                </div>
                                <div class="w-full">
                                    <span class="block text-sm font-medium text-[#141414] mb-1">Direct Bank Transfer</span>
                                    <span class="block text-xs text-[#6E6D6B] font-light">Transfer payment directly to our official company bank account.</span>

                                    <div x-show="paymentMethod === 'bank_transfer'" x-collapse x-cloak class="mt-5 p-5 bg-white border border-neutral-200/80 text-xs text-[#6E6D6B] space-y-2">
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-[#9A7B4F] font-medium">Bank Account Details</p>
                                        <p>Bank: <strong class="text-[#141414] font-medium">{{ $settings['bank_name'] }}</strong></p>
                                        <p>Account Title: <strong class="text-[#141414] font-medium">{{ $settings['bank_account_title'] }}</strong></p>
                                        <p>Account No: <strong class="text-[#141414] font-medium">{{ $settings['bank_account_number'] }}</strong></p>
                                        @if($settings['bank_iban'])
                                            <p>IBAN: <strong class="text-[#141414] font-medium">{{ $settings['bank_iban'] }}</strong></p>
                                        @endif
                                        <p class="italic pt-1">{{ $settings['bank_instructions'] }}</p>

                                        <div class="pt-3">
                                            <label class="block text-[10px] uppercase tracking-[0.18em] text-[#141414] font-medium mb-1.5">Bank Reference / TID (Optional)</label>
                                            <input type="text" name="transaction_id" :disabled="paymentMethod !== 'bank_transfer'"
                                                   placeholder="e.g. FT12345678 or online transfer ref"
                                                   class="editorial-input py-2.5 text-xs">
                                            <p class="mt-1.5 text-[11px] text-[#6E6D6B]/80">You may also send your transfer receipt on WhatsApp with your Order ID.</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endif

                        {{-- EasyPaisa --}}
                        @if($settings['easypaisa_enabled'])
                            <label class="flex items-start gap-4 p-5 border cursor-pointer transition-colors"
                                   :class="paymentMethod === 'easypaisa' ? 'border-[#141414] bg-[#FAF9F6]' : 'border-neutral-200/80 hover:border-neutral-400'">
                                <div class="flex items-center h-5 mt-0.5">
                                    <input type="radio" name="payment_method" value="easypaisa" x-model="paymentMethod"
                                           class="w-4 h-4 text-[#141414] border-neutral-300 focus:ring-0 focus:ring-offset-0">
                                </div>
                                <div class="w-full">
                                    <span class="block text-sm font-medium text-[#141414] mb-1">EasyPaisa</span>
                                    <span class="block text-xs text-[#6E6D6B] font-light">Send money via EasyPaisa mobile account.</span>
                                    <div x-show="paymentMethod === 'easypaisa'" x-collapse x-cloak class="mt-5 p-5 bg-white border border-neutral-200/80 text-xs text-[#6E6D6B] space-y-1.5">
                                        <p>Account Title: <strong class="text-[#141414] font-medium">{{ $settings['easypaisa_title'] }}</strong></p>
                                        <p>Account Number: <strong class="text-[#141414] font-medium">{{ $settings['easypaisa_number'] }}</strong></p>
                                    </div>
                                </div>
                            </label>
                        @endif
                    </div>
                </div>

            </div>

            {{-- RIGHT: STICKY ORDER SUMMARY --}}
            <div class="w-full lg:w-[420px] flex-shrink-0 lg:sticky lg:top-28">
                <div class="bg-white border border-neutral-200/80 p-7 sm:p-9">
                    <span class="micro-label text-[#9A7B4F] block mb-2">Your Selection</span>
                    <h3 class="font-heading text-3xl font-normal text-[#141414] pb-5 mb-6 border-b border-neutral-200/80">
                        Order Summary
                    </h3>

                    @php $subtotal = 0; @endphp

                    <div class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-1 divide-y divide-neutral-100">
                        @foreach($cart as $item)
                            @php $subtotal += $item['price'] * $item['quantity']; @endphp
                            <div class="flex gap-4 pt-4 first:pt-0">
                                <div class="w-16 aspect-[3/4] bg-[#F3F1ED] border border-neutral-200/60 flex-shrink-0 overflow-hidden relative">
                                    <img src="{{ $item['image'] }}"
                                         alt="{{ $item['name'] }}"
                                         class="w-full h-full object-cover object-top"
                                         onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                    <span class="absolute top-1 right-1 min-w-[18px] h-[18px] px-1 bg-[#141414] text-[#FAF9F6] text-[10px] flex items-center justify-center">
                                        {{ $item['quantity'] }}
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0 pt-0.5">
                                    <p class="text-sm font-medium text-[#141414] line-clamp-2">{{ $item['name'] }}</p>
                                    <p class="text-xs text-[#6E6D6B] mt-1">Rs. {{ number_format($item['price']) }}</p>
                                </div>
                                <div class="pt-0.5 text-sm font-medium text-[#141414] flex-shrink-0">
                                    Rs. {{ number_format($item['price'] * $item['quantity']) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $isFreeShipping = $settings['free_shipping_enabled'] && ($subtotal >= $settings['free_shipping_threshold']);
                        $shippingFee = $isFreeShipping ? 0 : $settings['shipping_cost'];
                        $taxFee = $settings['tax_enabled'] ? round(($subtotal * $settings['tax_percentage']) / 100) : 0;
                        $finalTotal = $subtotal + $shippingFee + $taxFee;
                    @endphp

                    <div class="space-y-3 mb-6 border-t border-neutral-200/80 pt-5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-[#6E6D6B]">Subtotal</span>
                            <span class="font-medium text-[#141414]">Rs. {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#6E6D6B]">Shipping ({{ $settings['delivery_timeframe'] }})</span>
                            @if($isFreeShipping)
                                <span class="text-xs uppercase tracking-[0.16em] font-medium text-[#9A7B4F]">Complimentary</span>
                            @else
                                <span class="font-medium text-[#141414]">Rs. {{ number_format($shippingFee) }}</span>
                            @endif
                        </div>
                        @if($settings['tax_enabled'] && $taxFee > 0)
                            <div class="flex justify-between">
                                <span class="text-[#6E6D6B]">GST / Tax ({{ $settings['tax_percentage'] }}%)</span>
                                <span class="font-medium text-[#141414]">Rs. {{ number_format($taxFee) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-neutral-200/80 pt-5 mb-8">
                        <div class="flex justify-between items-baseline mb-1.5">
                            <span class="text-xs uppercase tracking-[0.2em] text-[#6E6D6B]">Total Payable</span>
                            <span class="font-heading text-3xl font-medium text-[#141414]">Rs. {{ number_format($finalTotal) }}</span>
                        </div>
                        @if($isFreeShipping)
                            <p class="text-[11px] text-[#9A7B4F] text-right">Complimentary Delivery Qualified</p>
                        @elseif($settings['free_shipping_enabled'])
                            <p class="text-[11px] text-[#6E6D6B] text-right">Add Rs. {{ number_format($settings['free_shipping_threshold'] - $subtotal) }} more for complimentary shipping.</p>
                        @endif
                    </div>

                    <button type="submit" class="btn-obsidian w-full py-4 text-[11px]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <span>Confirm Order</span>
                    </button>

                    <p class="mt-5 text-center text-[10px] uppercase tracking-[0.2em] text-[#6E6D6B]">
                        Secure Encrypted Checkout
                    </p>
                </div>
            </div>

        </form>
    </div>
</section>

@endsection
