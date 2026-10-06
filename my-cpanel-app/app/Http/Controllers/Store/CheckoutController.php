<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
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

        return view('store.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('store.shop');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'nullable|string|max:100',
            'payment_method' => 'required|in:cod,bank_transfer',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create or Get Customer
            $customer = Customer::firstOrCreate(
                ['email' => $request->email],
                [
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'whatsapp' => $request->whatsapp ?? $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'province' => $request->province ?? '',
                ]
            );

            // 2. Calculate Totals
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $shipping_cost = $subtotal > 5000 ? 0 : 250;
            $total = $subtotal + $shipping_cost;

            // 3. Create Order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id' => $customer->id,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping_cost,
                'total' => $total,
                'shipping_address' => $request->address,
                'shipping_city' => $request->city,
                'shipping_province' => $request->province ?? '',
                'notes' => $request->notes ?? '',
            ]);

            // 4. Create Order Items
            foreach ($cart as $cartId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'name' => $item['name'] . ($item['size'] ? ' - Size: '.$item['size'] : '') . ($item['color'] ? ' - Color: '.$item['color'] : ''),
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            DB::commit();

            // 5. Clear Cart
            session()->forget('cart');

            // 6. Send Email (Fire and forget style for local/production, might need queue in prod)
            try {
                Mail::to($customer->email)->send(new OrderCreated($order));
            } catch (\Exception $e) {
                // Log error but don't fail order
                \Log::error('Failed to send order email: ' . $e->getMessage());
            }

            return redirect()->route('store.checkout.success', ['order' => $order->order_number])->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $orderNumber = $request->query('order');
        if (!$orderNumber) {
            return redirect()->route('store.home');
        }

        $order = Order::where('order_number', $orderNumber)->first();
        if (!$order) {
            return redirect()->route('store.home');
        }

        return view('store.checkout-success', compact('order'));
    }
}
