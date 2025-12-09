<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartItems = Cart::with('product')->where(function($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $query->where('session_id', session()->getId());
            }
        })->get();
        
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('shop.cart', compact('cartItems', 'total'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        
        // Check if product already in cart
        $cartItem = Cart::where('product_id', $productId)
            ->where(function($query) {
                if (Auth::check()) {
                    $query->where('user_id', Auth::id());
                } else {
                    $query->where('session_id', session()->getId());
                }
            })->first();
            
        if ($cartItem) {
            // Update quantity
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            // Create new cart item
            $cartItem = new Cart();
            $cartItem->product_id = $productId;
            $cartItem->quantity = $quantity;
            
            if (Auth::check()) {
                $cartItem->user_id = Auth::id();
            } else {
                $cartItem->session_id = session()->getId();
            }
            
            $cartItem->save();
        }
        
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        // Check ownership
        if (Auth::check() && $cart->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        } elseif (!Auth::check() && $cart->session_id != session()->getId()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }
        
        $cart->quantity = $request->input('quantity');
        $cart->save();
        
        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        // Check ownership
        if (Auth::check() && $cart->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        } elseif (!Auth::check() && $cart->session_id != session()->getId()) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }
        
        $cart->delete();
        
        return redirect()->back()->with('success', 'Item removed from cart successfully!');
    }
}