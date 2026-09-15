<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = Ticket::with(['user', 'latestMessage'])->latest('last_reply_at');
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        $tickets = $q->paginate(20);
        return view('admin.tickets', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = Ticket::with(['messages.user', 'user'])->findOrFail($id);
        return view('admin.ticket', compact('ticket'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        if ($ticket->isClosed()) {
            return back()->with('error', 'Ticket is closed. Reopen first if needed.');
        }

        $data = $request->validate([
            'message' => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ]);

        if (empty($data['message']) && !$request->hasFile('attachment')) {
            return back()->with('error', 'Write a message or attach a file.');
        }

        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('tickets', 'public');
        }

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'is_admin' => true,
            'message' => $data['message'] ?? '',
            'attachment' => $path,
        ]);

        $ticket->update(['status' => 'answered', 'last_reply_at' => now()]);

        return back()->with('success', 'Reply sent.');
    }

    public function close($id)
    {
        Ticket::findOrFail($id)->update(['status' => 'closed']);
        return back()->with('success', 'Ticket closed.');
    }

    public function reopen($id)
    {
        Ticket::findOrFail($id)->update(['status' => 'open']);
        return back()->with('success', 'Ticket reopened.');
    }
}
