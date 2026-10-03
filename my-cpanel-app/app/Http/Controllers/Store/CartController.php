<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('store.cart', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $cart = session()->get('cart', []);

        // Create a unique id for the cart item based on product id and attributes
        $cartId = $product->id . '-' . ($request->size ?? 'none') . '-' . ($request->color ?? 'none');

        if(isset($cart[$cartId])) {
            $cart[$cartId]['quantity'] += $request->qty;
        } else {
            $cart[$cartId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'quantity' => $request->qty,
                'price' => $product->sale_price ?: $product->price,
                'image' => $product->getFirstMediaUrl('images') ?: '/images/placeholder.jpg',
                'size' => $request->size,
                'color' => $request->color,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                $cart[$request->id]['quantity'] = $request->quantity;
                session()->put('cart', $cart);
            }
            return response()->json(['success' => true]);
        }
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return response()->json(['success' => true]);
        }
    }
}
