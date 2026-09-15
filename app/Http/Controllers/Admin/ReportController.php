<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'revenue' => Order::approved()->sum('amount'),
            'orders' => Order::count(),
            'avg' => Order::approved()->avg('amount') ?? 0,
            'approval_rate' => Order::count() > 0
                ? round(Order::approved()->count() / Order::count() * 100)
                : 0,
        ];
        $topProducts = Product::orderByDesc('sales_count')->take(10)->get();
        return view('admin.reports', compact('stats', 'topProducts'));
    }
}
