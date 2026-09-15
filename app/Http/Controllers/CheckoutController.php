<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Coupon;
use App\Models\Setting;
use App\Services\CartService;
use App\Mail\OrderPlacedMail;
use App\Mail\OrderStatusMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        // Single product buy-now still supported
        if ($request->filled('product')) {
            $p = Product::active()->findOrFail($request->product);
            CartService::add($p->id);
            return redirect()->route('checkout');
        }

        $products = CartService::products();
        if ($products->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        $subtotal = CartService::subtotal();
        $discount = 0;
        $coupon = null;
        if (session('coupon_code')) {
            $coupon = Coupon::where('code', session('coupon_code'))->first();
            if ($coupon) {
                [$ok] = $coupon->isValid($subtotal);
                if ($ok) $discount = $coupon->discountAmount($subtotal);
            }
        }
        $total = max(0, $subtotal - $discount);
        $bank = Setting::getBankDetails();

        return view('frontend.checkout', compact('products', 'subtotal', 'discount', 'total', 'coupon', 'bank'));
    }

    public function submit(Request $request)
    {
        $products = CartService::products();
        if ($products->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'transaction_id' => ['required', 'string', 'max:100'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $subtotal = CartService::subtotal();
        $discount = 0;
        $couponCode = null;
        if (session('coupon_code')) {
            $coupon = Coupon::where('code', session('coupon_code'))->first();
            if ($coupon) {
                [$ok] = $coupon->isValid($subtotal);
                if ($ok) {
                    $discount = $coupon->discountAmount($subtotal);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }
        }
        $total = max(0, $subtotal - $discount);
        $path = $request->file('receipt')->store('receipts', 'public');

        $affiliateId = session('affiliate_id');
        if ($affiliateId && (int)$affiliateId === (int)auth()->id()) {
            $affiliateId = null;
        }

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'affiliate_id' => $affiliateId,
            'product_id' => $products->first()->id, // legacy
            'customer_name' => $data['name'],
            'customer_email' => $data['email'],
            'customer_phone' => $data['phone'],
            'amount' => $total,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon_code' => $couponCode,
            'transaction_id' => $data['transaction_id'],
            'payment_method' => 'bank',
            'receipt_path' => $path,
            'notes' => $data['notes'] ?? null,
            'status' => Order::STATUS_PENDING,
        ]);

        foreach ($products as $p) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $p->id,
                'product_title' => $p->title,
                'price' => $p->price,
            ]);
        }

        CartService::clear();
        session()->forget('coupon_code');

        try {
            Mail::to($order->customer_email)->send(new OrderPlacedMail($order));
        } catch (\Throwable $e) {
            // mail optional
        }

        return redirect()->route('user.orders.show', $order->id)
            ->with('success', 'Order submitted! Waiting for admin verification.');
    }
}
