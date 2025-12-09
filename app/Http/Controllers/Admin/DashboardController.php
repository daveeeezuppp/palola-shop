<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $ordersCount = Order::count();
        $usersCount = User::count();
        $totalRevenue = Order::sum('total_amount');
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentMessages = Message::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('productsCount', 'ordersCount', 'usersCount', 'totalRevenue', 'recentOrders', 'recentMessages'));
    }
}