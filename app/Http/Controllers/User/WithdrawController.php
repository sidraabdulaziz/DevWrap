<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\WithdrawRequest;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $requests = WithdrawRequest::where('user_id', $user->id)->latest()->paginate(10);
        return view('user.withdraw', compact('user', 'requests'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:500'],
            'method' => ['required', 'in:bank,jazzcash,easypaisa'],
            'account_title' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['amount'] > $user->affiliate_balance) {
            return back()->with('error', 'Amount exceeds your available balance.');
        }

        // Pending withdraw already?
        $pending = WithdrawRequest::where('user_id', $user->id)->where('status', 'pending')->exists();
        if ($pending) {
            return back()->with('error', 'You already have a pending withdraw request.');
        }

        WithdrawRequest::create([
            'user_id' => $user->id,
            'amount' => $data['amount'],
            'method' => $data['method'],
            'account_title' => $data['account_title'],
            'account_number' => $data['account_number'],
            'bank_name' => $data['bank_name'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        // Hold balance
        $user->decrement('affiliate_balance', $data['amount']);

        return back()->with('success', 'Withdraw request submitted. Admin will process manually.');
    }
}
