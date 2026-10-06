<?php

use Livewire\Volt\Component;
use App\Models\Setting;

new class extends Component {
    public string $activeTab = 'general'; // general, payment, shipping, tax, social

    // General
    public string $site_title = '';
    public string $site_tagline = '';
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $contact_whatsapp = '';
    public string $store_address = '';
    public string $currency_symbol = 'Rs.';

    // Payment Methods
    public bool $cod_enabled = true;
    public string $cod_instructions = '';
    
    public bool $jazzcash_enabled = true;
    public string $jazzcash_title = '';
    public string $jazzcash_number = '';
    public string $jazzcash_instructions = '';

    public bool $bank_enabled = false;
    public string $bank_name = '';
    public string $bank_account_title = '';
    public string $bank_account_number = '';
    public string $bank_iban = '';
    public string $bank_instructions = '';

    public bool $easypaisa_enabled = false;
    public string $easypaisa_title = '';
    public string $easypaisa_number = '';
    public string $easypaisa_instructions = '';

    // Shipping
    public string $shipping_cost = '250';
    public bool $free_shipping_enabled = true;
    public string $free_shipping_threshold = '5000';
    public string $delivery_timeframe = '3 - 5 Business Days';

    // Tax
    public bool $tax_enabled = false;
    public string $tax_percentage = '0';

    // Social
    public string $instagram_url = '';
    public string $facebook_url = '';
    public string $tiktok_url = '';

    public function mount(): void
    {
        // General
        $this->site_title = Setting::get('site_title', 'Sara & Issac');
        $this->site_tagline = Setting::get('site_tagline', 'Luxury Pret & Couture');
        $this->contact_email = Setting::get('contact_email', 'info@saraandissac.com');
        $this->contact_phone = Setting::get('contact_phone', '+92 311 7263637');
        $this->contact_whatsapp = Setting::get('contact_whatsapp', '923117263637');
        $this->store_address = Setting::get('store_address', 'Lahore, Punjab, Pakistan');
        $this->currency_symbol = Setting::get('currency_symbol', 'Rs.');

        // Payments
        $this->cod_enabled = Setting::get('cod_enabled', '1') == '1';
        $this->cod_instructions = Setting::get('cod_instructions', 'Pay cash upon delivery at your doorstep across Pakistan.');

        $this->jazzcash_enabled = Setting::get('jazzcash_enabled', '1') == '1';
        $this->jazzcash_title = Setting::get('jazzcash_title', 'Sara & Issac');
        $this->jazzcash_number = Setting::get('jazzcash_number', '03117263637');
        $this->jazzcash_instructions = Setting::get('jazzcash_instructions', 'Send payment to our JazzCash account and send payment receipt on WhatsApp.');

        $this->bank_enabled = Setting::get('bank_enabled', '0') == '1';
        $this->bank_name = Setting::get('bank_name', 'Meezan Bank');
        $this->bank_account_title = Setting::get('bank_account_title', 'Sara & Issac');
        $this->bank_account_number = Setting::get('bank_account_number', '');
        $this->bank_iban = Setting::get('bank_iban', '');
        $this->bank_instructions = Setting::get('bank_instructions', 'Transfer payment to company bank account and share slip on WhatsApp.');

        $this->easypaisa_enabled = Setting::get('easypaisa_enabled', '0') == '1';
        $this->easypaisa_title = Setting::get('easypaisa_title', 'Sara & Issac');
        $this->easypaisa_number = Setting::get('easypaisa_number', '03117263637');
        $this->easypaisa_instructions = Setting::get('easypaisa_instructions', 'Send payment to our EasyPaisa account.');

        // Shipping
        $this->shipping_cost = Setting::get('shipping_cost', '250');
        $this->free_shipping_enabled = Setting::get('free_shipping_enabled', '1') == '1';
        $this->free_shipping_threshold = Setting::get('free_shipping_threshold', '5000');
        $this->delivery_timeframe = Setting::get('delivery_timeframe', '3 - 5 Business Days');

        // Tax
        $this->tax_enabled = Setting::get('tax_enabled', '0') == '1';
        $this->tax_percentage = Setting::get('tax_percentage', '0');

        // Social
        $this->instagram_url = Setting::get('instagram_url', 'https://instagram.com');
        $this->facebook_url = Setting::get('facebook_url', 'https://facebook.com');
        $this->tiktok_url = Setting::get('tiktok_url', 'https://tiktok.com');
    }

    public function save(): void
    {
        // General
        Setting::set('site_title', $this->site_title, 'general');
        Setting::set('site_tagline', $this->site_tagline, 'general');
        Setting::set('contact_email', $this->contact_email, 'general');
        Setting::set('contact_phone', $this->contact_phone, 'general');
        Setting::set('contact_whatsapp', $this->contact_whatsapp, 'general');
        Setting::set('store_address', $this->store_address, 'general');
        Setting::set('currency_symbol', $this->currency_symbol, 'general');

        // Payment
        Setting::set('cod_enabled', $this->cod_enabled ? '1' : '0', 'payment');
        Setting::set('cod_instructions', $this->cod_instructions, 'payment');

        Setting::set('jazzcash_enabled', $this->jazzcash_enabled ? '1' : '0', 'payment');
        Setting::set('jazzcash_title', $this->jazzcash_title, 'payment');
        Setting::set('jazzcash_number', $this->jazzcash_number, 'payment');
        Setting::set('jazzcash_instructions', $this->jazzcash_instructions, 'payment');

        Setting::set('bank_enabled', $this->bank_enabled ? '1' : '0', 'payment');
        Setting::set('bank_name', $this->bank_name, 'payment');
        Setting::set('bank_account_title', $this->bank_account_title, 'payment');
        Setting::set('bank_account_number', $this->bank_account_number, 'payment');
        Setting::set('bank_iban', $this->bank_iban, 'payment');
        Setting::set('bank_instructions', $this->bank_instructions, 'payment');

        Setting::set('easypaisa_enabled', $this->easypaisa_enabled ? '1' : '0', 'payment');
        Setting::set('easypaisa_title', $this->easypaisa_title, 'payment');
        Setting::set('easypaisa_number', $this->easypaisa_number, 'payment');
        Setting::set('easypaisa_instructions', $this->easypaisa_instructions, 'payment');

        // Shipping
        Setting::set('shipping_cost', $this->shipping_cost, 'shipping');
        Setting::set('free_shipping_enabled', $this->free_shipping_enabled ? '1' : '0', 'shipping');
        Setting::set('free_shipping_threshold', $this->free_shipping_threshold, 'shipping');
        Setting::set('delivery_timeframe', $this->delivery_timeframe, 'shipping');

        // Tax
        Setting::set('tax_enabled', $this->tax_enabled ? '1' : '0', 'tax');
        Setting::set('tax_percentage', $this->tax_percentage, 'tax');

        // Social
        Setting::set('instagram_url', $this->instagram_url, 'social');
        Setting::set('facebook_url', $this->facebook_url, 'social');
        Setting::set('tiktok_url', $this->tiktok_url, 'social');

        session()->flash('success', 'Store settings updated successfully!');
    }
};
?>

<div class="space-y-6 max-w-6xl pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Store Settings</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Configure your store identity, active payment gateways, shipping rules, and tax settings.</p>
        </div>
        <button wire:click="save" type="button" class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition hover:shadow">
            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Save Changes
        </button>
    </div>

    @if (session()->has('success'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-emerald-800 dark:text-emerald-300 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <span class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold">Changes are now live on storefront!</span>
        </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-700 pb-2">
        <button type="button" wire:click="$set('activeTab', 'general')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'general' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            🏪 General Storefront
        </button>
        <button type="button" wire:click="$set('activeTab', 'payment')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'payment' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            💳 Payment Methods
        </button>
        <button type="button" wire:click="$set('activeTab', 'shipping')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'shipping' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            🚚 Shipping & Delivery
        </button>
        <button type="button" wire:click="$set('activeTab', 'tax')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'tax' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            🧾 Tax & GST
        </button>
        <button type="button" wire:click="$set('activeTab', 'social')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'social' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            🌐 Social Links
        </button>
    </div>

    <!-- TAB 1: General Settings -->
    @if ($activeTab === 'general')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                General Store Identity & Contact
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Store / Brand Name</label>
                    <input type="text" wire:model="site_title" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tagline / Slogan</label>
                    <input type="text" wire:model="site_tagline" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Contact Email Address</label>
                    <input type="email" wire:model="contact_email" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Contact Phone Number (For Calls & SMS)</label>
                    <input type="text" wire:model="contact_phone" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Official WhatsApp Number (With Country Code, e.g. 923117263637)</label>
                    <input type="text" wire:model="contact_whatsapp" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">This number receives customer inquiries and order updates directly via WhatsApp.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Currency Symbol</label>
                    <input type="text" wire:model="currency_symbol" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Physical Store / Studio Address</label>
                    <textarea wire:model="store_address" rows="2" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 2: Payment Methods -->
    @if ($activeTab === 'payment')
        <div class="space-y-6">
            <!-- 1. Cash on Delivery (COD) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600">
                            💵
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Cash on Delivery (COD)</h3>
                            <p class="text-xs text-gray-500">Allow customers to pay upon receiving package at their door.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="cod_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>
                @if($cod_enabled)
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Customer Checkout Instructions</label>
                        <input type="text" wire:model="cod_instructions" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                    </div>
                @endif
            </div>

            <!-- 2. JazzCash -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600">
                            📱
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">JazzCash Mobile Account</h3>
                            <p class="text-xs text-gray-500">Accept direct mobile wallet payments with automated proof requests.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="jazzcash_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>
                @if($jazzcash_enabled)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">JazzCash Account Title</label>
                            <input type="text" wire:model="jazzcash_title" placeholder="Sara & Issac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">JazzCash Mobile Number</label>
                            <input type="text" wire:model="jazzcash_number" placeholder="03117263637" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Payment Instructions shown to Customer</label>
                            <textarea wire:model="jazzcash_instructions" rows="2" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"></textarea>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 3. Direct Bank Transfer (Disabled by default, toggleable anytime) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600">
                            🏦
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Direct Bank Transfer</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $bank_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $bank_enabled ? 'Active' : 'Disabled' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">Allow customers to transfer to your company bank account via IBAN or Account Number.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="bank_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>
                @if($bank_enabled)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Bank Name</label>
                            <input type="text" wire:model="bank_name" placeholder="Meezan Bank, HBL, Alfalah..." class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Account Title</label>
                            <input type="text" wire:model="bank_account_title" placeholder="Sara & Issac Pvt Ltd" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Account Number</label>
                            <input type="text" wire:model="bank_account_number" placeholder="0101010101" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">IBAN (International / Raast)</label>
                            <input type="text" wire:model="bank_iban" placeholder="PK00MEZN0000000000000000" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Bank Transfer Instructions</label>
                            <textarea wire:model="bank_instructions" rows="2" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"></textarea>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 4. EasyPaisa (Future option) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-green-50 dark:bg-green-950/40 text-green-600">
                            💳
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">EasyPaisa Mobile Account</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $easypaisa_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $easypaisa_enabled ? 'Active' : 'Disabled' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">Enable EasyPaisa wallet payments on checkout.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="easypaisa_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>
                @if($easypaisa_enabled)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">EasyPaisa Account Title</label>
                            <input type="text" wire:model="easypaisa_title" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">EasyPaisa Account Number</label>
                            <input type="text" wire:model="easypaisa_number" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 3: Shipping & Delivery -->
    @if ($activeTab === 'shipping')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                Shipping Rules & Courier Timelines
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Standard Flat Shipping Fee (PKR)</label>
                    <input type="number" wire:model="shipping_cost" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">Default nationwide courier delivery fee per order.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Estimated Delivery Timeframe Text</label>
                    <input type="text" wire:model="delivery_timeframe" placeholder="3 - 5 Business Days" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">Displayed in checkout order summary and product pages.</p>
                </div>

                <div class="sm:col-span-2 p-4 rounded-xl bg-gray-50 dark:bg-gray-700/30 border border-gray-200/60 dark:border-gray-600/50 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Free Shipping Incentive</h3>
                            <p class="text-xs text-gray-500">Automatically waive shipping fee when cart subtotal reaches threshold.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="free_shipping_enabled" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    @if($free_shipping_enabled)
                        <div class="w-full sm:w-1/2">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Minimum Order Amount for Free Shipping (PKR)</label>
                            <input type="number" wire:model="free_shipping_threshold" placeholder="5000" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="text-[11px] text-gray-400 mt-1">Orders with total equal to or greater than this will get Rs. 0 delivery.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 4: Tax Settings -->
    @if ($activeTab === 'tax')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                Sales Tax & GST Configuration
            </h2>

            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 dark:bg-gray-700/30 border border-gray-200/60 dark:border-gray-600/50">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Enable Sales Tax / GST Calculation</h3>
                        <p class="text-xs text-gray-500">When enabled, tax is automatically added as a line item on customer checkouts.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="tax_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>

                @if($tax_enabled)
                    <div class="w-full sm:w-1/2">
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tax Percentage (%)</label>
                        <input type="number" step="0.1" wire:model="tax_percentage" placeholder="17" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="text-[11px] text-gray-400 mt-1">Calculated as a percentage of the products subtotal.</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 5: Social Media Links -->
    @if ($activeTab === 'social')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                Social Media Profiles
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Instagram URL</label>
                    <input type="url" wire:model="instagram_url" placeholder="https://www.instagram.com/saraandissac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Facebook URL</label>
                    <input type="url" wire:model="facebook_url" placeholder="https://www.facebook.com/saraandissac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">TikTok URL</label>
                    <input type="url" wire:model="tiktok_url" placeholder="https://www.tiktok.com/@saraandissac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                </div>
            </div>
        </div>
    @endif

    <!-- Save Button Dock -->
    <div class="flex justify-end pt-4">
        <button wire:click="save" type="button" class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-md transition hover:shadow-lg">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Save All Settings
        </button>
    </div>
</div>
