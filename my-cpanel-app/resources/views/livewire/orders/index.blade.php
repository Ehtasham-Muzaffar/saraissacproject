<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Order;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $status = '';
    public $payment_status = '';
    public array $selectedOrders = [];
    public bool $selectAll = false;

    public function updatedSelectAll($value): void
    {
        if ($value) {
            $this->selectedOrders = Order::when($this->search, fn($q) => $q->where('order_number', 'like', '%'.$this->search.'%')
                                              ->orWhereHas('customer', fn($q) => $q->where('name', 'like', '%'.$this->search.'%')
                                                                                   ->orWhere('phone', 'like', '%'.$this->search.'%')))
                ->when($this->status, fn($q) => $q->where('status', $this->status))
                ->when($this->payment_status, fn($q) => $q->where('payment_status', $this->payment_status))
                ->pluck('id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } else {
            $this->selectedOrders = [];
        }
    }

    public function deleteSelected(): void
    {
        if (empty($this->selectedOrders)) {
            return;
        }

        $count = count($this->selectedOrders);
        Order::whereIn('id', $this->selectedOrders)->delete();
        $this->selectedOrders = [];
        $this->selectAll = false;

        session()->flash('success', "{$count} order(s) deleted successfully.");
    }

    public function deleteOrder(int $orderId): void
    {
        Order::where('id', $orderId)->delete();
        $this->selectedOrders = array_values(array_diff($this->selectedOrders, [(string)$orderId]));
        session()->flash('success', 'Order deleted successfully.');
    }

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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Orders Management</h2>
            <p class="text-xs text-gray-500 mt-1">Manage, inspect, and delete customer checkout orders.</p>
        </div>

        @if(count($selectedOrders) > 0)
            <div class="flex items-center gap-3 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 px-4 py-2 rounded-xl">
                <span class="text-xs font-semibold text-red-700 dark:text-red-300">{{ count($selectedOrders) }} selected</span>
                <button type="button" 
                        wire:click="deleteSelected" 
                        wire:confirm="Are you sure you want to delete these {{ count($selectedOrders) }} selected order(s)? This action cannot be undone."
                        class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold shadow-sm transition">
                    🗑️ Delete Selected
                </button>
            </div>
        @endif
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-sm flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex flex-wrap gap-4">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search order #, customer, phone..." class="flex-1 min-w-[200px] rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            
            <select wire:model.live="status" class="w-full md:w-auto rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <select wire:model.live="payment_status" class="w-full md:w-auto rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">All Payment Statuses</option>
                <option value="pending">Pending (COD)</option>
                <option value="pending_verification">Pending Verification</option>
                <option value="verified">Verified</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700/60 dark:text-gray-300 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="p-4 w-4">
                            <input type="checkbox" wire:model.live="selectAll" class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded focus:ring-indigo-500">
                        </th>
                        <th class="px-6 py-3.5">Order</th>
                        <th class="px-6 py-3.5">Date</th>
                        <th class="px-6 py-3.5">Customer</th>
                        <th class="px-6 py-3.5">Total</th>
                        <th class="px-6 py-3.5">Payment</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($orders as $order)
                        <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50/80 dark:hover:bg-gray-700/50 transition-colors {{ in_array((string)$order->id, $selectedOrders) ? 'bg-indigo-50/40 dark:bg-indigo-950/20' : '' }}">
                            <td class="w-4 p-4">
                                <input type="checkbox" wire:model.live="selectedOrders" value="{{ $order->id }}" class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded focus:ring-indigo-500">
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                #{{ $order->order_number }}
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $order->customer->name ?? 'Guest' }}</div>
                                <span class="text-xs text-gray-400">{{ $order->customer->phone ?? '' }} · {{ $order->customer->email ?? '' }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-600 dark:text-emerald-400">
                                Rs. {{ number_format($order->total, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold 
                                    {{ $order->payment_status === 'verified' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $order->payment_status === 'pending_verification' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $order->payment_status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $order->payment_status === 'pending' ? 'bg-gray-100 text-gray-800' : '' }}
                                ">
                                    {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                                <span class="text-[10px] text-gray-400 mt-1 block uppercase">{{ strtoupper($order->payment_method) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">
                                    {{ strtoupper($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-semibold transition">View</a>
                                <button type="button" 
                                        wire:click="deleteOrder({{ $order->id }})"
                                        wire:confirm="Are you sure you want to delete order #{{ $order->order_number }}?"
                                        class="inline-flex items-center px-2.5 py-1 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-semibold transition">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-100 dark:border-gray-700">
            {{ $orders->links() }}
        </div>
    </div>
</div>
