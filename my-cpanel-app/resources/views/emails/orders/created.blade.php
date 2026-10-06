<x-mail::message>
# Order Confirmation

Hi {{ $order->customer->name }},

Thank you for shopping with **Sara & Issac**. We have received your order and it is currently being processed.

**Order Number:** {{ $order->order_number }}
**Order Date:** {{ $order->created_at->format('M d, Y h:i A') }}
**Payment Method:** {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}

## Order Details
@component('mail::table')
| Item       | Qty         | Price  |
| :--------- | :--------- | :--------- |
@foreach($order->items as $item)
| {{ $item->name }} | {{ $item->quantity }} | Rs. {{ number_format($item->price) }} |
@endforeach
| **Subtotal** | | **Rs. {{ number_format($order->subtotal) }}** |
| Shipping | | {{ $order->shipping_cost > 0 ? 'Rs. ' . number_format($order->shipping_cost) : 'Free' }} |
@if($order->tax_amount > 0)
| Tax / GST | | Rs. {{ number_format($order->tax_amount) }} |
@endif
| **Total** | | **Rs. {{ number_format($order->total) }}** |
@endcomponent

## Shipping Address
{{ $order->customer->name }}
{{ $order->shipping_address }}
{{ $order->shipping_city }}
{{ $order->shipping_province }}
Phone: {{ $order->customer->phone }}

If you have any questions about your order, you can reply directly to this email or reach us on WhatsApp at +{{ \App\Models\Setting::getWhatsAppNumber() }}.

Thanks,<br>
{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}
</x-mail::message>
