@extends('layouts.store')

@section('title', 'Order Confirmed — Sara & Issac')

@section('content')

<section class="py-16 sm:py-24 bg-white min-h-[70vh] flex items-center justify-center">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        
        <div class="mb-8 flex justify-center">
            <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center border-4 border-emerald-100 shadow-sm">
                <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>
        
        <h1 class="font-heading text-4xl sm:text-5xl font-bold text-gray-900 mb-4 tracking-tight">Thank you!</h1>
        <p class="font-body text-gray-500 text-lg sm:text-xl mb-8">Your order has been placed successfully.</p>
        
        <div class="bg-gray-50 rounded-2xl border border-gray-100 p-8 sm:p-10 mb-10 text-left max-w-md mx-auto shadow-sm">
            <div class="mb-6 pb-6 border-b border-gray-200 text-center">
                <p class="text-sm font-semibold text-gray-400 uppercase tracking-widest mb-2">Order Number</p>
                <p class="font-display font-bold text-2xl text-[var(--c-emerald)]">{{ $order->order_number }}</p>
            </div>
            
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Date</span>
                    <span class="font-bold text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Payment Method</span>
                    <span class="font-bold text-gray-900">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Bank Transfer' }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Total Amount</span>
                    <span class="font-bold text-[var(--c-gold)] text-lg">Rs. {{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        @if($order->payment_method === 'bank_transfer')
            <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6 mb-10 text-left max-w-lg mx-auto text-emerald-800 text-sm leading-relaxed">
                <strong class="block mb-2 font-bold text-emerald-900">Bank Transfer Instructions:</strong>
                Please transfer the total amount to the following bank account. Include your Order Number (<strong>{{ $order->order_number }}</strong>) as the payment reference. Your order will be processed once the funds clear.
                <div class="mt-4 p-4 bg-white rounded-xl border border-emerald-100 space-y-2">
                    <p>Bank: <strong>Meezan Bank</strong></p>
                    <p>Account Title: <strong>Sara and Issac PVT LTD</strong></p>
                    <p>Account No: <strong>01234567891011</strong></p>
                </div>
            </div>
        @endif
        
        <a href="{{ route('store.shop') }}" class="inline-flex items-center justify-center px-8 py-4 bg-[var(--c-gold)] hover:bg-yellow-600 text-white font-bold rounded-full transition-all shadow-md hover:shadow-lg uppercase tracking-wider text-sm group">
            Continue Shopping
            <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
        
    </div>
</section>

@endsection
