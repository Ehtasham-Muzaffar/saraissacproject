<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Coupon;
use Carbon\Carbon;

new class extends Component {
    use WithPagination;

    public $search = '';
    public $code = '';
    public $type = 'percentage';
    public $value = '';
    public $min_order_amount = null;
    public $max_uses = null;
    public $is_active = true;
    public $expires_at = '';
    public $editId = null;

    public $showModal = false;

    public function with(): array
    {
        return [
            'coupons' => Coupon::query()
                ->when($this->search, fn($q) => $q->where('code', 'like', '%'.$this->search.'%'))
                ->latest()
                ->paginate(10),
        ];
    }

    public function openModal($id = null)
    {
        $this->resetValidation();
        $this->editId = $id;
        
        if ($id) {
            $coupon = Coupon::find($id);
            $this->code = $coupon->code;
            $this->type = $coupon->type;
            $this->value = $coupon->value;
            $this->min_order_amount = $coupon->min_order_amount;
            $this->max_uses = $coupon->max_uses;
            $this->is_active = $coupon->is_active;
            $this->expires_at = $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '';
        } else {
            $this->reset(['code', 'type', 'value', 'min_order_amount', 'max_uses', 'expires_at']);
            $this->is_active = true;
            $this->type = 'percentage';
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['code', 'type', 'value', 'min_order_amount', 'max_uses', 'is_active', 'expires_at', 'editId']);
    }

    public function save()
    {
        $this->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $this->editId,
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'expires_at' => 'nullable|date',
        ]);

        Coupon::updateOrCreate(
            ['id' => $this->editId],
            [
                'code' => strtoupper($this->code),
                'type' => $this->type,
                'value' => $this->value,
                'min_order_amount' => $this->min_order_amount ?: null,
                'max_uses' => $this->max_uses ?: null,
                'is_active' => $this->is_active,
                'expires_at' => $this->expires_at ?: null,
            ]
        );

        session()->flash('message', $this->editId ? 'Coupon Updated.' : 'Coupon Created.');
        $this->closeModal();
    }

    public function toggleStatus($id)
    {
        $coupon = Coupon::find($id);
        $coupon->update(['is_active' => !$coupon->is_active]);
    }

    public function delete($id)
    {
        Coupon::find($id)->delete();
        session()->flash('message', 'Coupon Deleted.');
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Coupons & Discounts</h2>
        <button wire:click="openModal" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition-colors">
            + New Coupon
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search coupon code..." class="w-full md:w-1/3 rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Code</th>
                        <th class="px-6 py-3">Value</th>
                        <th class="px-6 py-3">Usage</th>
                        <th class="px-6 py-3">Expires</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($coupons as $coupon)
                        <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white uppercase tracking-wider">
                                {{ $coupon->code }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $coupon->type === 'percentage' ? $coupon->value . '%' : 'Rs. ' . number_format($coupon->value) }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $coupon->uses }} {{ $coupon->max_uses ? '/ ' . $coupon->max_uses : '' }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                @if($coupon->expires_at)
                                    @if($coupon->expires_at->isPast())
                                        <span class="text-red-500 dark:text-red-400 font-semibold">Expired</span>
                                    @else
                                        {{ $coupon->expires_at->format('d M, Y') }}
                                    @endif
                                @else
                                    <span class="text-gray-400 italic">Never</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <button wire:click="toggleStatus({{ $coupon->id }})" class="px-2 py-1 rounded text-xs font-semibold {{ $coupon->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' }}">
                                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button wire:click="openModal({{ $coupon->id }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 font-medium">Edit</button>
                                <button wire:click="delete({{ $coupon->id }})" wire:confirm="Are you sure you want to delete this coupon?" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-medium">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">No coupons found. Create one to offer discounts to your customers!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($coupons->hasPages())
            <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>

    {{-- Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity dark:bg-gray-900 dark:bg-opacity-80" aria-hidden="true" wire:click="closeModal"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700">
                    <form wire:submit="save">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-6" id="modal-title">
                                {{ $editId ? 'Edit Coupon' : 'Create New Coupon' }}
                            </h3>
                            
                            <div class="space-y-5">
                                {{-- Code --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Discount Code</label>
                                    <input type="text" wire:model="code" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm uppercase font-semibold" required placeholder="e.g. SUMMER2026">
                                    @error('code') <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    {{-- Type --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Discount Type</label>
                                        <select wire:model="type" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="percentage">Percentage (%)</option>
                                            <option value="fixed">Fixed Amount (Rs.)</option>
                                        </select>
                                        @error('type') <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    {{-- Value --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Value</label>
                                        <input type="number" step="0.01" wire:model="value" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required placeholder="e.g. 15">
                                        @error('value') <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    {{-- Min Order --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Min Order Amount <span class="text-gray-400 font-normal">(Optional)</span></label>
                                        <input type="number" step="0.01" wire:model="min_order_amount" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        @error('min_order_amount') <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    
                                    {{-- Max Uses --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Usage Limit <span class="text-gray-400 font-normal">(Optional)</span></label>
                                        <input type="number" wire:model="max_uses" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        @error('max_uses') <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                {{-- Expiry --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Expiry Date <span class="text-gray-400 font-normal">(Optional)</span></label>
                                    <input type="datetime-local" wire:model="expires_at" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('expires_at') <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>

                                {{-- Active --}}
                                <div class="flex items-center mt-4">
                                    <input type="checkbox" wire:model="is_active" id="is_active" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:bg-gray-700 dark:border-gray-600 rounded">
                                    <label for="is_active" class="ml-2 block text-sm font-medium text-gray-900 dark:text-gray-300">
                                        Coupon is Active
                                    </label>
                                </div>

                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200 dark:border-gray-700">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                                Save Coupon
                            </button>
                            <button type="button" wire:click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
