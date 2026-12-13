<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Provides a private two-way conversation channel between a member and parish
 * staff. Replies are marked read when the intended participant opens a ticket,
 * while ownership checks prevent members from reading another person's thread.
 */
class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        return view('member.support.index', [
            'tickets' => $request->user('member')->supportTickets()
                ->withCount([
                    'replies as unread_admin_replies_count' => fn ($query) => $query
                        ->where('sender_type', 'admin')
                        ->whereNull('read_at'),
                ])
                ->latest('last_reply_at')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $ticket = $request->user('member')->supportTickets()->create([
            ...$validated,
            'last_reply_at' => now(),
        ]);

        return redirect()->route('member.support.show', $ticket)
            ->with('success', 'Your message has been sent to the parish staff.');
    }

    public function show(Request $request, SupportTicket $ticket): View
    {
        $this->ensureTicketBelongsToMember($request, $ticket);

        // Only staff replies are marked read here. A staff member has a
        // separate Filament workflow for reading messages from the member.
        $ticket->replies()
            ->where('sender_type', 'admin')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('member.support.show', [
            'ticket' => $ticket->load(['replies.member', 'replies.user']),
        ]);
    }

    public function reply(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $this->ensureTicketBelongsToMember($request, $ticket);

        if ($ticket->status === 'closed') {
            return redirect()->route('member.support.show', $ticket)
                ->with('error', 'This conversation is closed. Please open a new message if you still need help.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $ticket->replies()->create([
            'sender_type' => 'member',
            'member_id' => $request->user('member')->id,
            'message' => $validated['message'],
        ]);

        $ticket->update([
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        return redirect()->route('member.support.show', $ticket)
            ->with('success', 'Your reply has been sent to the parish staff.');
    }

    private function ensureTicketBelongsToMember(Request $request, SupportTicket $ticket): void
    {
        abort_unless($ticket->member_id === $request->user('member')->id, 404);
    }
}
