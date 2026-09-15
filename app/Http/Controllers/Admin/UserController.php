<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->withCount('orders')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function block($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_blocked' => !$user->is_blocked]);
        $msg = $user->is_blocked ? 'User blocked.' : 'User unblocked.';
        return back()->with('success', $msg);
    }

    public function destroy($id)
    {
        User::where('is_admin', false)->findOrFail($id)->delete();
        return back()->with('success', 'User deleted.');
    }
}
