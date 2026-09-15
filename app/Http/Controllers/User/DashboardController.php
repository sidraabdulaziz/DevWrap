<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::with(['product', 'items'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        $stats = [
            'total' => $orders->count(),
            'approved' => $orders->where('status', 'approved')->count(),
            'pending' => $orders->where('status', 'pending')->count(),
        ];
        return view('user.dashboard', compact('orders', 'stats'));
    }

    public function downloads()
    {
        $orders = Order::with(['items.product', 'product'])
            ->where('user_id', auth()->id())
            ->where('status', Order::STATUS_APPROVED)
            ->latest()
            ->get();
        return view('user.downloads', compact('orders'));
    }

    public function downloadFile($orderId)
    {
        // legacy single - redirect to first item
        $order = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->where('status', Order::STATUS_APPROVED)
            ->findOrFail($orderId);
        $item = $order->items->first();
        if ($item) {
            return redirect()->route('user.orders.download', [$order->id, $item->id]);
        }
        return back()->with('error', 'No file.');
    }
}
