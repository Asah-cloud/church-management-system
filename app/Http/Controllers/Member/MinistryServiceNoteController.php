<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MinistryServiceNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Stores a member's service history, position, dates, and achievements in
 * ministries. It mirrors the Society Notes workflow and limits the dropdown
 * to the signed-in member's ministry affiliations.
 */
class MinistryServiceNoteController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        return view('member.ministry-notes.index', [
            'notes' => $member->ministryServiceNotes()
                ->with('ministry')
                ->orderByDesc('date_started')
                ->get(),
            'ministries' => $this->memberMinistries($member),
        ]);
    }

    public function store(Request $request)
    {
        $member = Auth::guard('member')->user();

        $member->ministryServiceNotes()->create($this->validated($request, $member));

        return redirect()->route('member.ministry-notes.index')
            ->with('success', 'Ministry service note added.');
    }

    public function edit(MinistryServiceNote $ministryServiceNote)
    {
        $member = Auth::guard('member')->user();
        $this->authorizeOwnership($ministryServiceNote, $member);

        return view('member.ministry-notes.edit', [
            'note' => $ministryServiceNote,
            'ministries' => $this->memberMinistries($member),
        ]);
    }

    public function update(Request $request, MinistryServiceNote $ministryServiceNote)
    {
        $member = Auth::guard('member')->user();
        $this->authorizeOwnership($ministryServiceNote, $member);

        $ministryServiceNote->update($this->validated($request, $member));

        return redirect()->route('member.ministry-notes.index')
            ->with('success', 'Ministry service note updated.');
    }

    public function destroy(MinistryServiceNote $ministryServiceNote)
    {
        $this->authorizeOwnership($ministryServiceNote, Auth::guard('member')->user());

        $ministryServiceNote->delete();

        return redirect()->route('member.ministry-notes.index')
            ->with('success', 'Ministry service note removed.');
    }

    /**
     * The pivot-table rule prevents a member from creating a note against a
     * ministry they have not joined, even if a form request is manipulated.
     */
    private function validated(Request $request, Member $member): array
    {
        return $request->validate([
            'ministry_id' => [
                'required',
                'integer',
                Rule::exists('member_ministry', 'ministry_id')->where('member_id', $member->id),
            ],
            'position_held' => ['required', 'string', 'max:255'],
            'date_started' => ['required', 'date'],
            'date_ended' => ['nullable', 'date', 'after_or_equal:date_started'],
            'achievements' => ['required', 'string', 'max:5000'],
        ]);
    }

    private function memberMinistries(Member $member)
    {
        return $member->ministries()->orderBy('ministries.name')->get();
    }

    private function authorizeOwnership(MinistryServiceNote $note, Member $member): void
    {
        if ($note->member_id !== $member->id) {
            abort(403);
        }
    }
}
