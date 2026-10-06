<?php
use Livewire\Volt\Component;

new class extends Component {};
?>

<div x-show="sidebarOpen" class="w-64 bg-gray-800 text-white flex-shrink-0 transition-all duration-300">
    <div class="h-16 flex items-center justify-center border-b border-gray-700">
        <h1 class="text-xl font-bold uppercase tracking-wider">Store Admin</h1>
    </div>
    
    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">Dashboard</a>
        
        <div class="pt-4 pb-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Catalog</p>
        </div>
        <a href="{{ route('categories.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('categories.*') ? 'bg-gray-700' : '' }}">Categories</a>
        <a href="{{ route('products.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('products.*') ? 'bg-gray-700' : '' }}">Products</a>
        <a href="{{ route('inventory.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('inventory.*') ? 'bg-gray-700' : '' }}">Inventory</a>
        <a href="{{ route('coupons.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('coupons.*') ? 'bg-gray-700' : '' }}">Coupons</a>

        <div class="pt-4 pb-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Sales</p>
        </div>
        <a href="{{ route('orders.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('orders.*') ? 'bg-gray-700' : '' }}">Orders</a>
        <a href="{{ route('reports.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('reports.*') ? 'bg-gray-700' : '' }}">Sales Reports</a>
        <a href="{{ route('orders.index', ['payment_status' => 'pending_verification']) }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 relative {{ request('payment_status') == 'pending_verification' ? 'bg-gray-700' : '' }}">
            Payment Verifications
            @php $pendingVerifications = \App\Models\Order::where('payment_status', 'pending_verification')->count(); @endphp
            @if($pendingVerifications > 0)
                <span class="absolute right-2 top-2 bg-red-500 text-xs rounded-full px-2 py-0.5">{{ $pendingVerifications }}</span>
            @endif
        </a>
        <a href="{{ route('customers.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('customers.*') ? 'bg-gray-700' : '' }}">Customers</a>
        
        <div class="pt-4 pb-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Settings</p>
        </div>
        <a href="{{ route('profile') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('profile') ? 'bg-gray-700' : '' }}">Admins & Roles</a>
        <a href="{{ route('settings.index') }}" class="block px-4 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('settings.*') ? 'bg-gray-700' : '' }}">Store Settings</a>
    </nav>
</div>
