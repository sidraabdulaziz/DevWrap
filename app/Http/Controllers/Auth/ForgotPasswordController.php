<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    public function showLinkRequest()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('status', 'If that email exists, a reset link was sent.');
        }

        $token = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $url = url('/reset-password/'.$token.'?email='.urlencode($user->email));
        try {
            Mail::raw("Reset your DigiVault password:\n\n{$url}\n\nLink valid for 60 minutes.", function ($m) use ($user) {
                $m->to($user->email)->subject('Reset Password — DigiVault');
            });
        } catch (\Throwable $e) {
            // If mail fails, still show link in session for local dev
            return back()->with('status', 'Reset link (dev): '.$url);
        }

        return back()->with('status', 'If that email exists, a reset link was sent.');
    }

    public function showReset(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $row = DB::table('password_reset_tokens')->where('email', $request->email)->first();
        if (!$row || !Hash::check($request->token, $row->token)) {
            return back()->withErrors(['email' => 'Invalid or expired token.']);
        }
        if (Carbon::parse($row->created_at)->addMinutes(60)->isPast()) {
            return back()->withErrors(['email' => 'Token expired.']);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('status', 'Password updated. Please login.');
    }
}
