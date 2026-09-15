<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show(Request $request)
    {
        // Capture affiliate ref from URL
        if ($request->filled('ref')) {
            $refUser = User::where('referral_code', $request->ref)
                ->where('affiliate_enabled', true)
                ->first();
            if ($refUser) {
                session(['affiliate_id' => $refUser->id]);
            }
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $referredBy = null;
        if (session('affiliate_id')) {
            $referredBy = session('affiliate_id');
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'is_admin' => false,
            'is_blocked' => false,
            'referred_by' => $referredBy,
            'referral_code' => User::generateReferralCode(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        // Keep affiliate_id in session for first purchase attribution
        if ($referredBy) {
            session(['affiliate_id' => $referredBy]);
        }

        return redirect()->route('user.dashboard')->with('success', 'Account created successfully!');
    }
}
