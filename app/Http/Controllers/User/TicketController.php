<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->paginate(15);
        return view('user.tickets', compact('tickets'));
    }

    public function create()
    {
        return view('user.ticket-new');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'priority' => 'nullable|in:low,medium,high',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf|max:5120',
        ]);

        $ticket = Ticket::create([
            'ticket_number' => Ticket::generateNumber(),
            'user_id' => auth()->id(),
            'subject' => $data['subject'],
            'status' => 'open',
            'priority' => $data['priority'] ?? 'medium',
            'last_reply_at' => now(),
        ]);

        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('tickets', 'public');
        }

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'is_admin' => false,
            'message' => $data['message'],
            'attachment' => $path,
        ]);

        return redirect()->route('user.tickets.show', $ticket->id)
            ->with('success', 'Ticket opened. Support will reply soon.');
    }

    public function show($id)
    {
        $ticket = Ticket::with(['messages.user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        return view('user.ticket', compact('ticket'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = Ticket::where('user_id', auth()->id())->findOrFail($id);
        if ($ticket->isClosed()) {
            return back()->with('error', 'This ticket is closed.');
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
            'is_admin' => false,
            'message' => $data['message'] ?? '',
            'attachment' => $path,
        ]);

        $ticket->update(['status' => 'open', 'last_reply_at' => now()]);

        return back()->with('success', 'Message sent.');
    }

    public function close($id)
    {
        $ticket = Ticket::where('user_id', auth()->id())->findOrFail($id);
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Ticket closed.');
    }

    public function reopen($id)
    {
        $ticket = Ticket::where('user_id', auth()->id())->findOrFail($id);
        $ticket->update(['status' => 'open', 'last_reply_at' => now()]);
        return back()->with('success', 'Ticket reopened. You can send a new message.');
    }
}
