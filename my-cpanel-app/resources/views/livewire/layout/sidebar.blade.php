<?php
use Livewire\Volt\Component;

new class extends Component {};
?>

<div x-show="sidebarOpen" class="w-64 bg-gray-900 text-gray-300 flex-shrink-0 transition-all duration-300 border-r border-gray-800 flex flex-col justify-between">
    <div>
        <div class="h-16 flex items-center justify-between px-5 border-b border-gray-800 bg-gray-950/40">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 truncate group">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center font-bold text-white text-xs shadow-md">
                    S
                </div>
                <div class="truncate">
                    <span class="text-sm font-bold text-white block truncate tracking-tight">{{ \App\Models\Setting::get('site_title', 'Sara & Issac') }}</span>
                    <span class="text-[10px] text-emerald-400 block uppercase tracking-wider font-semibold">Store Administration</span>
                </div>
            </a>
        </div>
        
        <nav class="p-3 space-y-1 text-xs font-medium">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>
            
            <div class="pt-3 pb-1 px-3.5">
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Catalog & Inventory</p>
            </div>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Products Catalog</span>
            </a>
            <a href="{{ \Illuminate\Support\Facades\Route::has('media.index') ? route('media.index') : url('/media') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('media.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Media Library</span>
            </a>
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span>Collections & Categories</span>
            </a>
            <a href="{{ route('inventory.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('inventory.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Inventory & Stock</span>
            </a>
            <a href="{{ route('coupons.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('coupons.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                <span>Discount Coupons</span>
            </a>

            <div class="pt-3 pb-1 px-3.5">
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Sales & Logistics</p>
            </div>
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('orders.*') && !request('payment_status') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span>Orders Pipeline</span>
            </a>
            <a href="{{ route('orders.index', ['payment_status' => 'pending_verification']) }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl transition-all {{ request('payment_status') == 'pending_verification' ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Payment Proofs</span>
                </div>
                @php $pendingVerifications = \App\Models\Order::where('payment_status', 'pending_verification')->count(); @endphp
                @if($pendingVerifications > 0)
                    <span class="bg-amber-500 text-gray-950 font-bold text-[10px] rounded-full px-2 py-0.5">{{ $pendingVerifications }}</span>
                @endif
            </a>
            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('customers.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Customers</span>
            </a>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('reports.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Sales Reports</span>
            </a>
            
            <div class="pt-3 pb-1 px-3.5">
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Configuration & Access</p>
            </div>
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Users &amp; Roles</span>
            </a>
            <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('settings.*') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Store Settings</span>
            </a>
            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all {{ request()->routeIs('profile') ? 'bg-indigo-600 text-white font-semibold shadow-sm' : 'hover:bg-gray-800/80 hover:text-white text-gray-400' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Admin Profile</span>
            </a>
        </nav>
    </div>

    <!-- Quick Storefront Link in Sidebar Bottom -->
    <div class="p-3 border-t border-gray-800">
        <a href="{{ url('/') }}" target="_blank" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-gray-800/60 hover:bg-gray-800 text-xs font-semibold text-gray-300 hover:text-white transition">
            <span class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                View Live Store
            </span>
            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>
</div>
