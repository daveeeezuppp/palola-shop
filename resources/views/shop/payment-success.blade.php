@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow overflow-hidden p-6 text-center">
        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center">
                <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-600 mb-6">Thank you for your purchase. Your payment has been processed successfully.</p>
        
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Order #{{ $order->id }}</h3>
            <p class="text-gray-600">Total Amount: <span class="font-semibold">${{ number_format($order->total_amount, 2) }}</span></p>
            <p class="text-gray-600">Payment Method: <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span></p>
        </div>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('orders.show', $order->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                View Receipt
            </a>
            <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-6 rounded-lg transition duration-300">
                Print Receipt
            </button>
            <a href="{{ route('shop.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg transition duration-300">
                Continue Shopping
            </a>
        </div>
    </div>
</div>

<script>
    // Auto-print option (uncomment if you want auto-print)
    // window.onload = function() {
    //     window.print();
    // };
</script>
@endsection