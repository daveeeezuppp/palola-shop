@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl overflow-hidden mb-12">
        <div class="px-6 py-12 md:px-12 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Welcome to Palola Shop</h1>
            <p class="text-xl text-indigo-100 mb-8">Discover amazing products at unbeatable prices</p>
            <a href="#products" class="inline-block bg-white text-indigo-600 font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-gray-100 transition duration-300 transform hover:scale-105">
                Shop Now
            </a>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar -->
        <div class="md:w-1/4">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Categories</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('shop.index') }}" class="flex items-center justify-between text-gray-700 hover:text-indigo-600 font-medium py-2 px-3 rounded-lg hover:bg-indigo-50 transition duration-200">
                            <span>All Products</span>
                            <span class="bg-gray-200 text-gray-700 text-xs font-medium px-2 py-1 rounded-full">{{ $products->total() }}</span>
                        </a>
                    </li>
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('shop.category', $category->slug) }}" class="flex items-center text-gray-700 hover:text-indigo-600 font-medium py-2 px-3 rounded-lg hover:bg-indigo-50 transition duration-200">
                            @if($category->image)
                            <img src="{{ asset(e($category->image)) }}" alt="{{ $category->name }}" class="w-6 h-6 object-cover rounded mr-2">
                            @else
                            <div class="w-6 h-6 bg-gray-200 border-2 border-dashed rounded mr-2"></div>
                            @endif
                            <span class="flex-1">{{ $category->name }}</span>
                            <span class="bg-gray-200 text-gray-700 text-xs font-medium px-2 py-1 rounded-full">{{ $category->products_count }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="md:w-3/4" id="products">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Our Products</h1>
                    <p class="text-gray-600 mt-1">Showing {{ $products->count() }} of {{ $products->total() }} products</p>
                </div>
                <div class="w-full sm:w-auto">
                    <select class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option>Sort by: Newest</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                    </select>
                </div>
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    @if($product->image)
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-500 hover:scale-110">
                    </div>
                    @else
                    <div class="bg-gray-100 h-48 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="mt-2 text-sm text-gray-500">No Image</span>
                        </div>
                    </div>
                    @endif
                    <div class="p-5">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 truncate">{{ $product->name }}</h3>
                                <p class="text-sm text-indigo-600 font-medium">{{ $product->category->name }}</p>
                            </div>
                            <span class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                        </div>
                        <p class="mt-3 text-gray-600 text-sm line-clamp-2">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <div class="flex items-center">
                                @if($product->stock > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    In Stock
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Out of Stock
                                </span>
                                @endif
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('shop.show', $product->id) }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200 min-w-[100px] text-center">
                                    View
                                </a>
                                @if($product->stock > 0)
                                <form action="{{ route('cart.store') }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200 min-w-[100px] text-center">
                                        Add to Cart
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-4 text-xl font-medium text-gray-900">No products found</h3>
                <p class="mt-2 text-gray-500">We couldn't find any products matching your criteria.</p>
                <a href="{{ route('shop.index') }}" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Browse All Products
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection