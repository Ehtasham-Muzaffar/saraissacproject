<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;
use App\Services\WhatsAppService;
use App\Jobs\SendWhatsAppMessageJob;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public Order $order;
    public $transaction_id;
    public $sender_name;
    public $sender_number;
    public $paid_amount;
    public $screenshot;
    
    public function mount(Order $order)
    {
        $this->order = $order;
        $this->transaction_id = $order->transaction_id;
        $this->sender_name = $order->sender_name;
        $this->sender_number = $order->sender_number;
        $this->paid_amount = $order->paid_amount;
    }

    public function verifyPayment()
    {
        $this->validate([
            'transaction_id' => 'required|string',
            'sender_name' => 'required|string',
            'sender_number' => 'required|string',
            'paid_amount' => 'required|numeric',
            'screenshot' => 'nullable|image|max:5120',
        ]);

        if ($this->screenshot && !is_string($this->screenshot)) {
            $path = $this->screenshot->store('screenshots', 'public');
            $this->order->screenshot = $path;
        }

        $this->order->update([
            'transaction_id' => $this->transaction_id,
            'sender_name' => $this->sender_name,
            'sender_number' => $this->sender_number,
            'paid_amount' => $this->paid_amount,
            'payment_status' => PaymentStatus::VERIFIED->value,
            'status' => OrderStatus::CONFIRMED->value,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        activity()
            ->performedOn($this->order)
            ->causedBy(auth()->user())
            ->log('Payment verified and order confirmed.');

        $msg = "Dear {$this->order->customer->name}, your payment of Rs.{$this->paid_amount} for Order #{$this->order->order_number} has been verified. We are now processing your order.";
        SendWhatsAppMessageJob::dispatch($this->order->customer->phone, $msg);

        $this->dispatch('payment-verified');
    }

    public function getWaLink($type)
    {
        $phone = $this->order->customer->phone;
        
        if ($type === 'reject') {
            $msg = "Dear {$this->order->customer->name}, your payment for Order #{$this->order->order_number} could not be verified. Please check the details provided.";
        } else {
            $msg = "Dear {$this->order->customer->name}, we need a clear screenshot of your payment for Order #{$this->order->order_number} to proceed with verification.";
        }

        return WhatsAppService::generateWaLink($phone, $msg);
    }

    public function rejectPayment()
    {
        $this->order->update([
            'payment_status' => PaymentStatus::REJECTED->value,
        ]);
        
        activity()
            ->performedOn($this->order)
            ->causedBy(auth()->user())
            ->log('Payment rejected.');

        $this->dispatch('payment-rejected');
    }
};
?>
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-t-4 border-indigo-500">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4 flex justify-between items-center">
        Payment Verification
        @if($order->payment_status === 'pending_verification')
            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Pending Verification</span>
        @elseif($order->payment_status === 'verified')
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Verified</span>
        @elseif($order->payment_status === 'rejected')
            <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Rejected</span>
        @endif
    </h3>

    @if($order->payment_status !== 'verified')
        <form wire:submit="verifyPayment" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Transaction ID</label>
                    <input type="text" wire:model="transaction_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Amount Paid (Rs)</label>
                    <input type="number" step="0.01" wire:model="paid_amount" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sender Name</label>
                    <input type="text" wire:model="sender_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sender Number</label>
                    <input type="text" wire:model="sender_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Screenshot</label>
                <input type="file" wire:model="screenshot" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:text-gray-300">
                @if ($screenshot && !is_string($screenshot))
                    <img src="{{ $screenshot->temporaryUrl() }}" class="mt-2 h-32 object-cover rounded">
                @elseif($order->screenshot)
                    <img src="{{ Storage::url($order->screenshot) }}" class="mt-2 h-32 object-cover rounded">
                @endif
            </div>

            <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-200 dark:border-gray-700 mt-6">
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Verify & Start Processing
                </button>
                
                <button type="button" wire:click="rejectPayment" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Reject Payment
                </button>

                <a href="{{ $this->getWaLink('screenshot') }}" target="_blank" class="inline-flex items-center justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-green-800 bg-green-100 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.029 18.88c-1.161 0-2.305-.292-3.318-.844l-3.677.964.984-3.595c-.607-1.052-.927-2.246-.926-3.468.001-5.824 4.74-10.563 10.573-10.564 5.824 0 10.564 4.741 10.564 10.564 0 5.824-4.74 10.564-10.564 10.564z"/></svg>
                    Request New Screenshot
                </a>
            </div>
        </form>
    @else
        <div class="bg-green-50 dark:bg-green-900/30 p-4 rounded-md">
            <p class="text-green-700 dark:text-green-400 font-medium">Payment was successfully verified on {{ $order->verified_at->format('M d, Y h:i A') }}</p>
            <div class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                <p><strong>Transaction ID:</strong> {{ $order->transaction_id }}</p>
                <p><strong>Sender:</strong> {{ $order->sender_name }} ({{ $order->sender_number }})</p>
                <p><strong>Amount Verified:</strong> Rs. {{ number_format($order->paid_amount, 2) }}</p>
            </div>
            @if($order->screenshot)
                <div class="mt-4">
                    <p class="text-sm font-medium mb-1 dark:text-gray-300">Attached Screenshot:</p>
                    <a href="{{ Storage::url($order->screenshot) }}" target="_blank">
                        <img src="{{ Storage::url($order->screenshot) }}" class="h-48 object-contain rounded border border-gray-200 dark:border-gray-700">
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
