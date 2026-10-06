<?php

use Livewire\Volt\Component;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public $dateRange = '30'; // days
    public $totalSales = 0;
    public $totalOrders = 0;
    public $averageOrderValue = 0;
    public $salesByDate = [];
    public $topProducts = [];

    public function mount()
    {
        $this->loadData();
    }

    public function updatedDateRange()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $startDate = Carbon::now()->subDays((int)$this->dateRange)->startOfDay();
        
        $orders = Order::where('created_at', '>=', $startDate)
                    ->where('status', '!=', 'cancelled');

        $this->totalOrders = (clone $orders)->count();
        $this->totalSales = (clone $orders)->sum('total');
        $this->averageOrderValue = $this->totalOrders > 0 ? $this->totalSales / $this->totalOrders : 0;

        // Group by Date for Chart/Table
        $this->salesByDate = (clone $orders)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as daily_total'), DB::raw('COUNT(*) as daily_orders'))
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get()
            ->toArray();
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Sales Reports</h2>
        
        <div class="flex items-center space-x-2">
            <label class="text-sm text-gray-600 dark:text-gray-400">Time Range:</label>
            <select wire:model.live="dateRange" class="rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="7">Last 7 Days</option>
                <option value="30">Last 30 Days</option>
                <option value="90">Last 90 Days</option>
                <option value="365">Last Year</option>
            </select>
        </div>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-t-4 border-indigo-500">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Total Revenue</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">Rs. {{ number_format($totalSales) }}</p>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-t-4 border-green-500">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Total Orders</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalOrders) }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-t-4 border-yellow-500">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Average Order Value</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">Rs. {{ number_format($averageOrderValue) }}</p>
        </div>
    </div>

    <!-- Sales Data Table -->
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Daily Breakdown</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Orders</th>
                        <th class="px-6 py-3 text-right">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($salesByDate as $data)
                        <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ \Carbon\Carbon::parse($data['date'])->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $data['daily_orders'] }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-900 dark:text-gray-200">
                                Rs. {{ number_format($data['daily_total']) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                No sales data found for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
