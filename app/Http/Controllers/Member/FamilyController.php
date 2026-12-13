<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\FamilyDependent;
use App\Models\FamilyLink;
use App\Models\Member;
use App\Rules\InternationalPhoneNumber;
use App\Support\FamilyProfileSynchronizer;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Manages a member's family network and children without portal accounts.
 *
 * A FamilyLink connects two possible portal members and needs the invitee's
 * approval. A FamilyDependent is a record-only child/dependent, designed for
 * newborns and other relatives who do not yet have a phone number or account.
 */
class FamilyController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        $myFamily = $member->familyLinksAsHead()->with('relatedMember')->latest()->get();

        $linkedToMe = $member->familyLinksAsRelated()->where('confirmed_by_invitee', true)->with('head')->get();

        /**
         * Anything awaiting THIS member's confirmation, covering both cases:
         * 1. They were matched immediately at creation time (already had an
         *    account when the Head added them) — related_member_id is set,
         *    but confirmed_by_invitee is still false.
         * 2. They weren't a member yet when added — matched later purely by
         *    phone number, related_member_id still null.
         */
        $awaitingConfirmation = FamilyLink::where('confirmed_by_invitee', false)
            ->where(function ($query) use ($member) {
                $query->where('related_member_id', $member->id)
                    ->orWhere(function ($q) use ($member) {
                        $q->whereNull('related_member_id')
                            ->where('invited_phone', $member->phone_normalized ?: $member->phone);
                    });
            })
            ->where('head_member_id', '!=', $member->id)
            ->with('head')
            ->get();

        $dependents = $member->familyDependents()
            ->orderByDesc('date_of_birth')
            ->get();
        $familySections = $this->familySections($myFamily, $linkedToMe, $dependents);
        $hasFamilyConnections = collect($familySections)
            ->contains(fn (array $section): bool => $section['members']->isNotEmpty());

        return view('member.family.index', compact('awaitingConfirmation', 'dependents', 'familySections', 'hasFamilyConnections'));
    }

    public function store(Request $request)
    {
        $member = Auth::guard('member')->user();

        $validated = $request->validate([
            'invited_name' => ['required', 'string', 'max:255'],
            'invited_phone' => ['required', 'string', new InternationalPhoneNumber],
            'relationship' => ['required', 'in:spouse,child,parent,father,mother,sibling,guardian,other'],
        ]);

        $validated['invited_phone'] = PhoneNumber::normalize($validated['invited_phone']);

        // If the invitee is already registered, keep their ID immediately.
        // If not, the phone number lets FamilyLinkMatcher connect the records
        // automatically when the person creates an account later.
        $existingMember = Member::query()
            ->where('phone_normalized', $validated['invited_phone'])
            ->orWhere('phone', $validated['invited_phone'])
            ->first();

        if ($existingMember?->id === $member->id) {
            return back()->withErrors([
                'invited_phone' => 'You cannot add your own phone number as a family member.',
            ])->withInput();
        }

        $alreadyAdded = $member->familyLinksAsHead()
            ->where('invited_phone', $validated['invited_phone'])
            ->where('relationship', $validated['relationship'])
            ->exists();

        if ($alreadyAdded) {
            return back()->withErrors([
                'invited_phone' => 'This family link has already been added.',
            ])->withInput();
        }

        $familyLink = $member->familyLinksAsHead()->create([
            ...$validated,
            'related_member_id' => $existingMember?->id,
        ]);

        if (in_array($familyLink->relationship, ['child', 'father', 'mother'], true)) {
            FamilyProfileSynchronizer::synchronize($member);
        }

        return redirect()->route('member.family.index')
            ->with('success', 'Family member added. They\'ll be asked to confirm this link.');
    }

    public function confirm(FamilyLink $familyLink)
    {
        $member = Auth::guard('member')->user();

        // Valid confirmer: either already matched to me, or the phone matches mine
        $memberPhone = $member->phone_normalized ?: $member->phone;
        $isMine = (int) $familyLink->related_member_id === $member->id
            || (! $familyLink->related_member_id && $familyLink->invited_phone === $memberPhone);

        if (! $isMine) {
            abort(403);
        }

        // Confirmation is the moment an invitation becomes a two-way member
        // relationship. Both profiles are then refreshed for family summaries.
        $familyLink->update([
            'related_member_id' => $member->id,
            'confirmed_by_invitee' => true,
        ]);

        FamilyProfileSynchronizer::synchronize($member);
        FamilyProfileSynchronizer::synchronize($familyLink->head);

        return redirect()->route('member.family.index')
            ->with('success', 'Family link confirmed!');
    }

    public function storeDependent(Request $request)
    {
        $member = Auth::guard('member')->user();

        $member->familyDependents()->create($this->validatedDependent($request));
        FamilyProfileSynchronizer::synchronize($member);

        return redirect()->route('member.family.index')
            ->with('success', 'Child or dependent added to your family record.');
    }

    public function editDependent(FamilyDependent $familyDependent)
    {
        $this->authorizeDependentOwnership($familyDependent);

        return view('member.family.edit-dependent', compact('familyDependent'));
    }

    public function updateDependent(Request $request, FamilyDependent $familyDependent)
    {
        $this->authorizeDependentOwnership($familyDependent);

        $familyDependent->update($this->validatedDependent($request));
        FamilyProfileSynchronizer::synchronize($familyDependent->parent);

        return redirect()->route('member.family.index')
            ->with('success', 'Child or dependent record updated.');
    }

    public function destroyDependent(FamilyDependent $familyDependent)
    {
        $this->authorizeDependentOwnership($familyDependent);

        $parent = $familyDependent->parent;
        $familyDependent->delete();
        FamilyProfileSynchronizer::synchronize($parent);

        return redirect()->route('member.family.index')
            ->with('success', 'Child or dependent record removed.');
    }

    /**
     * Validate a record-only dependent. It intentionally has no phone/email
     * fields, because it is meant for children without a member login.
     */
    private function validatedDependent(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'other_name' => ['nullable', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'relationship' => ['required', 'in:child,dependent'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'in:male,female'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeDependentOwnership(FamilyDependent $familyDependent): void
    {
        if ($familyDependent->parent_member_id !== Auth::guard('member')->id()) {
            abort(403);
        }
    }

    /**
     * Combine outward links, confirmed incoming links, and manual dependents
     * into the four display sections used by the Family page.
     */
    private function familySections($myFamily, $linkedToMe, $dependents): array
    {
        $sections = [
            'parents' => ['title' => 'Parents & Guardians', 'members' => collect()],
            'spouse' => ['title' => 'Spouse', 'members' => collect()],
            'children' => ['title' => 'Children', 'members' => collect()],
            'other' => ['title' => 'Other Family', 'members' => collect()],
        ];

        $add = function (string $relationship, array $person) use (&$sections): void {
            $section = match ($relationship) {
                'parent', 'father', 'mother', 'guardian' => 'parents',
                'spouse' => 'spouse',
                'child' => 'children',
                default => 'other',
            };

            $sections[$section]['members']->push($person);
        };

        foreach ($myFamily as $link) {
            $add($link->relationship, [
                'name' => $link->relatedMember?->full_name ?? $link->invited_name,
                'relationship' => ucfirst($link->relationship),
                'phone' => $link->invited_phone,
                'status' => $link->is_fully_confirmed ? 'Confirmed' : 'Awaiting confirmation',
            ]);
        }

        foreach ($linkedToMe as $link) {
            $relationship = match ($link->relationship) {
                'child' => 'parent',
                'parent' => 'child',
                'father', 'mother' => 'child',
                'guardian' => 'dependent',
                default => $link->relationship,
            };

            $add($relationship, [
                'name' => $link->head?->full_name ?? 'Family member',
                'relationship' => ucfirst($relationship),
                'phone' => $link->head?->phone,
                'status' => 'Confirmed',
            ]);
        }

        foreach ($dependents as $dependent) {
            $add($dependent->relationship, [
                'name' => $dependent->full_name,
                'relationship' => ucfirst($dependent->relationship),
                'phone' => null,
                'status' => 'Family record only',
            ]);
        }

        return $sections;
    }
}
