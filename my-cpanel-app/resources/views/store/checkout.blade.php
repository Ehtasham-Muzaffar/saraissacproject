@extends('layouts.store')

@section('title', 'Checkout — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))

@section('content')

<section class="bg-gray-50 border-b border-gray-100 py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-gray-900">Secure Checkout</h1>
    </div>
</section>

<section class="py-10 sm:py-16 bg-white min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @php
            $defaultMethod = $settings['cod_enabled'] ? 'cod' : ($settings['jazzcash_enabled'] ? 'jazzcash' : ($settings['bank_enabled'] ? 'bank_transfer' : ($settings['easypaisa_enabled'] ? 'easypaisa' : 'cod')));
        @endphp
        <form action="{{ route('store.checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-10 lg:gap-16 items-start" x-data="{ paymentMethod: '{{ $defaultMethod }}' }">
            @csrf
            
            {{-- LEFT: CHECKOUT FORM --}}
            <div class="w-full lg:flex-1 space-y-10">
                
                {{-- Errors Alert --}}
                @if ($errors->any())
                    <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                {{-- 1. Contact Info --}}
                <div>
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">1</span>
                        Contact Information
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Sara Khan">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="you@email.com">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="0311 1234567">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">WhatsApp Number <span class="text-gray-400 font-normal">(For Order & Dispatch Updates)</span></label>
                            <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="0311 1234567">
                        </div>
                    </div>
                </div>

                {{-- 2. Shipping Address --}}
                <div>
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">2</span>
                        Shipping Address
                    </h2>
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Delivery Street Address <span class="text-red-500">*</span></label>
                            <textarea name="address" required rows="2" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="House #, Street name, Sector / Area">{{ old('address') }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">City <span class="text-red-500">*</span></label>
                                <input type="text" name="city" value="{{ old('city') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Lahore, Karachi, Islamabad...">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Province</label>
                                <select name="province" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white">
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
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Order Notes <span class="text-gray-400 font-normal">(Optional delivery instructions)</span></label>
                            <input type="text" name="notes" value="{{ old('notes') }}" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Nearest landmark, specific delivery time, etc.">
                        </div>
                    </div>
                </div>

                {{-- 3. Payment Method --}}
                <div>
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">3</span>
                        Payment Method
                    </h2>
                    
                    <div class="space-y-4">
                        {{-- COD --}}
                        @if($settings['cod_enabled'])
                            <label class="flex items-start gap-4 p-4 border-2 rounded-xl cursor-pointer transition-colors" :class="paymentMethod === 'cod' ? 'border-emerald-600 bg-emerald-50/50' : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center h-6">
                                    <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="w-5 h-5 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                                </div>
                                <div class="w-full">
                                    <span class="block font-bold text-gray-900 mb-0.5">Cash on Delivery (COD)</span>
                                    <span class="block text-sm text-gray-500">{{ $settings['cod_instructions'] }}</span>
                                </div>
                            </label>
                        @endif

                        {{-- JazzCash --}}
                        @if($settings['jazzcash_enabled'])
                            <label class="flex items-start gap-4 p-4 border-2 rounded-xl cursor-pointer transition-colors" :class="paymentMethod === 'jazzcash' ? 'border-emerald-600 bg-emerald-50/50' : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center h-6">
                                    <input type="radio" name="payment_method" value="jazzcash" x-model="paymentMethod" class="w-5 h-5 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                                </div>
                                <div class="w-full">
                                    <div class="flex items-center justify-between">
                                        <span class="block font-bold text-gray-900 mb-0.5">JazzCash Mobile Account</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Instant</span>
                                    </div>
                                    <span class="block text-sm text-gray-500">Transfer payment securely to our verified JazzCash account.</span>
                                    
                                    <div x-show="paymentMethod === 'jazzcash'" x-collapse class="mt-4 p-4 bg-white rounded-lg border border-gray-200 text-sm text-gray-700 space-y-2">
                                        <p class="font-semibold text-gray-900">JazzCash Account Details:</p>
                                        <p>Account Title: <strong>{{ $settings['jazzcash_title'] }}</strong></p>
                                        <p>JazzCash Number: <strong class="text-emerald-700 text-base">{{ $settings['jazzcash_number'] }}</strong></p>
                                        <p class="text-xs text-gray-500">{{ $settings['jazzcash_instructions'] }}</p>
                                        
                                        <div class="pt-2">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Transaction ID / TID (Optional):</label>
                                            <input type="text" name="transaction_id" placeholder="e.g. 12345678901" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-emerald-500 focus:border-emerald-500">
                                            <p class="mt-1 text-[11px] text-gray-400">You can also send payment proof on WhatsApp after placing order.</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endif

                        {{-- Direct Bank Transfer (Disabled by default, shown if enabled from backend) --}}
                        @if($settings['bank_enabled'])
                            <label class="flex items-start gap-4 p-4 border-2 rounded-xl cursor-pointer transition-colors" :class="paymentMethod === 'bank_transfer' ? 'border-emerald-600 bg-emerald-50/50' : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center h-6">
                                    <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="w-5 h-5 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                                </div>
                                <div class="w-full">
                                    <span class="block font-bold text-gray-900 mb-0.5">Direct Bank Transfer</span>
                                    <span class="block text-sm text-gray-500">Transfer payment directly to our official company bank account.</span>
                                    
                                    <div x-show="paymentMethod === 'bank_transfer'" x-collapse class="mt-4 p-4 bg-white rounded-lg border border-gray-200 text-sm text-gray-700 space-y-2">
                                        <p class="font-semibold text-gray-900">Bank Details:</p>
                                        <p>Bank: <strong>{{ $settings['bank_name'] }}</strong></p>
                                        <p>Account Title: <strong>{{ $settings['bank_account_title'] }}</strong></p>
                                        <p>Account No: <strong>{{ $settings['bank_account_number'] }}</strong></p>
                                        @if($settings['bank_iban'])
                                            <p>IBAN: <strong>{{ $settings['bank_iban'] }}</strong></p>
                                        @endif
                                        <p class="mt-2 text-xs italic text-gray-500">{{ $settings['bank_instructions'] }}</p>
                                        
                                        <div class="pt-2">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Bank Reference / TID (Optional):</label>
                                            <input type="text" name="transaction_id" placeholder="e.g. FT12345678 or online transfer ref" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-xs focus:ring-emerald-500 focus:border-emerald-500">
                                            <p class="mt-1 text-[11px] text-gray-400">You can also send transfer receipt on WhatsApp with your Order ID.</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @endif

                        {{-- EasyPaisa (Disabled by default, shown if enabled from backend) --}}
                        @if($settings['easypaisa_enabled'])
                            <label class="flex items-start gap-4 p-4 border-2 rounded-xl cursor-pointer transition-colors" :class="paymentMethod === 'easypaisa' ? 'border-emerald-600 bg-emerald-50/50' : 'border-gray-200 hover:border-gray-300'">
                                <div class="flex items-center h-6">
                                    <input type="radio" name="payment_method" value="easypaisa" x-model="paymentMethod" class="w-5 h-5 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                                </div>
                                <div class="w-full">
                                    <span class="block font-bold text-gray-900 mb-0.5">EasyPaisa</span>
                                    <span class="block text-sm text-gray-500">Send money via EasyPaisa mobile account.</span>
                                    <div x-show="paymentMethod === 'easypaisa'" x-collapse class="mt-4 p-4 bg-white rounded-lg border border-gray-200 text-sm text-gray-700 space-y-1">
                                        <p>Account Title: <strong>{{ $settings['easypaisa_title'] }}</strong></p>
                                        <p>Account Number: <strong class="text-emerald-700">{{ $settings['easypaisa_number'] }}</strong></p>
                                    </div>
                                </div>
                            </label>
                        @endif
                    </div>
                </div>

            </div>
            
            {{-- RIGHT: ORDER SUMMARY (Sticky) --}}
            <div class="w-full lg:w-[420px] flex-shrink-0 sticky top-24">
                <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                    <h3 class="font-heading text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-200">Order Summary</h3>
                    
                    @php 
                        $subtotal = 0; 
                    @endphp
                    
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2">
                        @foreach($cart as $item)
                            @php $subtotal += $item['price'] * $item['quantity']; @endphp
                            <div class="flex gap-4">
                                <div class="w-16 h-20 bg-white rounded-lg border border-gray-100 flex-shrink-0 overflow-hidden relative">
                                    <img src="{{ $item['image'] }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                                    <span class="absolute -top-2 -right-2 w-5 h-5 bg-gray-900 text-white text-[10px] font-bold flex items-center justify-center rounded-full">{{ $item['quantity'] }}</span>
                                </div>
                                <div class="flex-1 pt-1">
                                    <p class="text-sm font-semibold text-gray-900 line-clamp-2">{{ $item['name'] }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Rs. {{ number_format($item['price']) }}</p>
                                </div>
                                <div class="pt-1 font-bold text-sm text-gray-900">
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

                    <div class="space-y-3 mb-6 border-t border-gray-200 pt-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-semibold text-gray-900">Rs. {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Shipping ({{ $settings['delivery_timeframe'] }})</span>
                            @if($isFreeShipping)
                                <span class="font-bold text-emerald-600">Free</span>
                            @else
                                <span class="font-semibold text-gray-900">Rs. {{ number_format($shippingFee) }}</span>
                            @endif
                        </div>
                        @if($settings['tax_enabled'] && $taxFee > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">GST / Tax ({{ $settings['tax_percentage'] }}%)</span>
                                <span class="font-semibold text-gray-900">Rs. {{ number_format($taxFee) }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="border-t border-gray-200 pt-6 mb-8">
                        <div class="flex justify-between items-end mb-1">
                            <span class="font-bold text-gray-900 text-lg">Total</span>
                            <span class="font-heading font-bold text-3xl text-emerald-800">Rs. {{ number_format($finalTotal) }}</span>
                        </div>
                        @if($isFreeShipping)
                            <p class="text-xs text-emerald-600 font-medium">✓ You qualify for Free Delivery across Pakistan!</p>
                        @elseif($settings['free_shipping_enabled'])
                            <p class="text-xs text-gray-400">Add Rs. {{ number_format($settings['free_shipping_threshold'] - $subtotal) }} more for Free Shipping.</p>
                        @endif
                    </div>
                    
                    <button type="submit" class="w-full flex justify-center items-center gap-3 py-4 sm:py-5 px-6 rounded-xl font-bold uppercase tracking-[0.1em] text-sm text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 active:scale-[0.98]" style="background-color: var(--c-emerald);">
                        <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Confirm Order</span>
                    </button>
                    
                    <div class="mt-6 flex items-center justify-center gap-2 text-xs text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        Secure Encrypted Checkout
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</section>

@endsection
