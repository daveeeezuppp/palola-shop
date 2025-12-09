<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('orderItems.product')->where('user_id', Auth::id())->latest()->get();
        return view('shop.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get cart items
        $cartItems = Cart::with('product')->where(function($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $query->where('session_id', session()->getId());
            }
        })->get();
        
        if ($cartItems->count() == 0) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }
        
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        return view('shop.checkout', compact('cartItems', 'total'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'shipping_address' => 'required|string|max:255',
            'billing_address' => 'nullable|string|max:255',
            'payment_method' => 'required|string|in:cash_on_delivery,paypal,stripe',
        ]);
        
        // Get cart items
        $cartItems = Cart::with('product')->where(function($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $query->where('session_id', session()->getId());
            }
        })->get();
        
        if ($cartItems->count() == 0) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }
        
        // Calculate total
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        
        // Handle PayPal payment
        if ($request->payment_method === 'paypal') {
            try {
                $paypalService = new PayPalService();
                
                // Prepare customer information for PayPal
                $customerInfo = [
                    'name' => $request->input('name'),
                    'email' => $request->input('email'),
                    'shipping_address' => $request->input('shipping_address')
                ];
                
                $response = $paypalService->createOrder($total, 'USD', $customerInfo);
                
                // Save order with pending status
                $order = new Order();
                $order->user_id = Auth::id();
                $order->status = 'pending';
                $order->total_amount = $total;
                $order->name = $request->input('name');
                $order->email = $request->input('email');
                $order->phone = $request->input('phone');
                $order->shipping_address = $request->input('shipping_address');
                $order->billing_address = $request->input('billing_address') ?? $request->input('shipping_address');
                $order->payment_method = $request->input('payment_method');
                $order->payment_status = 'pending';
                $order->save();
                
                // Create order items
                foreach ($cartItems as $item) {
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->product_id = $item->product_id;
                    $orderItem->quantity = $item->quantity;
                    $orderItem->price = $item->product->price;
                    $orderItem->total = $item->product->price * $item->quantity;
                    $orderItem->save();
                }
                
                // Save PayPal order ID in session
                session(['paypal_order_id' => $response->result->id]);
                session(['order_id' => $order->id]);
                
                // Redirect to PayPal
                return redirect($response->result->links[1]->href);
            } catch (\Exception $e) {
                return redirect()->route('checkout')->with('error', 'Failed to process PayPal payment. Please try again.');
            }
        }
        
        // Create order for other payment methods
        $order = new Order();
        $order->user_id = Auth::id();
        $order->status = 'pending';
        $order->total_amount = $total;
        $order->name = $request->input('name');
        $order->email = $request->input('email');
        $order->phone = $request->input('phone');
        $order->shipping_address = $request->input('shipping_address');
        $order->billing_address = $request->input('billing_address') ?? $request->input('shipping_address');
        $order->payment_method = $request->input('payment_method');
        $order->payment_status = ($request->input('payment_method') === 'cash_on_delivery') ? 'pending' : 'paid';
        $order->save();
        
        // Create order items
        foreach ($cartItems as $item) {
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item->product_id;
            $orderItem->quantity = $item->quantity;
            $orderItem->price = $item->product->price;
            $orderItem->total = $item->product->price * $item->quantity;
            $orderItem->save();
            
            // Reduce product stock
            $item->product->decrement('stock', $item->quantity);
        }
        
        // Clear cart
        Cart::where(function($query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());
            } else {
                $query->where('session_id', session()->getId());
            }
        })->delete();
        
        return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if (Auth::check() && $order->user_id != Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        // Check if this is coming from a successful payment
        $paymentSuccess = session('success') && str_contains(session('success'), 'Payment completed successfully');
        
        return view('shop.orders.show', compact('order', 'paymentSuccess'));
    }
    
    /**
     * Display the payment success page
     */
    public function paymentSuccess(Order $order)
    {
        // Ensure the order belongs to the authenticated user
        if (Auth::check() && $order->user_id != Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        return view('shop.payment-success', compact('order'));
    }

    /**
     * Handle PayPal return URL
     */
    public function paypalReturn(Request $request)
    {
        $orderId = session('order_id');
        $paypalOrderId = session('paypal_order_id');
        
        if (!$orderId || !$paypalOrderId) {
            return redirect()->route('checkout')->with('error', 'Invalid payment session.');
        }
        
        try {
            // Capture the PayPal order
            $paypalService = new PayPalService();
            $response = $paypalService->captureOrder($paypalOrderId);
            
            if ($response->statusCode == 201 && $response->result->status == 'COMPLETED') {
                // Update order status
                $order = Order::find($orderId);
                $order->payment_status = 'paid';
                $order->status = 'processing';
                $order->save();
                
                // Update product stock
                $orderItems = OrderItem::where('order_id', $orderId)->get();
                foreach ($orderItems as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->decrement('stock', $item->quantity);
                    }
                }
                
                // Clear cart
                Cart::where(function($query) {
                    if (Auth::check()) {
                        $query->where('user_id', Auth::id());
                    } else {
                        $query->where('session_id', session()->getId());
                    }
                })->delete();
                
                // Clear session data
                session()->forget(['paypal_order_id', 'order_id']);
                
                return redirect()->route('payment.success', ['order' => $orderId])->with('success', 'Payment completed successfully!');
            } else {
                return redirect()->route('checkout')->with('error', 'Payment was not completed. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->route('checkout')->with('error', 'Failed to process PayPal payment. Please try again.');
        }
    }
    
    /**
     * Handle PayPal cancel URL
     */
    public function paypalCancel()
    {
        $orderId = session('order_id');
        
        if ($orderId) {
            // Delete the pending order
            Order::destroy($orderId);
        }
        
        // Clear session data
        session()->forget(['paypal_order_id', 'order_id']);
        
        return redirect()->route('checkout')->with('error', 'Payment was cancelled.');
    }
}