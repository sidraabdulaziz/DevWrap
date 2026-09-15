<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingOrders = Order::with(['product', 'user'])->pending()->latest()->take(10)->get();
        $stats = [
            'revenue' => Order::approved()->sum('amount'),
            'orders' => Order::count(),
            'pending' => Order::pending()->count(),
            'users' => User::where('is_admin', false)->count(),
            'products' => Product::count(),
        ];
        return view('admin.dashboard', compact('pendingOrders', 'stats'));
    }
}
