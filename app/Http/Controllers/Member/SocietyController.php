<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Society;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Manages a member's general or youth society memberships.
 *
 * Membership details live on the `member_society` pivot table because one
 * society has many members and each member can hold a different position,
 * membership number, start date, and current/previous status.
 */
class SocietyController extends Controller
{
    /**
     * Always shows the unified management page: societies already joined
     * (editable, but can't be removed) plus any societies not yet joined
     * (can be added at any time).
     */
    public function create(?string $type = null)
    {
        $member = Auth::guard('member')->user();
        $category = $this->category($type);

        $myMemberships = $member->societies()
            ->where('societies.category', $category)
            ->get();
        $availableSocieties = Society::where('category', $category)
            ->whereNotIn('id', $myMemberships->pluck('id'))
            ->orderBy('name')
            ->get();

        return view('member.societies.create', compact('myMemberships', 'availableSocieties', 'category'));
    }

    public function store(Request $request, ?string $type = null)
    {
        $member = Auth::guard('member')->user();
        $category = $this->category($type);

        $validated = $request->validate([
            'existing' => ['nullable', 'array'],
            'existing.*.membership_number' => ['nullable', 'string', 'max:255'],
            'existing.*.position_held' => ['nullable', 'string', 'max:255'],
            'existing.*.date_started' => ['nullable', 'date'],
            'existing.*.is_current' => ['nullable'],

            'new_societies' => ['nullable', 'array'],
            'new_societies.*' => ['exists:societies,id'],
            'new_details' => ['nullable', 'array'],
            'new_details.*.membership_number' => ['nullable', 'string', 'max:255'],
            'new_details.*.position_held' => ['nullable', 'string', 'max:255'],
            'new_details.*.date_started' => ['nullable', 'date'],
            'new_details.*.is_current' => ['nullable'],
        ]);

        // Update details on societies already joined — the society itself
        // is never detached here, only its pivot info (dates, position, etc.)
        foreach ($validated['existing'] ?? [] as $societyId => $data) {
            if ($member->societies()
                ->where('societies.id', $societyId)
                ->where('societies.category', $category)
                ->exists()) {
                $member->societies()->updateExistingPivot($societyId, [
                    'membership_number' => $data['membership_number'] ?? null,
                    'position_held' => $data['position_held'] ?? null,
                    'date_started' => $data['date_started'] ?? null,
                    'is_current' => (bool) ($data['is_current'] ?? true),
                ]);
            }
        }

        // Attach only societies in the selected category. The extra query is a
        // server-side guard against a forged form containing another category.
        if (! empty($validated['new_societies'])) {
            $newDetails = $validated['new_details'] ?? [];
            $newSocietyIds = collect($validated['new_societies'])->map(fn ($id) => (int) $id);
            $eligibleSocietyIds = Society::query()
                ->where('category', $category)
                ->whereIn('id', $newSocietyIds)
                ->pluck('id');

            if ($eligibleSocietyIds->count() !== $newSocietyIds->unique()->count()) {
                return back()->withErrors([
                    'new_societies' => 'Choose societies from the current section only.',
                ])->withInput();
            }

            $syncData = $eligibleSocietyIds->mapWithKeys(function ($id) use ($newDetails) {
                $d = $newDetails[$id] ?? [];

                return [
                    $id => [
                        'membership_number' => $d['membership_number'] ?? null,
                        'position_held' => $d['position_held'] ?? null,
                        'date_started' => $d['date_started'] ?? now(),
                        'is_current' => (bool) ($d['is_current'] ?? true),
                    ],
                ];
            });

            $member->societies()->attach($syncData);
        }

        return redirect()->route('member.societies.create', ['type' => $category])
            ->with('success', 'Your societies have been updated!');
    }

    private function category(?string $type): string
    {
        $category = $type ?? 'general';

        abort_unless(array_key_exists($category, Society::CATEGORIES), 404);

        return $category;
    }
}
