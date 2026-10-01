<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Order;
new class extends Component {
    use WithPagination;

    public $search = '';
    public $status = '';
    public $payment_status = '';

    public function with(): array
    {
        return [
            'orders' => Order::with('customer')
                ->when($this->search, fn($q) => $q->where('order_number', 'like', '%'.$this->search.'%')
                                                  ->orWhereHas('customer', fn($q) => $q->where('name', 'like', '%'.$this->search.'%')
                                                                                       ->orWhere('phone', 'like', '%'.$this->search.'%')))
                ->when($this->status, fn($q) => $q->where('status', $this->status))
                ->when($this->payment_status, fn($q) => $q->where('payment_status', $this->payment_status))
                ->latest()
                ->paginate(10),
        ];
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Orders</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex flex-wrap gap-4">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search order #, customer, phone..." class="flex-1 min-w-[200px] rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            
            <select wire:model.live="status" class="w-full md:w-auto rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <select wire:model.live="payment_status" class="w-full md:w-auto rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">All Payment Statuses</option>
                <option value="pending">Pending (COD)</option>
                <option value="pending_verification">Pending Verification</option>
                <option value="verified">Verified</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Order</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Payment</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                            #{{ $order->order_number }}
                        </td>
                        <td class="px-6 py-4">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            {{ $order->customer->name }}<br>
                            <span class="text-xs text-gray-400">{{ $order->customer->phone }}</span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            Rs. {{ number_format($order->total, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-semibold 
                                {{ $order->payment_status === 'verified' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $order->payment_status === 'pending_verification' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $order->payment_status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $order->payment_status === 'pending' ? 'bg-gray-100 text-gray-800' : '' }}
                            ">
                                {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}
                                <br><span class="text-[10px] text-gray-500 mt-1 block">{{ strtoupper($order->payment_method) }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-indigo-100 text-indigo-800">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('orders.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-medium">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
