<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MemberEducation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Auth::guard('member')->user()->educations()->latest('end_year')->get();

        return view('member.education.index', compact('educations'));
    }

    public function create()
    {
        return view('member.education.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        Auth::guard('member')->user()->educations()->create($validated);

        return redirect()->route('member.education.index')
            ->with('success', 'Education record added.');
    }

    public function edit(MemberEducation $education)
    {
        $this->authorizeOwnership($education);

        return view('member.education.edit', compact('education'));
    }

    public function update(Request $request, MemberEducation $education)
    {
        $this->authorizeOwnership($education);

        $education->update($this->validated($request));

        return redirect()->route('member.education.index')
            ->with('success', 'Education record updated.');
    }

    public function destroy(MemberEducation $education)
    {
        $this->authorizeOwnership($education);

        $education->delete();

        return redirect()->route('member.education.index')
            ->with('success', 'Education record removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'institution_name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'in:primary,secondary,certificate,diploma,bachelor,masters,doctorate,other'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'qualification_obtained' => ['nullable', 'string', 'max:255'],
            'professional_certifications' => ['nullable', 'string', 'max:255'],
            'start_year' => ['nullable', 'digits:4', 'integer'],
            'end_year' => ['nullable', 'digits:4', 'integer'],
            'is_completed' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    /**
     * Ensures a member can only edit/delete their own education records,
     * never someone else's by guessing a different record ID in the URL.
     */
    private function authorizeOwnership(MemberEducation $education): void
    {
        if ($education->member_id !== Auth::guard('member')->id()) {
            abort(403);
        }
    }
}