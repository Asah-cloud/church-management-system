<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\SocietyServiceNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Stores a member's service history, leadership position, and achievements in
 * societies. The society selector is restricted to societies that the member
 * has actually joined, rather than every society configured by staff.
 */
class SocietyServiceNoteController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        $notes = $member->societyServiceNotes()
            ->with('society')
            ->orderByDesc('date_started')
            ->get();

        return view('member.society-notes.index', [
            'notes' => $notes,
            'societies' => $this->memberSocieties($member),
        ]);
    }

    public function store(Request $request)
    {
        $member = Auth::guard('member')->user();

        $member->societyServiceNotes()->create($this->validated($request, $member));

        return redirect()->route('member.society-notes.index')
            ->with('success', 'Society service note added.');
    }

    public function edit(SocietyServiceNote $societyServiceNote)
    {
        $member = Auth::guard('member')->user();
        $this->authorizeOwnership($societyServiceNote, $member);

        return view('member.society-notes.edit', [
            'note' => $societyServiceNote,
            'societies' => $this->memberSocieties($member),
        ]);
    }

    public function update(Request $request, SocietyServiceNote $societyServiceNote)
    {
        $member = Auth::guard('member')->user();
        $this->authorizeOwnership($societyServiceNote, $member);

        $societyServiceNote->update($this->validated($request, $member));

        return redirect()->route('member.society-notes.index')
            ->with('success', 'Society service note updated.');
    }

    public function destroy(SocietyServiceNote $societyServiceNote)
    {
        $this->authorizeOwnership($societyServiceNote, Auth::guard('member')->user());

        $societyServiceNote->delete();

        return redirect()->route('member.society-notes.index')
            ->with('success', 'Society service note removed.');
    }

    /**
     * The pivot-table existence rule is the important authorisation check: a
     * member cannot submit a service note for a society they do not belong to.
     */
    private function validated(Request $request, Member $member): array
    {
        return $request->validate([
            'society_id' => [
                'required',
                'integer',
                Rule::exists('member_society', 'society_id')->where('member_id', $member->id),
            ],
            'position_held' => ['required', 'string', 'max:255'],
            'date_started' => ['required', 'date'],
            'date_ended' => ['nullable', 'date', 'after_or_equal:date_started'],
            'achievements' => ['required', 'string', 'max:5000'],
        ]);
    }

    private function memberSocieties(Member $member)
    {
        return $member->societies()->orderBy('societies.name')->get();
    }

    private function authorizeOwnership(SocietyServiceNote $note, Member $member): void
    {
        if ($note->member_id !== $member->id) {
            abort(403);
        }
    }
}
