@extends('layouts.store')

@section('title', 'Order Confirmed #' . $order->order_number . ' — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))

@section('content')

<section class="py-16 sm:py-24 bg-white min-h-[75vh] flex items-center justify-center">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        
        <div class="mb-8 flex justify-center">
            <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center border-4 border-emerald-100 shadow-sm animate-bounce">
                <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>
        
        <h1 class="font-heading text-4xl sm:text-5xl font-bold text-gray-900 mb-4 tracking-tight">Thank You!</h1>
        <p class="font-body text-gray-600 text-lg sm:text-xl mb-8">Your order has been received and is being prepared.</p>
        
        <div class="bg-gray-50 rounded-2xl border border-gray-100 p-8 sm:p-10 mb-8 text-left max-w-md mx-auto shadow-sm">
            <div class="mb-6 pb-6 border-b border-gray-200 text-center">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1.5">Order Reference</p>
                <p class="font-display font-bold text-2xl text-[var(--c-emerald)]">#{{ $order->order_number }}</p>
            </div>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Date</span>
                    <span class="font-bold text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Payment Method</span>
                    <span class="font-bold text-gray-900">
                        @if($order->payment_method === 'cod')
                            Cash on Delivery (COD)
                        @elseif($order->payment_method === 'jazzcash')
                            JazzCash Mobile Account
                        @elseif($order->payment_method === 'bank_transfer')
                            Direct Bank Transfer
                        @elseif($order->payment_method === 'easypaisa')
                            EasyPaisa
                        @else
                            {{ strtoupper($order->payment_method) }}
                        @endif
                    </span>
                </div>
                @if($order->transaction_id)
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Transaction ID</span>
                        <span class="font-bold text-gray-900">{{ $order->transaction_id }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-center text-sm pt-2 border-t border-gray-200">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-gray-900">Rs. {{ number_format($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Shipping</span>
                    <span class="font-medium {{ $order->shipping_cost == 0 ? 'text-emerald-700 font-semibold' : 'text-gray-900' }}">{{ $order->shipping_cost > 0 ? 'Rs. ' . number_format($order->shipping_cost) : 'Free' }}</span>
                </div>
                @if($order->tax_amount > 0)
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">GST / Tax</span>
                        <span class="font-medium text-gray-900">Rs. {{ number_format($order->tax_amount) }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-center text-sm pt-2 border-t border-gray-200">
                    <span class="text-gray-500 font-semibold">Total Payable</span>
                    <span class="font-bold text-emerald-800 text-xl">Rs. {{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Instructions Specific to Method --}}
        @if($order->payment_method === 'jazzcash')
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-8 text-left max-w-lg mx-auto text-amber-900 text-sm leading-relaxed">
                <strong class="block mb-2 font-bold text-amber-950 text-base">JazzCash Payment Details:</strong>
                <p class="mb-3">Please transfer <strong>Rs. {{ number_format($order->total) }}</strong> to our JazzCash account:</p>
                <div class="p-4 bg-white rounded-xl border border-amber-200 space-y-1.5 mb-3">
                    <p>Account Title: <strong>{{ \App\Models\Setting::get('jazzcash_title', 'Sara & Issac') }}</strong></p>
                    <p>JazzCash Number: <strong class="text-emerald-700 text-base">{{ \App\Models\Setting::get('jazzcash_number', '03117263637') }}</strong></p>
                </div>
                <p class="text-xs text-amber-800">
                    Once paid, please share your receipt on WhatsApp with your Order ID (#{{ $order->order_number }}) for instant confirmation and speedy courier booking.
                </p>
            </div>
        @elseif($order->payment_method === 'bank_transfer')
            <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6 mb-8 text-left max-w-lg mx-auto text-emerald-800 text-sm leading-relaxed">
                <strong class="block mb-2 font-bold text-emerald-900 text-base">Bank Transfer Instructions:</strong>
                <p class="mb-3">Please transfer <strong>Rs. {{ number_format($order->total) }}</strong> to our bank account:</p>
                <div class="p-4 bg-white rounded-xl border border-emerald-100 space-y-1.5 mb-3">
                    <p>Bank: <strong>{{ \App\Models\Setting::get('bank_name', 'Meezan Bank') }}</strong></p>
                    <p>Account Title: <strong>{{ \App\Models\Setting::get('bank_account_title', 'Sara & Issac') }}</strong></p>
                    <p>Account No: <strong>{{ \App\Models\Setting::get('bank_account_number') }}</strong></p>
                    @if(\App\Models\Setting::get('bank_iban'))
                        <p>IBAN: <strong>{{ \App\Models\Setting::get('bank_iban') }}</strong></p>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 mb-8 text-left max-w-lg mx-auto text-blue-900 text-sm">
                <p class="font-semibold mb-1">Cash on Delivery Confirmation:</p>
                <p class="text-xs text-blue-800">
                    Your package will be delivered via courier within {{ \App\Models\Setting::get('delivery_timeframe', '3-5 business days') }}. Please keep exact cash of <strong>Rs. {{ number_format($order->total) }}</strong> ready upon delivery.
                </p>
            </div>
        @endif

        {{-- WhatsApp Quick Confirmation Button --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp', '923117263637') }}?text=Hello!%20I%20have%20placed%20Order%20%23{{ $order->order_number }}%20(Rs.%20{{ number_format($order->total) }}).%20Please%20confirm%20my%20order." 
               target="_blank"
               class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-[#25D366] hover:bg-green-600 text-white font-bold rounded-full transition-all shadow-md hover:shadow-lg text-sm">
                <svg class="w-5 h-5 mr-2 fill-white" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Track on WhatsApp
            </a>
            
            <a href="{{ route('store.shop') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-gray-900 hover:bg-black text-white font-bold rounded-full transition-all shadow-md hover:shadow-lg uppercase tracking-wider text-sm group">
                Continue Shopping
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        
    </div>
</section>

@endsection
