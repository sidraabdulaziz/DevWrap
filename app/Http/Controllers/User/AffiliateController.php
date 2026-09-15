<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AffiliateCommission;
use App\Models\Setting;
use App\Models\User;

class AffiliateController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (empty($user->referral_code)) {
            $user->update(['referral_code' => User::generateReferralCode()]);
            $user->refresh();
        }

        $commissions = AffiliateCommission::with(['order.product', 'buyer'])
            ->where('affiliate_id', $user->id)
            ->latest()
            ->paginate(15);

        $stats = [
            'balance' => $user->affiliate_balance,
            'total_earned' => AffiliateCommission::where('affiliate_id', $user->id)
                ->whereIn('status', ['approved', 'paid'])->sum('commission_amount'),
            'referrals' => User::where('referred_by', $user->id)->count(),
            'rate' => Setting::get('affiliate_commission_rate', 10),
        ];

        return view('user.affiliate', compact('user', 'commissions', 'stats'));
    }
}
