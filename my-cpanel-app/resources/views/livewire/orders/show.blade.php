<?php

use Livewire\Volt\Component;
use App\Models\Order;
use Spatie\Activitylog\Models\Activity;
new class extends Component {
    public Order $order;
    public $activities;

    public function mount(Order $order)
    {
        $this->order = $order->load('customer', 'items.product', 'items.productVariant');
        $this->activities = Activity::where('subject_type', Order::class)
                                    ->where('subject_id', $order->id)
                                    ->latest()
                                    ->get();
    }

    public function updateStatus($status)
    {
        $this->order->update(['status' => $status]);
        activity()
            ->performedOn($this->order)
            ->causedBy(auth()->user())
            ->log("Order status updated to {$status}.");
            
        $this->activities = Activity::where('subject_type', Order::class)->where('subject_id', $this->order->id)->latest()->get();
    }
};
?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white mb-2 inline-block">
                &larr; Back to Orders
            </a>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Order #{{ $order->order_number }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>
        
        <div class="flex space-x-3">
            <select wire:change="updateStatus($event.target.value)" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            
            <button class="bg-gray-800 text-white px-4 py-2 rounded shadow hover:bg-gray-700 text-sm font-medium">
                Print Invoice
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Order Content -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Items Table -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Order Items</h3>
                </div>
                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Item</th>
                            <th class="px-6 py-3">Price</th>
                            <th class="px-6 py-3 text-center">Qty</th>
                            <th class="px-6 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                    {{ $item->name }}
                                    @if($item->productVariant)
                                        <br><span class="text-xs text-gray-500">Size: {{ $item->productVariant->size }} | Color: {{ $item->productVariant->color }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">Rs. {{ number_format($item->price, 2) }}</td>
                                <td class="px-6 py-4 text-center">{{ $item->quantity }}</td>
                                <td class="px-6 py-4 text-right font-medium">Rs. {{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-6 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                        <span class="font-medium dark:text-white">Rs. {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600 dark:text-gray-400">Shipping</span>
                        <span class="font-medium dark:text-white">Rs. {{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    @if($order->tax_amount > 0)
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600 dark:text-gray-400">Sales Tax / GST</span>
                        <span class="font-medium dark:text-white">Rs. {{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600 dark:text-gray-400">Discount</span>
                        <span class="font-medium text-red-500">- Rs. {{ number_format($order->discount, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-3 border-t border-gray-200 dark:border-gray-700 mt-2">
                        <span class="text-lg font-bold text-gray-900 dark:text-white">Total</span>
                        <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">Rs. {{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Conditional Payment Verification Panel -->
            @if(in_array($order->payment_method, ['jazzcash', 'easypaisa']))
                <livewire:orders.payment-verification :order="$order" />
            @endif

        </div>

        <!-- Sidebar (Customer & Timeline) -->
        <div class="space-y-6">
            
            <!-- Customer Details -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Customer
                </h3>
                <div class="space-y-3 text-sm">
                    <p class="font-medium text-gray-900 dark:text-white">{{ $order->customer->name }}</p>
                    <p class="text-gray-600 dark:text-gray-400">
                        <a href="mailto:{{ $order->customer->email }}" class="hover:underline">{{ $order->customer->email }}</a>
                    </p>
                    <p class="text-gray-600 dark:text-gray-400">
                        <a href="tel:{{ $order->customer->phone }}" class="hover:underline">{{ $order->customer->phone }}</a>
                    </p>
                    
                    <div class="pt-3 border-t border-gray-200 dark:border-gray-700 mt-3">
                        <p class="font-medium text-gray-900 dark:text-white mb-1">Shipping Address</p>
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                            {{ $order->shipping_address }}<br>
                            {{ $order->shipping_city }}, {{ $order->shipping_province }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Timeline</h3>
                <div class="flow-root">
                    <ul role="list" class="-mb-8">
                        @foreach($activities as $index => $activity)
                            <li>
                                <div class="relative pb-8">
                                    @if (!$loop->last)
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center ring-8 ring-white dark:ring-gray-800">
                                                <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </span>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                            <div>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $activity->description }}</p>
                                                <p class="text-xs text-gray-400 mt-1">by {{ $activity->causer ? $activity->causer->name : 'System' }}</p>
                                            </div>
                                            <div class="text-right text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                                {{ $activity->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            
        </div>
    </div>
</div>
