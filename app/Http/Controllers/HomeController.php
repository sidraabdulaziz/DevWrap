<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::active()->featured()->with('category')->latest()->take(8)->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('frontend.home', compact('featured', 'categories'));
    }
}
