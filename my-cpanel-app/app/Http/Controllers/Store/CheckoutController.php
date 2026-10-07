<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\User;
use App\Mail\OrderCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('store.shop')->with('error', 'Your cart is empty');
        }

        $settings = [
            'cod_enabled' => Setting::get('cod_enabled', '1') == '1',
            'cod_instructions' => Setting::get('cod_instructions', 'Pay cash upon delivery at your doorstep.'),
            
            'jazzcash_enabled' => Setting::get('jazzcash_enabled', '1') == '1',
            'jazzcash_title' => Setting::get('jazzcash_title', 'Sara & Issac'),
            'jazzcash_number' => Setting::get('jazzcash_number', '03117263637'),
            'jazzcash_instructions' => Setting::get('jazzcash_instructions', 'Send payment to our JazzCash account and enter Transaction ID.'),
            
            'bank_enabled' => Setting::get('bank_enabled', '0') == '1',
            'bank_name' => Setting::get('bank_name', 'Meezan Bank'),
            'bank_account_title' => Setting::get('bank_account_title', 'Sara & Issac'),
            'bank_account_number' => Setting::get('bank_account_number', ''),
            'bank_iban' => Setting::get('bank_iban', ''),
            'bank_instructions' => Setting::get('bank_instructions', ''),
            
            'easypaisa_enabled' => Setting::get('easypaisa_enabled', '0') == '1',
            'easypaisa_title' => Setting::get('easypaisa_title', 'Sara & Issac'),
            'easypaisa_number' => Setting::get('easypaisa_number', '03117263637'),
            
            'shipping_cost' => (float) Setting::get('shipping_cost', 250),
            'free_shipping_enabled' => Setting::get('free_shipping_enabled', '1') == '1',
            'free_shipping_threshold' => (float) Setting::get('free_shipping_threshold', 5000),
            'delivery_timeframe' => Setting::get('delivery_timeframe', '3 - 5 Business Days'),
            
            'tax_enabled' => Setting::get('tax_enabled', '0') == '1',
            'tax_percentage' => (float) Setting::get('tax_percentage', 0),
        ];

        return view('store.checkout', compact('cart', 'settings'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            \Log::warning('Checkout submission attempted with empty cart session. Session ID: ' . session()->getId());
            return redirect()->route('store.shop')->with('error', 'Your cart was empty or expired. Please re-add your items.');
        }

        $codEnabled = Setting::get('cod_enabled', '1') == '1';
        $jazzEnabled = Setting::get('jazzcash_enabled', '1') == '1';
        $bankEnabled = Setting::get('bank_enabled', '0') == '1';
        $easyEnabled = Setting::get('easypaisa_enabled', '0') == '1';

        $allowedMethods = [];
        if ($codEnabled) $allowedMethods[] = 'cod';
        if ($jazzEnabled) $allowedMethods[] = 'jazzcash';
        if ($bankEnabled) $allowedMethods[] = 'bank_transfer';
        if ($easyEnabled) $allowedMethods[] = 'easypaisa';
        if (empty($allowedMethods)) $allowedMethods[] = 'cod';

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'nullable|string|max:100',
            'payment_method' => 'required|in:' . implode(',', $allowedMethods),
            'transaction_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create or Get Customer
            $customer = Customer::firstOrCreate(
                ['email' => $request->email],
                [
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'whatsapp' => $request->whatsapp ?: $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'province' => $request->province ?: '',
                ]
            );

            // 2. Calculate Totals
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $shippingCost = (float) Setting::get('shipping_cost', 250);
            $freeShipping = Setting::get('free_shipping_enabled', '1') == '1';
            $threshold = (float) Setting::get('free_shipping_threshold', 5000);

            if ($freeShipping && $subtotal >= $threshold) {
                $actualShipping = 0;
            } else {
                $actualShipping = $shippingCost;
            }

            $taxCost = 0;
            if (Setting::get('tax_enabled', '0') == '1') {
                $taxRate = (float) Setting::get('tax_percentage', 0);
                $taxCost = round(($subtotal * $taxRate) / 100);
            }

            $total = $subtotal + $actualShipping + $taxCost;

            // 3. Payment status
            $paymentStatus = match ($request->payment_method) {
                'cod' => 'pending',
                'jazzcash', 'easypaisa', 'bank_transfer' => 'pending_verification',
                default => 'pending',
            };

            // 4. Create Order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => $paymentStatus,
                'transaction_id' => $request->transaction_id ?: null,
                'subtotal' => $subtotal,
                'shipping_cost' => $actualShipping,
                'tax_amount' => $taxCost,
                'discount' => 0,
                'total' => $total,
                'shipping_address' => $request->address,
                'shipping_city' => $request->city,
                'shipping_province' => $request->province ?: '',
                'notes' => $request->notes ?: '',
            ]);

            // 5. Create Order Items
            foreach ($cart as $cartId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'name' => $item['name'] . (!empty($item['size']) ? ' - Size: '.$item['size'] : '') . (!empty($item['color']) ? ' - Color: '.$item['color'] : ''),
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            DB::commit();

            // Clear cart
            session()->forget('cart');

            // Ensure relations are loaded
            $order->load(['customer', 'items']);

            // Send confirmation email to customer and notification to store owner/admin
            try {
                if (config('mail.default') === 'log' || empty(config('mail.mailers.smtp.username'))) {
                    config([
                        'mail.default' => 'smtp',
                        'mail.mailers.smtp.host' => 'mail.designbymeenu.com',
                        'mail.mailers.smtp.port' => 465,
                        'mail.mailers.smtp.encryption' => 'ssl',
                        'mail.mailers.smtp.username' => 'info@designbymeenu.com',
                        'mail.mailers.smtp.password' => 'B*n&icMEQN7LJ7)M',
                        'mail.mailers.smtp.verify_peer' => false,
                        'mail.mailers.smtp.verify_peer_name' => false,
                        'mail.from.address' => 'info@designbymeenu.com',
                        'mail.from.name' => 'Sara & Issac',
                    ]);
                    app('mail.manager')->purge('smtp');
                }

                // 1. Send confirmation receipt to the Customer
                if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                    Mail::to($request->email)->send(new OrderCreated($order, false));
                }

                // 2. ALWAYS Send new order alert to the Store Admin (info@designbymeenu.com)
                $adminEmail = Setting::get('contact_email', 'info@designbymeenu.com') ?: 'info@designbymeenu.com';
                if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                    Mail::to($adminEmail)->send(new OrderCreated($order, true));
                }
            } catch (\Throwable $e) {
                \Log::error('Order email sending error: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            }

            // Store last placed order ID in session as an extra safety net
            session()->put('last_order_id', $order->id);

            // Generate success URL with query parameter (works universally on all cPanel Apache setups)
            $successUrl = url('/checkout/success?order=' . $order->id);
            return redirect($successUrl);

        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            \Log::error('Checkout store exception: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return back()->with('error', 'Unable to complete order. Please try again: ' . $e->getMessage())->withInput();
        }
    }

    public function success(Request $request, $order = null)
    {
        $orderId = $order 
            ?: $request->query('order') 
            ?: $request->order 
            ?: session()->get('last_order_id') 
            ?: \App\Models\Order::latest()->value('id');

        if (!$orderId) {
            return redirect()->route('store.shop');
        }

        $order = Order::with(['items', 'customer'])->findOrFail($orderId);
        return view('store.checkout-success', compact('order'));
    }
}
