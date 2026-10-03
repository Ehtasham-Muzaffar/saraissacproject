<?php

use Livewire\Volt\Component;
use App\Models\Order;
use App\Models\Product;

new class extends Component {
    public $stats = [];
    public $recentOrders = [];
    public $lowStockProducts = [];
    public $chartData = [];

    public function mount()
    {
        $this->stats = [
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'orders' => Order::count(),
            'pending_verify' => Order::where('payment_status', 'pending_verification')->count(),
            'low_stock' => Product::where('stock', '<', 10)->count(),
        ];

        $this->recentOrders = Order::with('customer')->latest()->take(5)->get();
        
        $this->lowStockProducts = Product::where('stock', '<', 10)->orderBy('stock', 'asc')->take(5)->get();

        // Very basic chart data for the last 7 days
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartData['labels'][] = now()->subDays($i)->format('M d');
            $chartData['data'][] = Order::whereDate('created_at', $date)->where('status', '!=', 'cancelled')->sum('total');
        }
        $this->chartData = $chartData;
    }
};
?>
<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <!-- KPI Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-indigo-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 text-indigo-500 dark:bg-indigo-900/30">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</p>
                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">Rs. {{ number_format($stats['revenue']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-500 dark:bg-green-900/30">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Orders</p>
                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ number_format($stats['orders']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 dark:bg-yellow-900/30">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Pending Verify</p>
                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ number_format($stats['pending_verify']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-500 dark:bg-red-900/30">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Low Stock Items</p>
                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ number_format($stats['low_stock']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Sales Chart -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Sales Overview (Last 7 Days)</h3>
            <div class="relative h-72 w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Low Stock Alerts -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex justify-between">
                <span>Low Stock Alerts</span>
                <span class="text-sm text-red-500 bg-red-100 dark:bg-red-900/30 px-2 py-1 rounded">Urgent</span>
            </h3>
            <ul class="space-y-4">
                @forelse($lowStockProducts as $product)
                    <li class="flex justify-between items-center pb-2 border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">SKU: {{ $product->sku }}</p>
                        </div>
                        <span class="text-sm font-semibold text-red-500">{{ $product->stock }} left</span>
                    </li>
                @empty
                    <li class="text-sm text-gray-500">No low stock items.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Recent Orders</h3>
            <a href="{{ route('orders.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Order ID</th>
                        <th scope="col" class="px-6 py-3">Customer</th>
                        <th scope="col" class="px-6 py-3">Amount (PKR)</th>
                        <th scope="col" class="px-6 py-3">Payment</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white"><a href="{{ route('orders.show', $order->id) }}">#{{ $order->order_number }}</a></td>
                            <td class="px-6 py-4">{{ $order->customer->name }}</td>
                            <td class="px-6 py-4">{{ number_format($order->total) }}</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 rounded text-xs font-semibold {{ $order->payment_status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</span></td>
                            <td class="px-6 py-4"><span class="px-2 py-1 rounded text-xs font-semibold bg-indigo-100 text-indigo-800">{{ strtoupper($order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No recent orders.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js Setup -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            // Check for dark mode
            const isDark = document.documentElement.classList.contains('dark');
            Chart.defaults.color = isDark ? '#9ca3af' : '#6b7280';
            Chart.defaults.scale.grid.color = isDark ? '#374151' : '#e5e7eb';

            const chartLabels = {!! json_encode($chartData['labels'] ?? []) !!};
            const chartValues = {!! json_encode($chartData['data'] ?? []) !!};

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels.length ? chartLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'Sales (PKR)',
                        data: chartValues.length ? chartValues : [0, 0, 0, 0, 0, 0, 0],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</div>
