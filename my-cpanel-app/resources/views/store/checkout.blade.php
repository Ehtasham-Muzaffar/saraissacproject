@extends('layouts.store')

@section('title', 'Checkout — Sara & Issac')

@section('content')

<section class="bg-gray-50 border-b border-gray-100 py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading text-2xl sm:text-3xl font-bold text-gray-900">Secure Checkout</h1>
    </div>
</section>

<section class="py-10 sm:py-16 bg-white min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <form action="{{ route('store.checkout.store') }}" method="POST" class="flex flex-col lg:flex-row gap-10 lg:gap-16 items-start" x-data="{ paymentMethod: 'cod' }">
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
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="sara@example.com">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="0300 1234567">
                        </div>
                    </div>
                </div>
                
                {{-- 2. Shipping Address --}}
                <div>
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">2</span>
                        Shipping Address
                    </h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Street Address <span class="text-red-500">*</span></label>
                            <input type="text" name="address" value="{{ old('address') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="House 123, Street 4, DHA Phase 5">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">City <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}" required class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Lahore">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Province/State</label>
                            <input type="text" name="province" value="{{ old('province') }}" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-colors bg-gray-50 focus:bg-white" placeholder="Punjab">
                        </div>
                    </div>
                </div>

                {{-- 3. Payment Method --}}
                <div>
                    <h2 class="font-heading text-xl font-bold text-gray-900 mb-5 pb-3 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm font-bold">3</span>
                        Payment Method
                    </h2>
                    
                    <div class="space-y-3">
                        {{-- COD --}}
                        <label class="flex items-start gap-4 p-4 border-2 rounded-xl cursor-pointer transition-colors" :class="paymentMethod === 'cod' ? 'border-emerald-600 bg-emerald-50/50' : 'border-gray-200 hover:border-gray-300'">
                            <div class="flex items-center h-6">
                                <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="w-5 h-5 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                            </div>
                            <div>
                                <span class="block font-bold text-gray-900 mb-0.5">Cash on Delivery (COD)</span>
                                <span class="block text-sm text-gray-500">Pay with cash when your order is delivered to your door.</span>
                            </div>
                        </label>

                        {{-- Bank Transfer --}}
                        <label class="flex items-start gap-4 p-4 border-2 rounded-xl cursor-pointer transition-colors" :class="paymentMethod === 'bank_transfer' ? 'border-emerald-600 bg-emerald-50/50' : 'border-gray-200 hover:border-gray-300'">
                            <div class="flex items-center h-6">
                                <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="w-5 h-5 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                            </div>
                            <div class="w-full">
                                <span class="block font-bold text-gray-900 mb-0.5">Direct Bank Transfer</span>
                                <span class="block text-sm text-gray-500">Transfer payment directly to our bank account.</span>
                                
                                <div x-show="paymentMethod === 'bank_transfer'" x-collapse class="mt-4 p-4 bg-white rounded-lg border border-gray-100 text-sm text-gray-600 space-y-2">
                                    <p class="font-semibold text-gray-900">Bank Details:</p>
                                    <p>Bank: <strong>Meezan Bank</strong></p>
                                    <p>Account Title: <strong>Sara and Issac PVT LTD</strong></p>
                                    <p>Account No: <strong>01234567891011</strong></p>
                                    <p class="mt-2 text-xs italic text-gray-400">Please use your Order ID as the payment reference. Your order won't be shipped until the funds have cleared.</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

            </div>
            
            {{-- RIGHT: ORDER SUMMARY (Sticky) --}}
            <div class="w-full lg:w-[420px] flex-shrink-0 sticky top-24">
                <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                    <h3 class="font-heading text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-200">Order Summary</h3>
                    
                    @php $subtotal = 0; @endphp
                    
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2">
                        @foreach($cart as $item)
                            @php $subtotal += $item['price'] * $item['quantity']; @endphp
                            <div class="flex gap-4">
                                <div class="w-16 h-20 bg-white rounded-lg border border-gray-100 flex-shrink-0 overflow-hidden relative">
                                    <img src="{{ $item['image'] }}" class="w-full h-full object-cover">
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
                    
                    <div class="space-y-4 mb-6 border-t border-gray-200 pt-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-semibold text-gray-900">Rs. {{ number_format($subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Shipping</span>
                            @if($subtotal > 5000)
                                <span class="font-bold text-emerald-600">Free</span>
                            @else
                                <span class="font-semibold text-gray-900">Rs. 250</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-6 mb-8">
                        <div class="flex justify-between items-end mb-1">
                            <span class="font-bold text-gray-900 text-lg">Total</span>
                            <span class="font-heading font-bold text-3xl text-emerald-800">Rs. {{ number_format($subtotal + ($subtotal > 5000 ? 0 : 250)) }}</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full flex justify-center items-center gap-3 py-4 sm:py-5 px-6 rounded-xl font-bold uppercase tracking-[0.1em] text-sm text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 active:scale-[0.98]" style="background-color: var(--c-emerald);">
                        <svg class="w-5 h-5 opacity-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Confirm Order</span>
                    </button>
                    
                    <div class="mt-6 flex items-center justify-center gap-2 text-xs text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        Secure 256-bit SSL Encrypted Checkout
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</section>

@endsection
