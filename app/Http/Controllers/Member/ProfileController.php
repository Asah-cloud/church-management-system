<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Rules\InternationalPhoneNumber;
use App\Support\FamilyLinkMatcher;
use App\Support\MemberPhoneGuard;
use App\Support\MemberProfileLoader;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Lets a member maintain their own contact, church, family, and photo details.
 *
 * Significant profile/contact edits set `needs_review` for parish staff but do
 * not interrupt the member's access. SCC changes are handled by Member's model
 * event, which assigns the new SCC-based Parish ID automatically.
 */
class ProfileController extends Controller
{
    public function edit()
    {
        $member = Auth::guard('member')->user();

        return view('member.profile.edit', compact('member'));
    }

    public function preview()
    {
        $member = Auth::guard('member')->user();

        return view('member.profile.preview', [
            'member' => MemberProfileLoader::load($member),
        ]);
    }

    public function update(Request $request)
    {
        $member = Auth::guard('member')->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'other_name' => ['nullable', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('members', 'email')->ignore($member->id)],
            'phone' => ['required', 'string', new InternationalPhoneNumber],
            'alternative_phone' => ['nullable', 'string', new InternationalPhoneNumber],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'nationality' => ['nullable', 'string', 'max:255'],
            'marital_status' => ['nullable', 'in:single,married,divorced,widowed'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'profession' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'gps_address' => ['nullable', 'string', 'max:255'],
            'scc' => ['required', Rule::in(array_keys(Member::SCC_OPTIONS))],
            'mass_centre' => ['nullable', 'string', 'max:255'],
            'home_station' => ['nullable', 'string', 'max:255'],
            'church_marriage_status' => ['nullable', 'in:not_married,married_in_church,married_outside_church,widowed,separated'],
            'is_baptized' => ['required', 'boolean'],
            'is_confirmed' => ['required', 'boolean'],
            'first_holy_communion' => ['required', 'boolean'],
            'date_of_marriage' => ['nullable', 'date'],
            // Max 2MB, common image formats only
            'photo' => ['nullable', 'image', 'max:2048'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'spouse_name' => ['nullable', 'string', 'max:255'],
            'number_of_children' => ['nullable', 'integer', 'min:0'],
            'children_names' => ['nullable', 'string'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['email'] = mb_strtolower($validated['email']);
        $validated['phone'] = PhoneNumber::normalize($validated['phone']);
        $validated['alternative_phone'] = filled($validated['alternative_phone'] ?? null)
            ? PhoneNumber::normalize($validated['alternative_phone'])
            : null;

        MemberPhoneGuard::ensureAvailable([
            'phone' => $validated['phone'],
            'alternative_phone' => $validated['alternative_phone'],
        ], $member);

        // Handle the photo separately from mass-assignment, since it needs
        // to be stored on disk first and the old one cleaned up
        if ($request->hasFile('photo')) {
            // Delete the old photo file if one exists, so we don't leave orphaned files behind
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }

            $validated['photo'] = $request->file('photo')->store('members/photos', 'public');
        } else {
            // Don't overwrite the existing photo with null if no new file was uploaded
            unset($validated['photo']);
        }

        // The model event notices this change and creates the next ID within
        // the newly selected SCC sequence; the global ID is never changed.
        $sccChanged = $member->scc !== $validated['scc'];

        // Profile changes stay usable immediately, but staff are shown that
        // the contact details should be reviewed again.
        $member->update([
            ...$validated,
            'needs_review' => true,
        ]);

        // A corrected phone number can match a family invitation that was
        // entered before the member's profile details were complete.
        FamilyLinkMatcher::matchPendingInvitations($member->fresh());

        return redirect()->route('member.profile.edit')
            ->with('success', $sccChanged
                ? 'Your profile has been updated and your Parish ID now reflects your selected SCC.'
                : 'Your profile has been updated.');
    }
}
