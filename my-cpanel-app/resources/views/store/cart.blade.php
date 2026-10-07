@extends('layouts.store')

@section('title', 'Your Cart — Sara & Issac')

@section('content')

{{-- PAGE HEADER --}}
<section class="bg-gray-50 border-b border-gray-100 py-10 sm:py-16 text-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-heading text-3xl sm:text-4xl font-bold text-gray-900 mb-3">Shopping Cart</h1>
        <p class="text-sm text-gray-500">Review your selections before checking out.</p>
    </div>
</section>

<section class="py-12 sm:py-20 bg-white min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(empty($cart))
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h2 class="font-heading text-2xl font-bold text-gray-900 mb-3">Your cart is empty</h2>
                <p class="text-gray-500 mb-8">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('store.shop') }}" class="inline-block px-8 py-3.5 bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-700/20 hover:bg-emerald-800 transition-all hover:-translate-y-1">
                    Continue Shopping
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-16 items-start">
                
                {{-- LEFT: CART ITEMS --}}
                <div class="w-full lg:flex-1 space-y-6">
                    @php $subtotal = 0; @endphp
                    
                    @foreach($cart as $id => $item)
                        @php $subtotal += $item['price'] * $item['quantity']; @endphp
                        
                        <div class="flex gap-4 sm:gap-6 p-4 sm:p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow group">
                            
                            {{-- Image --}}
                            <a href="#" class="w-24 sm:w-32 aspect-[3/4] bg-gray-50 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='/images/product-gold-necklace.png'">
                            </a>
                            
                            {{-- Details --}}
                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start gap-4">
                                        <h3 class="font-heading text-lg font-bold text-gray-900 group-hover:text-emerald-700 transition-colors line-clamp-2">
                                            {{ $item['name'] }}
                                        </h3>
                                        <form action="{{ route('store.cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors p-1" title="Remove Item">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="text-sm text-gray-500 mt-1 space-x-3">
                                        @if($item['size']) <span>Size: <strong class="text-gray-700">{{ $item['size'] }}</strong></span> @endif
                                        @if($item['color']) <span>Color: <strong class="text-gray-700">{{ $item['color'] }}</strong></span> @endif
                                    </div>
                                </div>
                                
                                <div class="flex items-end justify-between mt-4">
                                    {{-- Qty (using simple form for now) --}}
                                    <form action="{{ route('store.cart.update') }}" method="POST" class="flex items-center gap-2 border-2 border-gray-100 rounded-lg p-1 bg-gray-50">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit()" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-500 hover:bg-white hover:text-emerald-700 hover:shadow-sm transition-all">−</button>
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="10" onchange="this.form.submit()" class="w-8 text-center font-bold text-sm bg-transparent border-none p-0 focus:ring-0 text-gray-900 pointer-events-none appearance-none">
                                        <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit()" class="w-7 h-7 rounded-md flex items-center justify-center text-gray-500 hover:bg-white hover:text-emerald-700 hover:shadow-sm transition-all">+</button>
                                    </form>
                                    
                                    <div class="font-bold text-lg text-emerald-800">
                                        Rs. {{ number_format($item['price'] * $item['quantity']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- RIGHT: ORDER SUMMARY --}}
                <div class="w-full lg:w-96 flex-shrink-0 sticky top-24">
                    <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 border border-gray-100">
                        <h3 class="font-heading text-xl font-bold text-gray-900 mb-6">Order Summary</h3>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Subtotal</span>
                                <span class="font-semibold text-gray-900">Rs. {{ number_format($subtotal) }}</span>
                            </div>
                            @php
                                $isFreeShip = \App\Models\Setting::get('free_shipping_enabled', '1') == '1' && ($subtotal >= (float)\App\Models\Setting::get('free_shipping_threshold', 5000));
                                $shipCost = $isFreeShip ? 0 : (float)\App\Models\Setting::get('shipping_cost', 250);
                            @endphp
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Shipping</span>
                                @if($isFreeShip)
                                    <span class="font-bold text-emerald-600">Free</span>
                                @else
                                    <span class="font-semibold text-gray-900">Rs. {{ number_format($shipCost) }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-6 mb-8">
                            <div class="flex justify-between items-end mb-1">
                                <span class="font-bold text-gray-900 text-lg">Estimated Total</span>
                                <span class="font-heading font-bold text-3xl text-emerald-800">Rs. {{ number_format($subtotal + $shipCost) }}</span>
                            </div>
                            @if($isFreeShip)
                                <p class="text-xs text-emerald-600 text-right font-medium">Free Delivery Across Pakistan</p>
                            @elseif(\App\Models\Setting::get('free_shipping_enabled', '1') == '1')
                                <p class="text-xs text-gray-400 text-right">Add Rs. {{ number_format((float)\App\Models\Setting::get('free_shipping_threshold', 5000) - $subtotal) }} more for Free Shipping</p>
                            @endif
                        </div>
                        
                        <a href="{{ route('store.checkout') }}" class="btn-gold w-full block py-4 rounded-xl text-center text-sm font-bold uppercase tracking-wider shadow-lg transition-all hover:scale-[1.02] mb-4">
                            Proceed to Checkout
                        </a>
                        
                        <a href="{{ route('store.shop') }}" class="w-full block py-3.5 rounded-xl text-center text-sm font-bold uppercase tracking-wider text-emerald-800 border-2 transition-all hover:bg-emerald-50" style="border-color: var(--c-emerald-lt);">
                            Continue Shopping
                        </a>
                    </div>
                </div>

            </div>
        @endif
        
    </div>
</section>

@endsection
