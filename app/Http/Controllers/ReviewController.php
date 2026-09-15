<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $product = Product::active()->findOrFail($productId);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        // Only users who purchased (approved order) can review — optional strictness
        $hasPurchase = \App\Models\Order::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('status', 'approved')
            ->exists();

        if (!$hasPurchase) {
            return back()->with('error', 'You can only review products you have purchased and downloaded.');
        }

        Review::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => auth()->id(),
            ],
            [
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'is_approved' => true,
            ]
        );

        return back()->with('success', 'Thank you! Your review has been submitted.');
    }
}
