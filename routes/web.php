<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\AffiliateController;
use App\Http\Controllers\User\WithdrawController as UserWithdraw;
use App\Http\Controllers\User\OrderController as UserOrder;
use App\Http\Controllers\User\TicketController as UserTicket;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\OrderController as AdminOrder;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReview;
use App\Http\Controllers\Admin\CouponController as AdminCoupon;
use App\Http\Controllers\Admin\WithdrawController as AdminWithdraw;
use App\Http\Controllers\Admin\PageController as AdminPage;
use App\Http\Controllers\Admin\TicketController as AdminTicket;
use App\Models\User;

Route::get('/ref/{code}', function (string $code) {
    $u = User::where('referral_code', $code)->where('affiliate_enabled', true)->first();
    if ($u) session(['affiliate_id' => $u->id]);
    return redirect()->route('home');
})->name('ref');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories', fn () => view('frontend.categories', [
    'categories' => \App\Models\Category::where('is_active', true)->withCount('products')->orderBy('sort_order')->get()
]))->name('categories');
Route::get('/how-it-works', fn () => redirect('/p/how-it-works'))->name('how-it-works');
Route::get('/faq', fn () => redirect('/p/faq'))->name('faq');
Route::get('/terms', fn () => redirect('/p/terms'))->name('terms');
Route::get('/privacy', fn () => redirect('/p/privacy'))->name('privacy');
Route::get('/refund', fn () => redirect('/p/refund'))->name('refund');
Route::get('/p/{slug}', [PageController::class, 'show'])->name('page.show');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon')->middleware('auth');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove')->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequest'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'not.blocked'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'submit'])->name('checkout.submit');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/downloads', [DashboardController::class, 'downloads'])->name('downloads');
        Route::get('/downloads/{order}/file', [DashboardController::class, 'downloadFile'])->name('downloads.file');
        Route::get('/orders/{id}', [UserOrder::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/download/{item}', [UserOrder::class, 'downloadItem'])->name('orders.download');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/affiliate', [AffiliateController::class, 'index'])->name('affiliate');
        Route::get('/withdraw', [UserWithdraw::class, 'index'])->name('withdraw');
        Route::post('/withdraw', [UserWithdraw::class, 'store'])->name('withdraw.store');
        // Tickets
        Route::get('/tickets', [UserTicket::class, 'index'])->name('tickets');
        Route::get('/tickets/create', [UserTicket::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [UserTicket::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{id}', [UserTicket::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{id}/reply', [UserTicket::class, 'reply'])->name('tickets.reply');
        Route::post('/tickets/{id}/close', [UserTicket::class, 'close'])->name('tickets.close');
        Route::post('/tickets/{id}/reopen', [UserTicket::class, 'reopen'])->name('tickets.reopen');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/orders', [AdminOrder::class, 'index'])->name('orders');
    Route::get('/orders/{id}', [AdminOrder::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/approve', [AdminOrder::class, 'approve'])->name('orders.approve');
    Route::post('/orders/{id}/reject', [AdminOrder::class, 'reject'])->name('orders.reject');
    Route::get('/products', [AdminProduct::class, 'index'])->name('products');
    Route::get('/products/create', [AdminProduct::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProduct::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProduct::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProduct::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProduct::class, 'destroy'])->name('products.destroy');
    Route::get('/categories', [AdminCategory::class, 'index'])->name('categories');
    Route::post('/categories', [AdminCategory::class, 'store'])->name('categories.store');
    Route::delete('/categories/{id}', [AdminCategory::class, 'destroy'])->name('categories.destroy');
    Route::get('/users', [AdminUser::class, 'index'])->name('users');
    Route::post('/users/{id}/block', [AdminUser::class, 'block'])->name('users.block');
    Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');
    Route::get('/reviews', [AdminReview::class, 'index'])->name('reviews');
    Route::post('/reviews/{id}/toggle', [AdminReview::class, 'toggle'])->name('reviews.toggle');
    Route::delete('/reviews/{id}', [AdminReview::class, 'destroy'])->name('reviews.destroy');
    Route::get('/coupons', [AdminCoupon::class, 'index'])->name('coupons');
    Route::post('/coupons', [AdminCoupon::class, 'store'])->name('coupons.store');
    Route::delete('/coupons/{id}', [AdminCoupon::class, 'destroy'])->name('coupons.destroy');
    Route::get('/withdraws', [AdminWithdraw::class, 'index'])->name('withdraws');
    Route::post('/withdraws/{id}/approve', [AdminWithdraw::class, 'approve'])->name('withdraws.approve');
    Route::post('/withdraws/{id}/reject', [AdminWithdraw::class, 'reject'])->name('withdraws.reject');
    // CMS Pages
    Route::get('/pages', [AdminPage::class, 'index'])->name('pages');
    Route::get('/pages/create', [AdminPage::class, 'create'])->name('pages.create');
    Route::post('/pages', [AdminPage::class, 'store'])->name('pages.store');
    Route::get('/pages/{id}/edit', [AdminPage::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{id}', [AdminPage::class, 'update'])->name('pages.update');
    Route::delete('/pages/{id}', [AdminPage::class, 'destroy'])->name('pages.destroy');
    // Tickets
    Route::get('/tickets', [AdminTicket::class, 'index'])->name('tickets');
    Route::get('/tickets/{id}', [AdminTicket::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{id}/reply', [AdminTicket::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{id}/close', [AdminTicket::class, 'close'])->name('tickets.close');
    Route::post('/tickets/{id}/reopen', [AdminTicket::class, 'reopen'])->name('tickets.reopen');
    // Settings
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-mail', [SettingsController::class, 'testMail'])->name('settings.testmail');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});
