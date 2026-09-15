<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function show($id)
    {
        $order = Order::with(['items.product', 'product'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        return view('user.order', compact('order'));
    }

    public function downloadItem($orderId, $itemId)
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', Order::STATUS_APPROVED)
            ->findOrFail($orderId);

        $item = $order->items()->where('id', $itemId)->firstOrFail();
        $product = $item->product;
        if (!$product || !$product->file_path || !Storage::disk('public')->exists($product->file_path)) {
            return back()->with('error', 'File not available yet. Contact support.');
        }
        return Storage::disk('public')->download($product->file_path, basename($product->file_path));
    }
}
