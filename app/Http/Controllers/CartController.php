<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Coupon;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $products = CartService::products();
        $subtotal = CartService::subtotal();
        $discount = 0;
        $couponCode = session('coupon_code');
        $coupon = null;

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon) {
                [$ok] = $coupon->isValid($subtotal);
                if ($ok) {
                    $discount = $coupon->discountAmount($subtotal);
                } else {
                    session()->forget('coupon_code');
                    $coupon = null;
                }
            }
        }

        $total = max(0, $subtotal - $discount);
        return view('frontend.cart', compact('products', 'subtotal', 'discount', 'total', 'coupon'));
    }

    public function add($id)
    {
        Product::active()->findOrFail($id);
        CartService::add((int) $id);
        return back()->with('success', 'Added to cart!');
    }

    public function remove($id)
    {
        CartService::remove((int) $id);
        return back()->with('success', 'Removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $code = strtoupper(trim($request->code));
        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon) {
            return back()->with('error', 'Invalid coupon code.');
        }
        $subtotal = CartService::subtotal();
        [$ok, $msg] = $coupon->isValid($subtotal);
        if (!$ok) {
            return back()->with('error', $msg);
        }
        session(['coupon_code' => $coupon->code]);
        return back()->with('success', 'Coupon applied!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon_code');
        return back()->with('success', 'Coupon removed.');
    }
}
