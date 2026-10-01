<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Customer;
new class extends Component {
    use WithPagination;

    public $search = '';

    public function with(): array
    {
        return [
            'customers' => Customer::withCount('orders')
                ->when($this->search, fn($q) => $q->where('name', 'like', '%'.$this->search.'%')
                                                  ->orWhere('email', 'like', '%'.$this->search.'%')
                                                  ->orWhere('phone', 'like', '%'.$this->search.'%'))
                ->latest()
                ->paginate(10),
        ];
    }

    public function toggleBlock($id)
    {
        $customer = Customer::find($id);
        $customer->update(['is_blocked' => !$customer->is_blocked]);
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Customers</h2>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, email, or phone..." class="w-full md:w-1/3 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Contact</th>
                    <th class="px-6 py-3 text-center">Orders</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                            {{ $customer->name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $customer->phone }}<br>
                            <span class="text-xs text-gray-500">{{ $customer->email ?? 'No email' }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $customer->orders_count }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $customer->is_blocked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $customer->is_blocked ? 'Blocked' : 'Active' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button wire:click="toggleBlock({{ $customer->id }})" class="text-sm {{ $customer->is_blocked ? 'text-green-600' : 'text-red-600' }} hover:underline">
                                {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-4">
            {{ $customers->links() }}
        </div>
    </div>
</div>
