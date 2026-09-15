<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index() { return view('frontend.contact'); }
    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required', 'email' => 'required|email',
            'subject' => 'required', 'message' => 'required',
        ]);
        return back()->with('success', 'Message sent! We will reply soon.');
    }
}
