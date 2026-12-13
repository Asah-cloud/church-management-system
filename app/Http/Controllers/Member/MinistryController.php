<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Ministry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Captures a member's ministry affiliations and their starting dates.
 *
 * Ministry selection is a one-time member action in the current design. Staff
 * can still maintain data through Filament when a correction is required.
 */
class MinistryController extends Controller
{
    /**
     * Show either the one-time selection form, or a read-only view
     * of their current ministries if already set — mirrors Societies exactly.
     */
    public function create()
    {
        $member = Auth::guard('member')->user();

        if ($member->ministries()->exists()) {
            $myMinistries = $member->ministries()->get();

            return view('member.ministries.show', compact('myMinistries'));
        }

        $ministries = Ministry::orderBy('name')->get();

        return view('member.ministries.create', compact('ministries'));
    }

    public function store(Request $request)
    {
        $member = Auth::guard('member')->user();

        if ($member->ministries()->exists()) {
            return redirect()->route('member.ministries.create');
        }

        $validated = $request->validate([
            'ministries' => ['required', 'array', 'min:1'],
            'ministries.*' => ['exists:ministries,id'],
        ]);

        // Relationship metadata belongs on the many-to-many pivot record, not
        // on the shared Ministry definition itself.
        $syncData = collect($validated['ministries'])->mapWithKeys(fn ($id) => [
            $id => [
                'date_started' => now(),
                'is_current' => true,
            ],
        ]);

        $member->ministries()->attach($syncData);

        return redirect()->route('member.ministries.create')
            ->with('success', 'Your ministries have been saved!');
    }
}
