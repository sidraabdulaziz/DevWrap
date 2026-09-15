<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WithdrawRequest;
use App\Models\User;
use Illuminate\Http\Request;

class WithdrawController extends Controller
{
    public function index(Request $request)
    {
        $q = WithdrawRequest::with('user')->latest();
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        $requests = $q->paginate(20);
        return view('admin.withdraws', compact('requests'));
    }

    public function approve($id)
    {
        $w = WithdrawRequest::where('status', 'pending')->findOrFail($id);
        $w->update([
            'status' => 'paid',
            'processed_at' => now(),
            'processed_by' => auth()->id(),
            'admin_note' => 'Paid manually by admin',
        ]);
        // balance already deducted on request
        return back()->with('success', 'Marked as paid.');
    }

    public function reject(Request $request, $id)
    {
        $w = WithdrawRequest::where('status', 'pending')->findOrFail($id);
        // refund balance
        User::where('id', $w->user_id)->increment('affiliate_balance', $w->amount);
        $w->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'processed_by' => auth()->id(),
            'admin_note' => $request->input('admin_note', 'Rejected by admin'),
        ]);
        return back()->with('success', 'Request rejected. Balance refunded to user.');
    }
}
