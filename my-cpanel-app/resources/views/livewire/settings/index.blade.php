<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;
use App\Models\SiteMedia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads;

    public string $activeTab = 'general'; // general, seo, payment, shipping, tax, social

    // General & Branding
    public string $site_title = '';
    public string $site_tagline = '';
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $contact_whatsapp = '';
    public string $store_address = '';
    public string $currency_symbol = 'Rs.';
    public string $site_favicon = '';
    public string $site_logo = '';
    public $new_favicon = null;
    public $new_logo = null;

    // Media Picker Modal
    public bool $showMediaPicker = false;
    public string $pickerTarget = ''; // 'logo' or 'favicon'
    public string $mediaSearch = '';
    public $modalUploads = [];

    // SEO / Meta (WordPress style)
    public string $meta_title = '';
    public string $meta_description = '';
    public string $meta_keywords = '';
    public string $google_analytics_id = '';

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
    public string $tax_name = 'Sales Tax / GST';

    // Social
    public string $instagram_url = '';
    public string $facebook_url = '';
    public string $tiktok_url = '';

    public function mount(): void
    {
        // General & Branding
        $this->site_title = Setting::get('site_title', 'Sara & Issac');
        $this->site_tagline = Setting::get('site_tagline', 'Luxury Pret & Couture');
        $this->contact_email = Setting::get('contact_email', 'info@designbymeenu.com');
        $this->contact_phone = Setting::get('contact_phone', '+92 311 7263637');
        $this->contact_whatsapp = Setting::get('contact_whatsapp', '923117263637');
        $this->store_address = Setting::get('store_address', 'Lahore, Punjab, Pakistan');
        $this->currency_symbol = Setting::get('currency_symbol', 'Rs.');
        $this->site_favicon = Setting::get('site_favicon', '/favicon.png');
        $this->site_logo = Setting::get('site_logo', '/images/meenu-logo.jpg');

        // SEO
        $this->meta_title = Setting::get('meta_title', 'Sara & Issac — Premium Pakistani Clothes & Handcrafted Jewelry');
        $this->meta_description = Setting::get('meta_description', 'Discover premium Pakistani clothing and exquisite handcrafted jewelry. Free shipping across Pakistan on orders above Rs. 5,000.');
        $this->meta_keywords = Setting::get('meta_keywords', 'Pakistani fashion, luxury clothes, jewelry Pakistan, premium clothing, Sara Issac, bridal jewelry');
        $this->google_analytics_id = Setting::get('google_analytics_id', '');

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
        $this->tax_name = Setting::get('tax_name', 'Sales Tax / GST');

        // Social
        $this->instagram_url = Setting::get('instagram_url', 'https://instagram.com');
        $this->facebook_url = Setting::get('facebook_url', 'https://facebook.com');
        $this->tiktok_url = Setting::get('tiktok_url', 'https://tiktok.com');
    }

    public function removeFavicon(): void
    {
        $this->site_favicon = '/favicon.png';
        $this->new_favicon = null;
        Setting::set('site_favicon', '/favicon.png', 'branding');
    }

    public function removeLogo(): void
    {
        $this->site_logo = '/images/meenu-logo.jpg';
        $this->new_logo = null;
        Setting::set('site_logo', '/images/meenu-logo.jpg', 'branding');
    }

    public function with(): array
    {
        $mediaQuery = SiteMedia::query();
        if (!empty($this->mediaSearch)) {
            $mediaQuery->where(function ($q) {
                $q->where('filename', 'like', '%' . $this->mediaSearch . '%')
                  ->orWhere('original_name', 'like', '%' . $this->mediaSearch . '%');
            });
        }

        return [
            'availableMedia' => $mediaQuery->latest()->get(),
        ];
    }

    public function openMediaPicker(string $target): void
    {
        SiteMedia::syncExistingPublicImages();
        $this->pickerTarget = $target;
        $this->showMediaPicker = true;
    }

    public function closeMediaPicker(): void
    {
        $this->showMediaPicker = false;
        $this->pickerTarget = '';
    }

    public function selectSettingMedia(string $url): void
    {
        if ($this->pickerTarget === 'logo') {
            $this->site_logo = $url;
            $this->new_logo = null;
            Setting::set('site_logo', $url, 'branding');
        } elseif ($this->pickerTarget === 'favicon') {
            $this->site_favicon = $url;
            $this->new_favicon = null;
            Setting::set('site_favicon', $url, 'branding');
        }

        $this->closeMediaPicker();
        session()->flash('message', ucfirst($this->pickerTarget) . ' updated successfully from Media Library.');
    }

    public function updatedModalUploads(): void
    {
        $this->validate([
            'modalUploads.*' => 'image|max:10240',
        ]);

        foreach ($this->modalUploads as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $safeName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . time() . '.' . $extension;

            $path = $file->storeAs('media', $safeName, 'public');
            $url = '/storage/' . $path;

            SiteMedia::create([
                'filename' => $safeName,
                'original_name' => $originalName,
                'url' => $url,
                'disk' => 'public',
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'folder' => 'branding',
            ]);

            $this->selectSettingMedia($url);
            break;
        }

        $this->modalUploads = [];
    }

    public function save(): void
    {
        $this->validate([
            'new_favicon' => 'nullable|image|max:2048',
            'new_logo' => 'nullable|image|max:5120',
            'site_title' => 'required|string|max:100',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'shipping_cost' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
        ]);

        if ($this->new_favicon) {
            $path = $this->new_favicon->store('branding', 'public');
            $this->site_favicon = Storage::url($path);
            $this->new_favicon = null;
        }

        if ($this->new_logo) {
            $path = $this->new_logo->store('branding', 'public');
            $this->site_logo = Storage::url($path);
            $this->new_logo = null;
        }

        // Branding
        Setting::set('site_favicon', $this->site_favicon, 'branding');
        Setting::set('site_logo', $this->site_logo, 'branding');

        // General
        Setting::set('site_title', $this->site_title, 'general');
        Setting::set('site_tagline', $this->site_tagline, 'general');
        Setting::set('contact_email', $this->contact_email, 'general');
        Setting::set('contact_phone', $this->contact_phone, 'general');
        Setting::set('contact_whatsapp', $this->contact_whatsapp, 'general');
        Setting::set('store_address', $this->store_address, 'general');
        Setting::set('currency_symbol', $this->currency_symbol, 'general');

        // SEO
        Setting::set('meta_title', $this->meta_title, 'seo');
        Setting::set('meta_description', $this->meta_description, 'seo');
        Setting::set('meta_keywords', $this->meta_keywords, 'seo');
        Setting::set('google_analytics_id', $this->google_analytics_id, 'seo');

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
        Setting::set('tax_name', $this->tax_name, 'tax');

        // Social
        Setting::set('instagram_url', $this->instagram_url, 'social');
        Setting::set('facebook_url', $this->facebook_url, 'social');
        Setting::set('tiktok_url', $this->tiktok_url, 'social');

        session()->flash('success', 'Store settings updated successfully and applied across your storefront!');
    }
};
?>

<div class="space-y-6 max-w-6xl pb-16">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Store Settings</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">WordPress-style centralized settings for branding, SEO, payments, shipping, and taxes.</p>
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
            <span class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold">Changes are live!</span>
        </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-gray-200 dark:border-gray-700 pb-2">
        <button type="button" wire:click="$set('activeTab', 'general')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'general' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            🏪 General & Branding
        </button>
        <button type="button" wire:click="$set('activeTab', 'seo')" 
                class="px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $activeTab === 'seo' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            🔍 SEO & Meta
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

    <!-- TAB 1: General & Branding -->
    @if ($activeTab === 'general')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3 flex items-center justify-between">
                <span>Store Identity & Media Branding</span>
                <span class="text-xs font-normal text-gray-400">Like WordPress General Settings</span>
            </h2>

            <!-- Favicon and Logo Uploader Strip -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-5 bg-gray-50 dark:bg-gray-700/30 rounded-2xl border border-gray-200/70 dark:border-gray-600/50">
                <!-- Favicon -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Site Favicon (Browser Tab Icon)</label>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-white border border-gray-200 dark:border-gray-600 flex items-center justify-center p-2 shadow-sm overflow-hidden flex-shrink-0">
                            @if ($new_favicon)
                                <img src="{{ $new_favicon->temporaryUrl() }}" class="w-full h-full object-contain">
                            @elseif ($site_favicon)
                                <img src="{{ $site_favicon }}" class="w-full h-full object-contain" onerror="this.src='/favicon.png'">
                            @else
                                <span class="text-xs text-gray-400">No icon</span>
                            @endif
                        </div>
                        <div class="flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" wire:click="openMediaPicker('favicon')" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition">
                                    🖼️ Choose from Media Library
                                </button>
                                <button type="button" wire:click="removeFavicon" class="text-[11px] text-red-500 hover:underline">Reset to default</button>
                            </div>
                            <div class="text-[11px] text-gray-400">Or direct upload:</div>
                            <input type="file" wire:model="new_favicon" accept="image/*" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-200">
                            <div wire:loading wire:target="new_favicon" class="text-[11px] text-indigo-600">Uploading preview...</div>
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-400">Recommended: Square PNG/ICO image (32x32px or 64x64px).</p>
                </div>

                <!-- Site Logo -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Header & Brand Logo</label>
                    <div class="flex items-center gap-4">
                        <div class="w-24 h-14 rounded-2xl bg-white border border-gray-200 dark:border-gray-600 flex items-center justify-center p-2 shadow-sm overflow-hidden flex-shrink-0">
                            @if ($new_logo)
                                <img src="{{ $new_logo->temporaryUrl() }}" class="w-full h-full object-contain">
                            @elseif ($site_logo)
                                <img src="{{ $site_logo }}" class="w-full h-full object-contain" onerror="this.src='/images/meenu-logo.jpg'">
                            @else
                                <span class="text-xs text-gray-400">No logo</span>
                            @endif
                        </div>
                        <div class="flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" wire:click="openMediaPicker('logo')" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition">
                                    🖼️ Choose from Media Library
                                </button>
                                <button type="button" wire:click="removeLogo" class="text-[11px] text-red-500 hover:underline">Reset to default</button>
                            </div>
                            <div class="text-[11px] text-gray-400">Or direct upload:</div>
                            <input type="file" wire:model="new_logo" accept="image/*" class="text-xs text-gray-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-200">
                            <div wire:loading wire:target="new_logo" class="text-[11px] text-indigo-600">Uploading preview...</div>
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-400">Appears in navbar, mobile menu, and order notifications.</p>
                </div>
            </div>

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
                    <p class="text-[11px] text-gray-400 mt-1">This number receives customer inquiries, checkout tracking, and quick chat clicks.</p>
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

    <!-- TAB 2: SEO & Meta Settings (WordPress Style) -->
    @if ($activeTab === 'seo')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3 flex items-center justify-between">
                <span>Search Engine Optimization (SEO) & Head Metadata</span>
                <span class="text-xs font-normal text-gray-400">Yoast / All in One SEO Style</span>
            </h2>

            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Meta Title (Page Title in Google & Social Sharing)</label>
                    <input type="text" wire:model="meta_title" placeholder="Sara & Issac — Premium Pakistani Clothes & Handcrafted Jewelry" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">Shown on search engine results and browser tabs.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Meta Description (Snippet in Search Results)</label>
                    <textarea wire:model="meta_description" rows="3" placeholder="Discover premium Pakistani clothing and exquisite handcrafted jewelry. Free shipping across Pakistan on orders above Rs. 5,000." class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    <p class="text-[11px] text-gray-400 mt-1">Recommended length: 140 - 160 characters for optimal Google snippet visibility.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Meta Keywords (Comma separated)</label>
                    <input type="text" wire:model="meta_keywords" placeholder="Pakistani fashion, luxury clothes, jewelry Pakistan, pret couture, Sara Issac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Google Analytics Measurement ID (Optional)</label>
                    <input type="text" wire:model="google_analytics_id" placeholder="G-XXXXXXXXXX" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">If provided, gtag.js tracking code is automatically injected into the storefront header.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 3: Payment Methods -->
    @if ($activeTab === 'payment')
        <div class="space-y-6">
            <div class="p-4 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800 text-blue-800 dark:text-blue-200 text-xs flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                <span>Active payment options appear immediately on the customer checkout page with their respective payment instructions and account numbers.</span>
            </div>

            <!-- 1. Cash on Delivery (COD) -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 text-lg">
                            💵
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Cash on Delivery (COD)</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $cod_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $cod_enabled ? 'Active' : 'Disabled' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">Allow customers to pay cash upon receiving package at their door across Pakistan.</p>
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
                        <span class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 text-lg">
                            📱
                        </span>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-gray-900 dark:text-white">JazzCash Mobile Account</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $jazzcash_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $jazzcash_enabled ? 'Active' : 'Disabled' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">Accept direct mobile wallet payments with optional Transaction ID verification.</p>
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

            <!-- 3. Direct Bank Transfer -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 text-lg">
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

            <!-- 4. EasyPaisa -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 rounded-xl bg-green-50 dark:bg-green-950/40 text-green-600 text-lg">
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
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Payment Instructions shown to Customer</label>
                            <textarea wire:model="easypaisa_instructions" rows="2" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"></textarea>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 4: Shipping & Delivery -->
    @if ($activeTab === 'shipping')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                Shipping Rates & Delivery Configuration
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Standard Flat Shipping Fee (PKR)</label>
                    <input type="number" wire:model="shipping_cost" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">Default nationwide courier delivery fee added to checkout order summary.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Estimated Delivery Timeframe</label>
                    <input type="text" wire:model="delivery_timeframe" placeholder="3 - 5 Business Days" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <p class="text-[11px] text-gray-400 mt-1">Displayed on checkout page and order receipts.</p>
                </div>

                <div class="sm:col-span-2 p-5 rounded-xl bg-gray-50 dark:bg-gray-700/30 border border-gray-200/60 dark:border-gray-600/50 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Free Nationwide Shipping Incentive</h3>
                            <p class="text-xs text-gray-500">Automatically waive delivery charges when the cart subtotal meets or exceeds the threshold.</p>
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
                            <p class="text-[11px] text-gray-400 mt-1">Customer qualifies for 100% free delivery when cart reaches this subtotal.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- TAB 5: Tax & GST -->
    @if ($activeTab === 'tax')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                Sales Tax & GST Configuration
            </h2>

            <div class="space-y-4">
                <div class="flex items-center justify-between p-5 rounded-xl bg-gray-50 dark:bg-gray-700/30 border border-gray-200/60 dark:border-gray-600/50">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">Enable Sales Tax / GST Calculation</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $tax_enabled ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $tax_enabled ? 'Enabled' : 'Disabled (Tax Free)' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">When enabled, tax is automatically calculated as a line item on customer checkouts and stored on orders. When disabled, no tax is charged or shown.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="tax_enabled" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>

                @if($tax_enabled)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 bg-amber-50/50 dark:bg-gray-700/40 rounded-xl border border-amber-200/60 dark:border-gray-600">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tax Label / Name (Shown to Customers)</label>
                            <input type="text" wire:model="tax_name" placeholder="Sales Tax / GST" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tax Percentage (%)</label>
                            <input type="number" step="0.1" wire:model="tax_percentage" placeholder="17" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="text-[11px] text-gray-400 mt-1">Calculated as: (Subtotal &times; {{ $tax_percentage ?: '0' }}%) / 100.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- TAB 6: Social Media Links -->
    @if ($activeTab === 'social')
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6 space-y-6">
            <h2 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-3">
                Social Media Profiles & Channels
            </h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Instagram URL</label>
                    <input type="url" wire:model="instagram_url" placeholder="https://instagram.com/saraandissac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Facebook URL</label>
                    <input type="url" wire:model="facebook_url" placeholder="https://facebook.com/saraandissac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">TikTok URL</label>
                    <input type="url" wire:model="tiktok_url" placeholder="https://tiktok.com/@saraandissac" class="w-full rounded-xl border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm">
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

    <!-- Media Picker Modal -->
    @if($showMediaPicker)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <span>🖼️ Select {{ ucfirst($pickerTarget) }} from Media Library</span>
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">Pick an existing asset or drop/upload a new one directly into your library.</p>
                    </div>
                    <button type="button" wire:click="closeMediaPicker" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xl font-bold p-1">
                        &times;
                    </button>
                </div>

                {{-- Live Search & Drag-Drop Dropzone --}}
                <div class="px-5 py-3 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 space-y-2.5">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="mediaSearch" placeholder="Filter existing library images by title or filename..."
                               class="w-full text-xs rounded-xl border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white pl-9 pr-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 1114 0z"/>
                        </svg>
                    </div>

                    {{-- Drag & Drop / Upload from folder dropzone --}}
                    <label class="cursor-pointer border-2 border-dashed border-indigo-300 dark:border-indigo-700/60 hover:border-indigo-500 rounded-xl p-3 flex items-center justify-center gap-3 bg-white dark:bg-gray-800/80 transition-all hover:bg-indigo-50/30 group">
                        <div class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-950 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 block">
                                Image not here? <span class="text-indigo-600 dark:text-indigo-400 underline font-bold">Upload from Folder</span> or drag & drop here
                            </span>
                            <span class="text-[10px] text-gray-400 block">Saves permanently to server library & auto-selects for {{ $pickerTarget }}.</span>
                        </div>
                        <input type="file" wire:model="modalUploads" accept="image/*" class="hidden">
                    </label>

                    <div wire:loading wire:target="modalUploads" class="text-xs text-indigo-600 font-semibold flex items-center gap-2">
                        <svg class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        Uploading photo to server & setting {{ $pickerTarget }}...
                    </div>
                </div>

                <div class="p-5 overflow-y-auto flex-1">
                    @if($availableMedia->isEmpty())
                        <div class="py-12 text-center text-gray-400">
                            <p class="text-sm">No images currently in Media Library.</p>
                            <span class="text-xs text-indigo-600">Use the dropzone above to upload your first image.</span>
                        </div>
                    @else
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                            @foreach($availableMedia as $mediaItem)
                                @php
                                    $isSelected = ($pickerTarget === 'logo' && $site_logo === $mediaItem->url) || ($pickerTarget === 'favicon' && $site_favicon === $mediaItem->url);
                                @endphp
                                <div wire:click="selectSettingMedia('{{ $mediaItem->url }}')"
                                     class="relative group rounded-xl overflow-hidden border-2 cursor-pointer aspect-square transition-all {{ $isSelected ? 'border-indigo-600 ring-2 ring-indigo-500 ring-offset-2' : 'border-gray-200 dark:border-gray-700 hover:border-gray-400' }}">
                                    <img src="{{ $mediaItem->url }}" class="w-full h-full object-contain p-1 bg-white dark:bg-gray-900">
                                    @if($isSelected)
                                        <div class="absolute inset-0 bg-indigo-600/30 flex items-center justify-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs font-bold shadow">✓</span>
                                        </div>
                                    @endif
                                    <div class="absolute bottom-0 inset-x-0 p-1 bg-black/60 text-white text-[9px] truncate">
                                        {{ $mediaItem->original_name ?? $mediaItem->filename }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-4 bg-gray-50 dark:bg-gray-900 border-t border-gray-100 dark:border-gray-700 flex items-center justify-end">
                    <button type="button" wire:click="closeMediaPicker" class="px-5 py-2 rounded-xl text-xs font-bold text-gray-700 dark:text-gray-200 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
