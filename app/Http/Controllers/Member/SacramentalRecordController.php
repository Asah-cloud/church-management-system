<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\SacramentalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Manages the member-owned sacramental history and certificate uploads.
 *
 * Each action checks record ownership so changing an ID in the URL cannot
 * expose another member's record. The SacramentalRecord model synchronises the
 * relevant Baptism, Confirmation, and First Holy Communion profile indicators.
 */
class SacramentalRecordController extends Controller
{
    public function index()
    {
        $records = Auth::guard('member')->user()->sacramentalRecords()->get();

        return view('member.sacraments.index', compact('records'));
    }

    public function create()
    {
        return view('member.sacraments.create');
    }

    public function store(Request $request)
    {
        $member = Auth::guard('member')->user();

        $validated = $request->validate([
            'sacrament' => [
                'required',
                'in:baptism,confirmation,holy_communion,marriage,ordination',
                // Prevents duplicate entries for the same sacrament by this member
                Rule::unique('sacramental_records')->where('member_id', $member->id),
            ],
            'date' => ['nullable', 'date'],
            'parish' => ['nullable', 'string', 'max:255'],
            'priest' => ['nullable', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:255'],
            'certificate' => ['nullable', 'image,mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        // Certificates are stored separately from the database; only the path
        // is retained on the record. Replacing a file removes the old copy.
        if ($request->hasFile('certificate')) {
            $validated['certificate_path'] = $request->file('certificate')->store('sacramental-certificates', 'public');
        }
        unset($validated['certificate']);

        $member->sacramentalRecords()->create($validated);

        return redirect()->route('member.sacraments.index')
            ->with('success', 'Sacramental record added.');
    }

    public function edit(SacramentalRecord $sacrament)
    {
        $this->authorizeOwnership($sacrament);

        return view('member.sacraments.edit', ['record' => $sacrament]);
    }

    public function update(Request $request, SacramentalRecord $sacrament)
    {
        $this->authorizeOwnership($sacrament);

        $validated = $request->validate([
            'sacrament' => [
                'required',
                'in:baptism,confirmation,holy_communion,marriage,ordination',
                Rule::unique('sacramental_records')
                    ->where('member_id', $sacrament->member_id)
                    ->ignore($sacrament->id),
            ],
            'date' => ['nullable', 'date'],
            'parish' => ['nullable', 'string', 'max:255'],
            'priest' => ['nullable', 'string', 'max:255'],
            'certificate_number' => ['nullable', 'string', 'max:255'],
            'certificate' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        if ($request->hasFile('certificate')) {
            if ($sacrament->certificate_path) {
                Storage::disk('public')->delete($sacrament->certificate_path);
            }
            $validated['certificate_path'] = $request->file('certificate')->store('sacramental-certificates', 'public');
        }
        unset($validated['certificate']);

        $sacrament->update($validated);

        return redirect()->route('member.sacraments.index')
            ->with('success', 'Sacramental record updated.');
    }

    public function destroy(SacramentalRecord $sacrament)
    {
        $this->authorizeOwnership($sacrament);

        if ($sacrament->certificate_path) {
            Storage::disk('public')->delete($sacrament->certificate_path);
        }

        $sacrament->delete();

        return redirect()->route('member.sacraments.index')
            ->with('success', 'Sacramental record removed.');
    }

    private function authorizeOwnership(SacramentalRecord $record): void
    {
        if ($record->member_id !== Auth::guard('member')->id()) {
            abort(403);
        }
    }
}
