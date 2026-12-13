<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Accepts general app feedback separately from support tickets. Feedback is a
 * one-way review/suggestion/complaint record, while support tickets preserve a
 * reply conversation with parish staff.
 */
class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        return view('member.feedback.index', [
            'feedbackItems' => $request->user('member')->feedback()
                ->latest()
                ->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:app_review,suggestion,complaint,compliment'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $request->user('member')->feedback()->create($validated);

        return redirect()->route('member.feedback.index')
            ->with('success', 'Thank you. Your feedback has been sent to the parish staff.');
    }
}
