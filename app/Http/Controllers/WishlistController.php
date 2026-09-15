<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $items = auth()->user()->wishlistProducts()->with('category')->get();
        return view('user.wishlist', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);
        return back()->with('success', 'Added to wishlist!');
    }

    public function destroy($productId)
    {
        Wishlist::where('user_id', auth()->id())->where('product_id', $productId)->delete();
        return back()->with('success', 'Removed from wishlist.');
    }
}
