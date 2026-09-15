<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\Wishlist;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SiteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        try {
            Setting::applyMailConfig();
        } catch (\Throwable $e) {
        }

        View::composer('*', function ($view) {
            try {
                $view->with('siteName', Setting::siteName());
                $view->with('siteLogo', Setting::siteLogo());
                $view->with('siteTagline', Setting::get('site_tagline', 'Digital Products Store'));
                $view->with('footerPages', Page::published()->where('show_in_footer', true)->orderBy('sort_order')->get());
                $view->with('navPages', Page::published()->where('show_in_nav', true)->orderBy('sort_order')->get());
                $view->with('showUsd', filter_var(Setting::get('show_usd', '1'), FILTER_VALIDATE_BOOLEAN));
                $view->with('usdRate', (float) Setting::get('usd_to_pkr', 278));
            } catch (\Throwable $e) {
                $view->with('siteName', 'SourceWrap');
                $view->with('siteLogo', null);
                $view->with('siteTagline', '');
                $view->with('footerPages', collect());
                $view->with('navPages', collect());
                $view->with('showUsd', true);
                $view->with('usdRate', 278.0);
            }

            // Badges / counts
            $counts = [
                'cart' => 0,
                'wishlist' => 0,
                'pending_orders' => 0,
                'open_tickets' => 0,
                'pending_withdraws' => 0,
                'user_open_tickets' => 0,
            ];

            try {
                $counts['cart'] = CartService::count();
            } catch (\Throwable $e) {
            }

            if (Auth::check()) {
                try {
                    $counts['wishlist'] = Wishlist::where('user_id', Auth::id())->count();
                    $counts['user_open_tickets'] = Ticket::where('user_id', Auth::id())
                        ->whereIn('status', ['open', 'answered'])->count();

                    if (Auth::user()->is_admin ?? false) {
                        $counts['pending_orders'] = Order::where('status', 'pending')->count();
                        $counts['open_tickets'] = Ticket::whereIn('status', ['open', 'answered'])->count();
                        if (class_exists(\App\Models\WithdrawRequest::class)) {
                            $counts['pending_withdraws'] = \App\Models\WithdrawRequest::where('status', 'pending')->count();
                        }
                    }
                } catch (\Throwable $e) {
                }
            }

            $view->with('navCounts', $counts);
        });
    }
}
