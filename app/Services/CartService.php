<?php
namespace App\Services;

use App\Models\Product;

class CartService
{
    public static function items(): array
    {
        return session('cart', []);
    }

    public static function add(int $productId): void
    {
        $cart = self::items();
        $cart[$productId] = ['product_id' => $productId, 'qty' => 1];
        session(['cart' => $cart]);
    }

    public static function remove(int $productId): void
    {
        $cart = self::items();
        unset($cart[$productId]);
        session(['cart' => $cart]);
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }

    public static function count(): int
    {
        return count(self::items());
    }

    public static function products()
    {
        $ids = array_keys(self::items());
        if (empty($ids)) return collect();
        return Product::active()->whereIn('id', $ids)->get();
    }

    public static function subtotal(): float
    {
        return (float) self::products()->sum('price');
    }
}
