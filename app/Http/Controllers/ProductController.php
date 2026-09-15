<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        if ($request->filled('cat')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->cat));
        }
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                  ->orWhere('description', 'like', '%'.$request->q.'%');
            });
        }

        match ($request->get('sort')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'popular' => $query->orderByDesc('sales_count'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.products', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::active()->with(['category', 'approvedReviews.user'])->findOrFail($id);
        $avgRating = $product->averageRating();
        $reviewsCount = $product->reviewsCount();
        $reviews = $product->approvedReviews()->with('user')->latest()->paginate(10);
        $userReview = auth()->check()
            ? $product->reviews()->where('user_id', auth()->id())->first()
            : null;
        return view('frontend.product-detail', compact('product', 'avgRating', 'reviewsCount', 'reviews', 'userReview'));
    }
}
