<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SettingsController extends Controller
{
    public function edit()
    {
        $keys = [
            'site_name', 'site_tagline', 'site_logo', 'site_favicon',
            'bank_name', 'account_title', 'account_number', 'iban', 'branch_code',
            'whatsapp', 'support_email', 'affiliate_commission_rate',
            'mail_mailer', 'mail_host', 'mail_port', 'mail_username', 'mail_password',
            'mail_encryption', 'mail_from_address', 'mail_from_name',
            'facebook_url', 'instagram_url', 'twitter_url', 'youtube_url',
            'footer_text', 'currency_symbol', 'usd_to_pkr', 'show_usd',
        ];
        $settings = [];
        foreach ($keys as $k) {
            $settings[$k] = Setting::get($k);
        }
        $bank = Setting::getBankDetails();

        return view('admin.settings', compact('settings', 'bank'));
    }

    public function update(Request $request)
    {
        $textKeys = [
            'site_name', 'site_tagline', 'footer_text', 'currency_symbol',
            'bank_name', 'account_title', 'account_number', 'iban', 'branch_code',
            'whatsapp', 'support_email', 'affiliate_commission_rate',
            'mail_mailer', 'mail_host', 'mail_port', 'mail_username', 'mail_password',
            'mail_encryption', 'mail_from_address', 'mail_from_name',
            'facebook_url', 'instagram_url', 'twitter_url', 'youtube_url',
            'usd_to_pkr',
        ];

        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        Setting::set('show_usd', $request->boolean('show_usd') ? '1' : '0');

        if ($request->hasFile('site_logo')) {
            Setting::set('site_logo', $request->file('site_logo')->store('branding', 'public'));
        }
        if ($request->hasFile('site_favicon')) {
            Setting::set('site_favicon', $request->file('site_favicon')->store('branding', 'public'));
        }

        Setting::applyMailConfig();

        return back()->with('success', 'Settings saved!');
    }

    public function testMail(Request $request)
    {
        Setting::applyMailConfig();
        $to = $request->input('test_email', auth()->user()->email);
        try {
            Mail::raw('SourceWrap SMTP test OK — '.now(), function ($m) use ($to) {
                $m->to($to)->subject('SMTP Test — '.Setting::siteName());
            });

            return back()->with('success', 'Test email sent to '.$to);
        } catch (\Throwable $e) {
            return back()->with('error', 'Mail failed: '.$e->getMessage());
        }
    }
}
