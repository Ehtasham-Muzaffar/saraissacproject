<?php

use Livewire\Volt\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Carbon\Carbon;

new class extends Component {
    public string $period = '30d'; // '7d', '30d', '90d', 'all'
    public string $activeChartMetric = 'revenue'; // 'revenue', 'orders'

    public function setPeriod(string $newPeriod)
    {
        $this->period = in_array($newPeriod, ['7d', '30d', '90d', 'all']) ? $newPeriod : '30d';
        $this->dispatch('chart-data-updated', chartData: $this->getChartData());
    }

    public function setChartMetric(string $metric)
    {
        $this->activeChartMetric = in_array($metric, ['revenue', 'orders']) ? $metric : 'revenue';
        $this->dispatch('chart-metric-updated', metric: $this->activeChartMetric);
    }

    protected function getStartDate(): ?Carbon
    {
        return match ($this->period) {
            '7d' => now()->subDays(6)->startOfDay(),
            '30d' => now()->subDays(29)->startOfDay(),
            '90d' => now()->subDays(89)->startOfDay(),
            'all' => null,
            default => now()->subDays(29)->startOfDay(),
        };
    }

    public function getStatsProperty(): array
    {
        $startDate = $this->getStartDate();

        $revenueQuery = Order::where('status', '!=', 'cancelled');
        $ordersQuery = Order::query();

        if ($startDate) {
            $revenueQuery->where('created_at', '>=', $startDate);
            $ordersQuery->where('created_at', '>=', $startDate);
        }

        $revenue = (float) $revenueQuery->sum('total');
        $ordersCount = $ordersQuery->count();
        $aov = $ordersCount > 0 ? round($revenue / $ordersCount) : 0;

        $allTimeRevenue = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $allTimeOrders = Order::count();

        // Operational counts
        $pendingFulfillment = Order::whereIn('status', ['pending', 'confirmed', 'processing'])->count();
        $pendingVerify = Order::where('payment_status', 'pending_verification')->count();
        $codOrders = Order::where('payment_method', 'cod')->count();

        // Inventory counts
        $lowStock = Product::where('stock', '<=', 5)->where('stock', '>', 0)->count();
        $outOfStock = Product::where('stock', '<=', 0)->count();
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();

        // Today's metrics for quick comparison
        $todayRevenue = (float) Order::where('status', '!=', 'cancelled')->whereDate('created_at', today())->sum('total');
        $todayOrders = Order::whereDate('created_at', today())->count();

        return [
            'revenue' => $revenue,
            'all_time_revenue' => $allTimeRevenue,
            'orders' => $ordersCount,
            'all_time_orders' => $allTimeOrders,
            'aov' => $aov,
            'today_revenue' => $todayRevenue,
            'today_orders' => $todayOrders,
            'pending_fulfillment' => $pendingFulfillment,
            'pending_verify' => $pendingVerify,
            'cod_orders' => $codOrders,
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'total_products' => $totalProducts,
            'total_customers' => $totalCustomers,
        ];
    }

    public function getChartData(): array
    {
        $daysCount = match ($this->period) {
            '7d' => 7,
            '30d' => 30,
            '90d' => 90,
            'all' => 30,
            default => 30,
        };

        $labels = [];
        $revenueData = [];
        $ordersData = [];

        $step = $daysCount === 90 ? 3 : 1;

        for ($i = $daysCount - 1; $i >= 0; $i -= $step) {
            $date = now()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $label = $daysCount <= 7 ? $date->format('D, M d') : $date->format('M d');

            if ($step > 1) {
                $endInterval = (clone $date)->addDays($step - 1)->endOfDay();
                $rev = Order::where('status', '!=', 'cancelled')
                    ->whereBetween('created_at', [$date->startOfDay(), $endInterval])
                    ->sum('total');
                $cnt = Order::whereBetween('created_at', [$date->startOfDay(), $endInterval])
                    ->count();
            } else {
                $rev = Order::where('status', '!=', 'cancelled')
                    ->whereDate('created_at', $dateStr)
                    ->sum('total');
                $cnt = Order::whereDate('created_at', $dateStr)
                    ->count();
            }

            $labels[] = $label;
            $revenueData[] = (float) $rev;
            $ordersData[] = (int) $cnt;
        }

        return [
            'labels' => $labels,
            'revenue' => $revenueData,
            'orders' => $ordersData,
        ];
    }

    public function getStatusDistributionProperty(): array
    {
        $statuses = [
            'pending' => ['label' => 'Pending Review', 'color' => 'amber'],
            'confirmed' => ['label' => 'Confirmed', 'color' => 'blue'],
            'processing' => ['label' => 'Processing', 'color' => 'indigo'],
            'shipped' => ['label' => 'Shipped / In Transit', 'color' => 'cyan'],
            'delivered' => ['label' => 'Delivered', 'color' => 'emerald'],
            'cancelled' => ['label' => 'Cancelled', 'color' => 'rose'],
        ];

        $counts = [];
        $total = Order::count();

        foreach ($statuses as $st => $meta) {
            $cnt = Order::where('status', $st)->count();
            $percentage = $total > 0 ? round(($cnt / $total) * 100) : 0;
            $counts[$st] = [
                'label' => $meta['label'],
                'color' => $meta['color'],
                'count' => $cnt,
                'percentage' => $percentage,
            ];
        }

        return $counts;
    }

    public function getRecentOrdersProperty()
    {
        return Order::with(['customer', 'items'])
            ->latest()
            ->take(6)
            ->get();
    }

    public function getTopProductsProperty()
    {
        return OrderItem::selectRaw('product_id, name, SUM(quantity) as total_qty, SUM(total) as total_revenue')
            ->groupBy('product_id', 'name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->with(['product.category'])
            ->get();
    }

    public function getLowStockProductsProperty()
    {
        return Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();
    }
};
?>

<div class="space-y-6 pb-12" x-data="dashboardAnalytics(@js($this->getChartData()), '{{ $this->activeChartMetric }}')">
    <!-- Header & Filter Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3 mb-1">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40">
                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live Storefront Active
                </span>
                <span class="text-xs text-gray-500 dark:text-gray-400">
                    {{ now()->format('l, F j, Y') }}
                </span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                Store Operations & Intelligence
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                Real-time commerce overview, revenue velocity, order pipeline, and inventory status.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Period Selector Tabs -->
            <div class="inline-flex p-1 bg-gray-100 dark:bg-gray-700/60 rounded-xl border border-gray-200/60 dark:border-gray-600/50">
                <button type="button" 
                        wire:click="setPeriod('7d')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all {{ $period === '7d' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    Last 7D
                </button>
                <button type="button" 
                        wire:click="setPeriod('30d')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all {{ $period === '30d' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    Last 30D
                </button>
                <button type="button" 
                        wire:click="setPeriod('90d')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all {{ $period === '90d' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    Quarter
                </button>
                <button type="button" 
                        wire:click="setPeriod('all')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all {{ $period === 'all' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    All Time
                </button>
            </div>

            <!-- Action Buttons -->
            <a href="{{ route('products.create') }}" 
               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-all hover:shadow focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Product
            </a>

            <a href="{{ url('/') }}" target="_blank" 
               class="inline-flex items-center px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700/60 hover:bg-gray-100 dark:hover:bg-gray-600/60 border border-gray-200 dark:border-gray-600/60 shadow-sm transition-all">
                Storefront
                <svg class="w-3.5 h-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Operational Alerts (Conditional Banners) -->
    @if($this->stats['pending_verify'] > 0)
        <div class="rounded-2xl bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent border border-amber-300/60 dark:border-amber-500/30 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-600 dark:text-amber-400 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ $this->stats['pending_verify'] }} Order(s) Awaiting Payment Verification
                    </h3>
                    <p class="text-xs text-gray-600 dark:text-gray-300">
                        Customers submitted bank transfer / wallet payment proofs requiring manual confirmation before shipment.
                    </p>
                </div>
            </div>
            <a href="{{ route('orders.index') }}" 
               class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold rounded-xl bg-amber-600 hover:bg-amber-700 text-white shadow-sm transition">
                Review Payments
                <svg class="w-3.5 h-3.5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    @endif

    @if($this->stats['out_of_stock'] > 0)
        <div class="rounded-2xl bg-gradient-to-r from-rose-500/10 via-rose-500/5 to-transparent border border-rose-300/60 dark:border-rose-500/30 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-rose-500/20 flex items-center justify-center text-rose-600 dark:text-rose-400 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ $this->stats['out_of_stock'] }} Product(s) Completely Out of Stock
                    </h3>
                    <p class="text-xs text-gray-600 dark:text-gray-300">
                        These items cannot be purchased by visitors. Restock inventory to prevent missed sales.
                    </p>
                </div>
            </div>
            <a href="{{ route('inventory.index') }}" 
               class="inline-flex items-center justify-center px-4 py-2 text-xs font-semibold rounded-xl bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition">
                Manage Inventory
                <svg class="w-3.5 h-3.5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    @endif

    <!-- 6 E-Commerce KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- 1. Gross Revenue -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Revenue</span>
                <span class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
                    Rs. {{ number_format($this->stats['revenue']) }}
                </p>
                <div class="mt-1 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>{{ $period === 'all' ? 'All-time' : ucfirst($period) }} volume</span>
                    @if($this->stats['today_revenue'] > 0)
                        <span class="text-emerald-600 dark:text-emerald-400 font-medium">+Rs. {{ number_format($this->stats['today_revenue']) }} today</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 2. Total Orders -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Orders</span>
                <span class="p-2 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
                    {{ number_format($this->stats['orders']) }}
                </p>
                <div class="mt-1 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                    <span>{{ $this->stats['all_time_orders'] }} lifetime</span>
                    @if($this->stats['today_orders'] > 0)
                        <span class="text-blue-600 dark:text-blue-400 font-medium">+{{ $this->stats['today_orders'] }} today</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Average Order Value (AOV) -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Avg Order (AOV)</span>
                <span class="p-2 rounded-xl bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
                    Rs. {{ number_format($this->stats['aov']) }}
                </p>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Basket size per checkout
                </div>
            </div>
        </div>

        <!-- 4. Pending Fulfillment -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Fulfillment</span>
                <span class="p-2 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
                    {{ $this->stats['pending_fulfillment'] }}
                </p>
                <div class="mt-1 text-xs text-amber-600 dark:text-amber-400 font-medium">
                    Needs packing / dispatch
                </div>
            </div>
        </div>

        <!-- 5. Payment Verifications -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Verification</span>
                <span class="p-2 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
                    {{ $this->stats['pending_verify'] }}
                </p>
                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ $this->stats['cod_orders'] }} COD orders total
                </div>
            </div>
        </div>

        <!-- 6. Inventory Stock Alerts -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all hover:shadow-md hover:-translate-y-0.5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Stock Alerts</span>
                <span class="p-2 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">
                    {{ $this->stats['low_stock'] + $this->stats['out_of_stock'] }}
                </p>
                <div class="mt-1 text-xs text-rose-600 dark:text-rose-400 font-medium">
                    {{ $this->stats['low_stock'] }} low / {{ $this->stats['out_of_stock'] }} out
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics & Pipeline Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales & Volume Performance Chart -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                        Revenue Velocity & Order Trends
                    </h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Daily sales curve and order volume for {{ $period === 'all' ? 'recent period' : $period }}.
                    </p>
                </div>

                <!-- Metric Toggle Tabs -->
                <div class="inline-flex p-1 bg-gray-100 dark:bg-gray-700/60 rounded-xl border border-gray-200/50 dark:border-gray-600/40 text-xs">
                    <button type="button" 
                            @click="switchMetric('revenue')"
                            :class="activeMetric === 'revenue' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 font-semibold shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                            class="px-3 py-1 rounded-lg transition-all">
                        Sales (PKR)
                    </button>
                    <button type="button" 
                            @click="switchMetric('orders')"
                            :class="activeMetric === 'orders' ? 'bg-white dark:bg-gray-800 text-indigo-600 dark:text-indigo-400 font-semibold shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                            class="px-3 py-1 rounded-lg transition-all">
                        Orders Count
                    </button>
                </div>
            </div>

            <!-- Chart Canvas -->
            <div class="relative h-72 sm:h-80 w-full mt-2">
                <canvas x-ref="chartCanvas"></canvas>
            </div>
        </div>

        <!-- Order Fulfillment Pipeline -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Fulfillment Pipeline
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Lifecycle distribution of all customer orders.
                        </p>
                    </div>
                    <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/40 px-2.5 py-1 rounded-lg">
                        {{ $this->stats['all_time_orders'] }} Total
                    </span>
                </div>

                <!-- Status Distribution List -->
                <div class="space-y-4 mt-6">
                    @foreach($this->statusDistribution as $key => $status)
                        <div>
                            <div class="flex justify-between items-center text-xs mb-1.5">
                                <span class="font-medium text-gray-700 dark:text-gray-300 flex items-center">
                                    <span class="w-2 h-2 rounded-full mr-2 
                                        @if($status['color'] === 'amber') bg-amber-500
                                        @elseif($status['color'] === 'blue') bg-blue-500
                                        @elseif($status['color'] === 'indigo') bg-indigo-500
                                        @elseif($status['color'] === 'cyan') bg-cyan-500
                                        @elseif($status['color'] === 'emerald') bg-emerald-500
                                        @else bg-rose-500 @endif">
                                    </span>
                                    {{ $status['label'] }}
                                </span>
                                <span class="text-gray-500 dark:text-gray-400 font-semibold">
                                    {{ $status['count'] }} <span class="text-[10px] text-gray-400 font-normal">({{ $status['percentage'] }}%)</span>
                                </span>
                            </div>
                            <div class="w-full bg-gray-100 dark:bg-gray-700/60 h-2 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500
                                    @if($status['color'] === 'amber') bg-amber-500
                                    @elseif($status['color'] === 'blue') bg-blue-500
                                    @elseif($status['color'] === 'indigo') bg-indigo-500
                                    @elseif($status['color'] === 'cyan') bg-cyan-500
                                    @elseif($status['color'] === 'emerald') bg-emerald-500
                                    @else bg-rose-500 @endif"
                                     style="width: {{ $status['percentage'] }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pipeline Summary Footer -->
            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                <span>Active in processing:</span>
                <span class="font-bold text-gray-900 dark:text-white">{{ $this->stats['pending_fulfillment'] }} orders</span>
            </div>
        </div>
    </div>

    <!-- Operations Section: Recent Orders & Star Performers -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders Table (2 Cols) -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-6 border-b border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Recent Orders
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Latest incoming purchases and their delivery states.
                        </p>
                    </div>
                    <a href="{{ route('orders.index') }}" 
                       class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 flex items-center">
                        View All Orders
                        <svg class="w-3.5 h-3.5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                        <thead class="bg-gray-50/75 dark:bg-gray-700/40 text-[11px] uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                            <tr>
                                <th class="px-6 py-3.5 font-semibold">Order</th>
                                <th class="px-6 py-3.5 font-semibold">Customer</th>
                                <th class="px-6 py-3.5 font-semibold">Items</th>
                                <th class="px-6 py-3.5 font-semibold">Total (PKR)</th>
                                <th class="px-6 py-3.5 font-semibold">Payment</th>
                                <th class="px-6 py-3.5 font-semibold">Status</th>
                                <th class="px-6 py-3.5 font-semibold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                            @forelse($this->recentOrders as $order)
                                <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-700/30 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                        <a href="{{ route('orders.show', $order->id) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                            #{{ $order->order_number }}
                                        </a>
                                        <div class="text-[11px] text-gray-400 font-normal">
                                            {{ $order->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">
                                            {{ $order->customer->name ?? 'Guest' }}
                                        </div>
                                        <div class="text-xs text-gray-400 truncate max-w-[140px]">
                                            {{ $order->shipping_city ?? 'Pakistan' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                            {{ $order->items->sum('quantity') }} pcs
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">
                                        Rs. {{ number_format($order->total) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($order->payment_status === 'verified')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40">
                                                Paid
                                            </span>
                                        @elseif($order->payment_status === 'pending_verification')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40">
                                                Verify Proof
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700/60 dark:text-gray-300">
                                                {{ strtoupper($order->payment_method ?? 'COD') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                            @if($order->status === 'delivered') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300
                                            @elseif($order->status === 'shipped') bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300
                                            @elseif($order->status === 'processing') bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300
                                            @elseif($order->status === 'cancelled') bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300
                                            @else bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('orders.show', $order->id) }}" 
                                           class="inline-flex items-center p-1.5 rounded-lg text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                                        No customer orders recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="p-4 bg-gray-50/50 dark:bg-gray-700/20 border-t border-gray-100 dark:border-gray-700/60 text-right">
                <a href="{{ route('orders.index') }}" class="text-xs font-medium text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400">
                    Showing latest {{ count($this->recentOrders) }} orders &rarr;
                </a>
            </div>
        </div>

        <!-- Right Side: Top Selling & Low Stock Alerts -->
        <div class="space-y-6">
            <!-- Top Selling Products -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Top Selling Items
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Highest customer demand by volume.
                        </p>
                    </div>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-lg">
                        Best Sellers
                    </span>
                </div>

                <div class="space-y-3.5">
                    @forelse($this->topProducts as $item)
                        <div class="flex items-center space-x-3 pb-3 border-b border-gray-100 dark:border-gray-700/50 last:border-0 last:pb-0">
                            <div class="w-11 h-11 rounded-xl bg-gray-100 dark:bg-gray-700 flex-shrink-0 overflow-hidden flex items-center justify-center border border-gray-200/50 dark:border-gray-600/50">
                                @if($item->product && $item->product->getFirstMediaUrl('images'))
                                    <img src="{{ $item->product->getFirstMediaUrl('images') }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-xs font-semibold text-gray-900 dark:text-white truncate">
                                    {{ $item->name }}
                                </h3>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $item->product?->category?->name ?? 'Apparel' }} &bull; Rs. {{ number_format($item->total_revenue) }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400">
                                    {{ $item->total_qty }} sold
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-gray-500">
                            No product sales recorded yet.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Critical Low Stock Alerts -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Inventory Watchlist
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Low or critical stock needing replenishment.
                        </p>
                    </div>
                    <a href="{{ route('inventory.index') }}" class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline">
                        Inventory &rarr;
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($this->lowStockProducts as $product)
                        <div class="flex items-center justify-between pb-2.5 border-b border-gray-100 dark:border-gray-700/50 last:border-0 last:pb-0">
                            <div class="min-w-0 flex-1 mr-3">
                                <a href="{{ route('products.edit', $product->id) }}" class="text-xs font-semibold text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 truncate block">
                                    {{ $product->name }}
                                </a>
                                <div class="text-[11px] text-gray-400">
                                    SKU: {{ $product->sku }} &bull; Rs. {{ number_format($product->price) }}
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                @if($product->stock <= 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-400">
                                        Out of stock
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-400">
                                        {{ $product->stock }} left
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-gray-500">
                            All products have healthy inventory levels.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Store Management Shortcuts Dock -->
    <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-indigo-950 text-white rounded-2xl p-6 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h3 class="text-base font-bold tracking-tight">Quick Operations & Catalog Tools</h3>
                <p class="text-xs text-gray-300 mt-0.5">Direct shortcuts to manage inventory, promotional coupons, categories, and customers.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('products.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-medium backdrop-blur transition">
                    Products Catalog
                </a>
                <a href="{{ route('categories.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-medium backdrop-blur transition">
                    Categories
                </a>
                <a href="{{ route('coupons.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-medium backdrop-blur transition">
                    Discount Coupons
                </a>
                <a href="{{ route('inventory.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-medium backdrop-blur transition">
                    Inventory Logs
                </a>
                <a href="{{ route('customers.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-medium backdrop-blur transition">
                    Customers
                </a>
                <a href="{{ route('reports.index') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-medium backdrop-blur transition">
                    Sales Reports
                </a>
                <a href="{{ route('settings.index') }}" class="px-3 py-1.5 rounded-xl bg-emerald-500/30 hover:bg-emerald-500/40 text-emerald-300 border border-emerald-500/40 text-xs font-medium backdrop-blur transition">
                    Store Settings
                </a>
            </div>
        </div>
    </div>

    <!-- Alpine.js & Chart.js Initialization Script -->
    <script>
        function dashboardAnalytics(initialChartData, initialMetric) {
            return {
                chart: null,
                chartData: initialChartData,
                activeMetric: initialMetric || 'revenue',

                init() {
                    this.$nextTick(() => {
                        this.renderChart();
                    });

                    // Handle Livewire event when period or data changes
                    window.addEventListener('chart-data-updated', (event) => {
                        this.chartData = event.detail.chartData;
                        this.renderChart();
                    });

                    // Handle metric toggle event
                    window.addEventListener('chart-metric-updated', (event) => {
                        this.activeMetric = event.detail.metric;
                        this.renderChart();
                    });
                },

                switchMetric(metric) {
                    this.activeMetric = metric;
                    this.renderChart();
                },

                renderChart() {
                    const canvas = this.$refs.chartCanvas;
                    if (!canvas) return;

                    const ctx = canvas.getContext('2d');
                    if (!ctx) return;

                    if (typeof Chart === 'undefined') {
                        setTimeout(() => this.renderChart(), 150);
                        return;
                    }

                    if (this.chart) {
                        this.chart.destroy();
                    }

                    const isDark = document.documentElement.classList.contains('dark') || 
                                   document.body.classList.contains('dark') ||
                                   localStorage.getItem('darkMode') === 'true';

                    const textColor = isDark ? '#9ca3af' : '#6b7280';
                    const gridColor = isDark ? 'rgba(75, 85, 99, 0.25)' : 'rgba(229, 231, 235, 0.8)';

                    const isRevenue = this.activeMetric === 'revenue';
                    const labels = this.chartData?.labels || [];
                    const dataPoints = isRevenue ? (this.chartData?.revenue || []) : (this.chartData?.orders || []);

                    // Create gradient fill
                    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                    if (isRevenue) {
                        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.35)');
                        gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
                    } else {
                        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
                        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');
                    }

                    this.chart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: isRevenue ? 'Sales (PKR)' : 'Orders Count',
                                data: dataPoints,
                                borderColor: isRevenue ? '#6366f1' : '#3b82f6',
                                backgroundColor: gradient,
                                borderWidth: 2.5,
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: isRevenue ? '#6366f1' : '#3b82f6',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: labels.length > 30 ? 0 : 3.5,
                                pointHoverRadius: 6,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                intersect: false,
                                mode: 'index',
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: isDark ? '#1f2937' : '#ffffff',
                                    titleColor: isDark ? '#f3f4f6' : '#111827',
                                    bodyColor: isDark ? '#e5e7eb' : '#374151',
                                    borderColor: isDark ? '#374151' : '#e5e7eb',
                                    borderWidth: 1,
                                    padding: 10,
                                    boxPadding: 4,
                                    usePointStyle: true,
                                    callbacks: {
                                        label: function(context) {
                                            const val = context.raw || 0;
                                            return isRevenue 
                                                ? ' Revenue: Rs. ' + val.toLocaleString()
                                                : ' Orders: ' + val + (val === 1 ? ' order' : ' orders');
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false,
                                        drawBorder: false
                                    },
                                    ticks: {
                                        color: textColor,
                                        font: { size: 11 },
                                        maxRotation: 0,
                                        autoSkip: true,
                                        maxTicksLimit: 8
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: gridColor,
                                        drawBorder: false
                                    },
                                    ticks: {
                                        color: textColor,
                                        font: { size: 11 },
                                        callback: function(value) {
                                            if (isRevenue) {
                                                if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                                                if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                                                return 'Rs. ' + value;
                                            }
                                            return value;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            };
        }
    </script>
</div>
