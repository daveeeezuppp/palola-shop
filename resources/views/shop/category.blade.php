@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('shop.index') }}">Home</a> /
        <span>{{ $category->name }}</span>
    </nav>
    
    <div class="flex flex-col md:flex-row">
        <!-- Sidebar -->
        <div class="md:w-1/4 pr-8 mb-6 md:mb-0">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Categories</h3>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('shop.index') }}" class="text-gray-600 hover:text-indigo-600">All Products</a>
                </li>
                @foreach($categories as $cat)
                <li>
                    <a href="{{ route('shop.category', $cat->slug) }}" class="flex items-center text-gray-600 hover:text-indigo-600 {{ $cat->id === $category->id ? 'text-indigo-600 font-medium' : '' }}">
                        @if($cat->image)
                        <img src="{{ asset(e($cat->image)) }}" alt="{{ $cat->name }}" class="w-6 h-6 object-cover rounded mr-2">
                        @else
                        <div class="w-6 h-6 bg-gray-200 border-2 border-dashed rounded mr-2"></div>
                        @endif
                        <span>{{ $cat->name }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Main Content -->
        <div class="md:w-3/4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">{{ $category->name }}</h1>
                <div>
                    <select class="rounded border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option>Sort by: Newest</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                    </select>
                </div>
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    @if($product->image)
                    <img src="{{ asset(e($product->image)) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    @else
                    <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-48 flex items-center justify-center">
                        <span class="text-gray-500">No Image</span>
                    </div>
                    @endif
                    <div class="p-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                        <p class="mt-2 text-gray-600">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-lg font-medium text-gray-900">${{ number_format($product->price, 2) }}</span>
                            <div class="flex space-x-2">
                                <a href="{{ route('shop.show', $product->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-sm">
                                    View
                                </a>
                                @if($product->stock > 0)
                                <form action="{{ route('cart.store') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                        Add to Cart
                                    </button>
                                </form>
                                @else
                                <button disabled class="bg-gray-400 text-white px-3 py-1 rounded text-sm cursor-not-allowed">
                                    Out of Stock
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <p class="text-gray-500">No products found in this category.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection