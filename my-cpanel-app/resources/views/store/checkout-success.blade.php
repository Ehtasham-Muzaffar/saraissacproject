@extends('layouts.store')

@section('title', 'Order Confirmed #' . $order->order_number . ' — ' . \App\Models\Setting::get('site_title', 'Sara & Issac'))

@section('content')

<section class="py-16 lg:py-24 bg-[#FAF9F6] min-h-[75vh] flex items-center justify-center">
    <div class="max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 text-center">

        {{-- Minimalist Confirmation Seal --}}
        <div class="w-16 h-16 mx-auto mb-7 border border-[#B89B5E] bg-white flex items-center justify-center">
            <svg class="w-7 h-7 text-[#9A7B4F]" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
            </svg>
        </div>

        <span class="micro-label text-[#9A7B4F] block mb-3">Order Received</span>
        <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-normal tracking-tight text-[#141414] mb-4">
            Thank You for Your Order
        </h1>
        <p class="text-[#6E6D6B] text-base font-light mb-10 max-w-md mx-auto leading-relaxed">
            Your selection has been received and is now being carefully prepared at our atelier.
        </p>

        {{-- Editorial Receipt Card --}}
        <div class="bg-white border border-neutral-200/80 p-8 sm:p-10 mb-8 text-left max-w-lg mx-auto">
            <div class="mb-6 pb-6 border-b border-neutral-200/80 text-center">
                <p class="text-[10px] uppercase tracking-[0.24em] text-[#6E6D6B] mb-2">Atelier Reference</p>
                <p class="font-heading text-3xl font-medium tracking-wide text-[#141414]">#{{ $order->order_number }}</p>
            </div>

            <div class="space-y-3.5 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-[#6E6D6B]">Date</span>
                    <span class="font-medium text-[#141414]">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[#6E6D6B]">Payment Method</span>
                    <span class="font-medium text-[#141414]">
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
                    <div class="flex justify-between items-center">
                        <span class="text-[#6E6D6B]">Transaction ID</span>
                        <span class="font-medium text-[#141414]">{{ $order->transaction_id }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-center pt-3.5 border-t border-neutral-200/70">
                    <span class="text-[#6E6D6B]">Subtotal</span>
                    <span class="text-[#141414]">Rs. {{ number_format($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[#6E6D6B]">Shipping</span>
                    <span class="{{ $order->shipping_cost == 0 ? 'text-xs uppercase tracking-[0.16em] text-[#9A7B4F] font-medium' : 'text-[#141414]' }}">
                        {{ $order->shipping_cost > 0 ? 'Rs. ' . number_format($order->shipping_cost) : 'Complimentary' }}
                    </span>
                </div>
                @if($order->tax_amount > 0)
                    <div class="flex justify-between items-center">
                        <span class="text-[#6E6D6B]">GST / Tax</span>
                        <span class="text-[#141414]">Rs. {{ number_format($order->tax_amount) }}</span>
                    </div>
                @endif
                <div class="flex justify-between items-baseline pt-4 border-t border-neutral-200/80">
                    <span class="text-xs uppercase tracking-[0.2em] text-[#6E6D6B]">Total Payable</span>
                    <span class="font-heading text-2xl font-medium text-[#141414]">Rs. {{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Method Instructions --}}
        @if($order->payment_method === 'jazzcash')
            <div class="bg-[#F3F1ED] border border-neutral-200/80 p-7 mb-10 text-left max-w-lg mx-auto text-sm leading-relaxed">
                <p class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] font-medium mb-2">JazzCash Transfer Details</p>
                <p class="text-[#6E6D6B] font-light mb-4">Please transfer <strong class="text-[#141414] font-medium">Rs. {{ number_format($order->total) }}</strong> to our verified JazzCash account:</p>
                <div class="p-4 bg-white border border-neutral-200/70 space-y-1.5 mb-4 text-xs">
                    <p class="text-[#6E6D6B]">Account Title: <strong class="text-[#141414] font-medium">{{ \App\Models\Setting::get('jazzcash_title', 'Sara & Issac') }}</strong></p>
                    <p class="text-[#6E6D6B]">JazzCash Number: <strong class="text-[#141414] text-sm font-medium">{{ \App\Models\Setting::get('jazzcash_number', '03117263637') }}</strong></p>
                </div>
                <p class="text-xs text-[#6E6D6B] font-light">
                    Share your receipt on WhatsApp with Order #{{ $order->order_number }} for immediate confirmation and dispatch.
                </p>
            </div>
        @elseif($order->payment_method === 'bank_transfer')
            <div class="bg-[#F3F1ED] border border-neutral-200/80 p-7 mb-10 text-left max-w-lg mx-auto text-sm leading-relaxed">
                <p class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] font-medium mb-2">Bank Transfer Instructions</p>
                <p class="text-[#6E6D6B] font-light mb-4">Please transfer <strong class="text-[#141414] font-medium">Rs. {{ number_format($order->total) }}</strong> to our official bank account:</p>
                <div class="p-4 bg-white border border-neutral-200/70 space-y-1.5 text-xs">
                    <p class="text-[#6E6D6B]">Bank: <strong class="text-[#141414] font-medium">{{ \App\Models\Setting::get('bank_name', 'Meezan Bank') }}</strong></p>
                    <p class="text-[#6E6D6B]">Account Title: <strong class="text-[#141414] font-medium">{{ \App\Models\Setting::get('bank_account_title', 'Sara & Issac') }}</strong></p>
                    <p class="text-[#6E6D6B]">Account No: <strong class="text-[#141414] font-medium">{{ \App\Models\Setting::get('bank_account_number') }}</strong></p>
                    @if(\App\Models\Setting::get('bank_iban'))
                        <p class="text-[#6E6D6B]">IBAN: <strong class="text-[#141414] font-medium">{{ \App\Models\Setting::get('bank_iban') }}</strong></p>
                    @endif
                </div>
            </div>
        @else
            <div class="bg-[#F3F1ED] border border-neutral-200/80 p-6 mb-10 text-left max-w-lg mx-auto">
                <p class="text-[10px] uppercase tracking-[0.22em] text-[#9A7B4F] font-medium mb-1.5">Cash on Delivery Notice</p>
                <p class="text-xs text-[#6E6D6B] font-light leading-relaxed">
                    Your package will arrive via courier within {{ \App\Models\Setting::get('delivery_timeframe', '3-5 business days') }}. Please keep <strong class="text-[#141414] font-medium">Rs. {{ number_format($order->total) }}</strong> ready upon delivery.
                </p>
            </div>
        @endif

        {{-- Action CTAs --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ \App\Models\Setting::getWhatsAppLink('Hello! I have placed Order #' . $order->order_number . ' (Rs. ' . number_format($order->total) . '). Please confirm my order.') }}"
               target="_blank"
               rel="noopener"
               class="btn-obsidian w-full sm:w-auto px-9 py-4 text-[11px]">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                <span>Track on WhatsApp</span>
            </a>

            <a href="{{ route('store.shop') }}" class="btn-outline-obsidian w-full sm:w-auto px-9 py-4 text-[11px]">
                <span>Continue Exploring</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

    </div>
</section>

@endsection
