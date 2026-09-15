<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Mail\OrderStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['product', 'user', 'items'])->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $orders = $query->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'user', 'product'])->findOrFail($id);
        return view('admin.order', compact('order'));
    }

    public function approve($id)
    {
        $order = Order::with('items')->findOrFail($id);
        $order->approve();
        try {
            Mail::to($order->customer_email)->send(new OrderStatusMail($order, 'approved'));
        } catch (\Throwable $e) {}
        return back()->with('success', 'Order approved! Downloads unlocked.');
    }

    public function reject(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->reject(null, $request->input('admin_note'));
        try {
            Mail::to($order->customer_email)->send(new OrderStatusMail($order, 'rejected'));
        } catch (\Throwable $e) {}
        return back()->with('success', 'Order rejected.');
    }
}
