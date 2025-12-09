@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2">
                @if($product->image)
                <div class="h-full w-full flex items-center justify-center bg-gray-100">
                    <img src="{{ asset(e($product->image)) }}" alt="{{ $product->name }}" class="w-full h-full object-contain p-8">
                </div>
                @else
                <div class="bg-gray-100 h-full w-full flex items-center justify-center p-12">
                    <div class="text-center">
                        <svg class="mx-auto h-24 w-24 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="mt-4 text-lg text-gray-500">No Image Available</span>
                    </div>
                </div>
                @endif
            </div>
            <div class="md:w-1/2 p-8">
                <nav class="text-sm text-gray-500 mb-6">
                    <a href="{{ route('shop.index') }}" class="hover:text-indigo-600">Home</a> /
                    <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a> /
                    <span class="text-gray-900 font-medium">{{ $product->name }}</span>
                </nav>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                <p class="text-lg text-indigo-600 font-medium mb-6">{{ $product->category->name }}</p>
                
                <div class="mb-8">
                    <p class="text-4xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                    <div class="mt-4 flex items-center">
                        @if($product->stock > 0)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                                In Stock ({{ $product->stock }} available)
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <svg class="mr-1.5 h-2 w-2 text-red-400" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                                Out of Stock
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>
                
                @if($product->stock > 0)
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button type="button" class="px-4 py-3 text-gray-600 hover:bg-gray-100 decrement-btn">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                </svg>
                            </button>
                            <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="w-16 text-center border-0 focus:ring-0 quantity-input">
                            <button type="button" class="px-4 py-3 text-gray-600 hover:bg-gray-100 increment-btn">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </button>
                        </div>
                        
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 transform hover:scale-[1.02]">
                            Add to Cart
                        </button>
                    </div>
                </form>
                @else
                <button disabled class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                    Out of Stock
                </button>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Related Products Section -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                @if($relatedProduct->image)
                <img src="{{ asset(e($relatedProduct->image)) }}" alt="{{ $relatedProduct->name }}" class="w-full h-48 object-cover">
                @else
                <div class="bg-gray-100 h-48 flex items-center justify-center">
                    <svg class="h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                @endif
                <div class="p-4">
                    <h3 class="text-lg font-medium text-gray-900 truncate">{{ $relatedProduct->name }}</h3>
                    <p class="text-sm text-indigo-600">{{ $relatedProduct->category->name }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="text-lg font-bold text-gray-900">${{ number_format($relatedProduct->price, 2) }}</span>
                        <a href="{{ route('shop.show', $relatedProduct->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            View
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const incrementBtns = document.querySelectorAll('.increment-btn');
    const decrementBtns = document.querySelectorAll('.decrement-btn');
    
    incrementBtns.forEach((btn, index) => {
        btn.addEventListener('click', function() {
            const input = quantityInputs[index];
            if (parseInt(input.value) < parseInt(input.max)) {
                input.value = parseInt(input.value) + 1;
            }
        });
    });
    
    decrementBtns.forEach((btn, index) => {
        btn.addEventListener('click', function() {
            const input = quantityInputs[index];
            if (parseInt(input.value) > parseInt(input.min)) {
                input.value = parseInt(input.value) - 1;
            }
        });
    });
});
</script>
@endsection