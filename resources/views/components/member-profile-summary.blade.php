@props(['member', 'isAdmin' => false])

<style>
    .member-profile-summary { max-width: 1100px; margin: 0 auto 32px; color: #1f2937; font-family: Arial, sans-serif; }
    .member-profile-summary * { box-sizing: border-box; }
    .member-profile-summary .mps-paper { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; }
    .member-profile-summary .mps-header { display: flex; gap: 20px; align-items: center; padding: 26px; color: #fff; background: #172033; }
    .member-profile-summary .mps-photo { width: 88px; height: 88px; flex: 0 0 88px; border: 3px solid #d4a853; border-radius: 50%; object-fit: cover; background: #ffffff; }
    .member-profile-summary .mps-avatar { display: flex; align-items: center; justify-content: center; color: #172033; font-size: 30px; font-weight: bold; }
    .member-profile-summary .mps-eyebrow { margin: 0; color: #e9c878; font-size: 10px; font-weight: bold; letter-spacing: 1.2px; text-transform: uppercase; }
    .member-profile-summary .mps-header h1 { margin: 5px 0; font-size: 25px; }
    .member-profile-summary .mps-meta { margin: 0; color: #d1d5db; font-size: 12px; }
    .member-profile-summary .mps-status { display: inline-block; margin-top: 8px; padding: 4px 8px; color: #172033; background: #f6e5b6; border-radius: 999px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
    .member-profile-summary .mps-content { padding: 22px; }
    .member-profile-summary .mps-section { margin-bottom: 22px; break-inside: avoid; }
    .member-profile-summary .mps-section h2 { margin: 0 0 9px; padding-bottom: 7px; color: #172033; border-bottom: 2px solid #d4a853; font-size: 14px; }
    .member-profile-summary .mps-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid #e5e7eb; border-left: 1px solid #e5e7eb; }
    .member-profile-summary .mps-field { min-height: 55px; padding: 10px 12px; border-right: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; }
    .member-profile-summary .mps-field-wide { grid-column: 1 / -1; }
    .member-profile-summary .mps-label { display: block; margin-bottom: 4px; color: #6b7280; font-size: 9px; font-weight: bold; letter-spacing: .7px; text-transform: uppercase; }
    .member-profile-summary .mps-value { color: #111827; font-size: 12px; line-height: 1.45; white-space: pre-line; }
    .member-profile-summary .mps-table { width: 100%; border-collapse: collapse; font-size: 11px; }
    .member-profile-summary .mps-table th { padding: 8px; color: #fff; background: #172033; font-size: 9px; text-align: left; text-transform: uppercase; }
    .member-profile-summary .mps-table td { padding: 8px; border: 1px solid #e5e7eb; vertical-align: top; }
    .member-profile-summary .mps-table tr:nth-child(even) td { background: #f9fafb; }
    .member-profile-summary .mps-empty { padding: 12px; color: #6b7280; border: 1px solid #e5e7eb; font-size: 11px; font-style: italic; }
    .member-profile-summary .mps-footer { padding: 13px 22px; color: #6b7280; background: #f9fafb; border-top: 1px solid #e5e7eb; font-size: 9px; }
    @media (max-width: 680px) {
        .member-profile-summary .mps-grid { grid-template-columns: 1fr; }
        .member-profile-summary .mps-field-wide { grid-column: auto; }
        .member-profile-summary .mps-header { align-items: flex-start; }
    }
    @media print {
        @page { margin: 12mm; }
        .profile-print-controls { display: none !important; }
        .member-profile-summary { max-width: none; margin: 0; }
        .member-profile-summary .mps-paper { border: 0; border-radius: 0; }
        .member-profile-summary .mps-header { padding: 16px; }
        .member-profile-summary .mps-content { padding: 16px; }
        .member-profile-summary .mps-section { margin-bottom: 15px; }
    }
</style>

<article class="member-profile-summary">
    <div class="mps-paper">
        <header class="mps-header">
            @if ($member->photo)
                <img class="mps-photo" src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->full_name }}">
            @else
                <div class="mps-photo mps-avatar">{{ strtoupper(substr($member->first_name, 0, 1)) }}</div>
            @endif
            <div>
                <p class="mps-eyebrow">Member Profile Summary</p>
                <h1>{{ $member->full_name }}</h1>
                <p class="mps-meta">Parish ID: {{ $member->parish_id ?? 'Not assigned' }} · System ID: {{ $member->global_member_id ?? 'Not assigned' }}</p>
                <span class="mps-status">{{ str_replace('_', ' ', $member->membership_status) }}</span>
            </div>
        </header>

        <div class="mps-content">
            <section class="mps-section">
                <h2>Personal Information</h2>
                <div class="mps-grid">
                    <div class="mps-field"><span class="mps-label">Full Name</span><span class="mps-value">{{ $member->full_name }}</span></div>
                    <div class="mps-field"><span class="mps-label">Date of Birth</span><span class="mps-value">{{ $member->date_of_birth?->format('j M Y') ?? '—' }}@if ($member->date_of_birth) ({{ $member->date_of_birth->age }} years) @endif</span></div>
                    <div class="mps-field"><span class="mps-label">Gender</span><span class="mps-value">{{ $member->gender ? ucfirst($member->gender) : '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Nationality</span><span class="mps-value">{{ $member->nationality ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Marital Status</span><span class="mps-value">{{ $member->marital_status ? ucfirst($member->marital_status) : '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Date Joined Parish</span><span class="mps-value">{{ $member->join_date?->format('j M Y') ?? '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Occupation</span><span class="mps-value">{{ $member->occupation ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Profession</span><span class="mps-value">{{ $member->profession ?: '—' }}</span></div>
                </div>
            </section>

            <section class="mps-section">
                <h2>Contact Information</h2>
                <div class="mps-grid">
                    <div class="mps-field"><span class="mps-label">Email Address</span><span class="mps-value">{{ $member->email }}</span></div>
                    <div class="mps-field"><span class="mps-label">Primary Phone</span><span class="mps-value">{{ $member->phone ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Alternative Phone</span><span class="mps-value">{{ $member->alternative_phone ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">GPS Address</span><span class="mps-value">{{ $member->gps_address ?: '—' }}</span></div>
                    <div class="mps-field mps-field-wide"><span class="mps-label">Residential Address</span><span class="mps-value">{{ $member->address ?: '—' }}</span></div>
                </div>
            </section>

            <section class="mps-section">
                <h2>Church Information</h2>
                <div class="mps-grid">
                    <div class="mps-field"><span class="mps-label">Small Christian Community</span><span class="mps-value">{{ $member->scc_label ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Mass Centre</span><span class="mps-value">{{ $member->mass_centre ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Home Station</span><span class="mps-value">{{ $member->home_station ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Church Marriage Status</span><span class="mps-value">{{ $member->church_marriage_status ? ucfirst(str_replace('_', ' ', $member->church_marriage_status)) : '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Baptized</span><span class="mps-value">{{ $member->is_baptized ? 'Yes' : 'No' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Confirmed</span><span class="mps-value">{{ $member->is_confirmed ? 'Yes' : 'No' }}</span></div>
                    <div class="mps-field"><span class="mps-label">First Holy Communion</span><span class="mps-value">{{ $member->first_holy_communion ? 'Yes' : 'No' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Church Marriage Date</span><span class="mps-value">{{ $member->date_of_marriage?->format('j M Y') ?? '—' }}</span></div>
                </div>
            </section>

            <section class="mps-section">
                <h2>Family and Emergency Contact</h2>
                <div class="mps-grid">
                    <div class="mps-field"><span class="mps-label">Father's Name</span><span class="mps-value">{{ $member->father_name ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Mother's Name</span><span class="mps-value">{{ $member->mother_name ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Spouse</span><span class="mps-value">{{ $member->spouse_name ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Number of Children</span><span class="mps-value">{{ $member->number_of_children ?? '—' }}</span></div>
                    <div class="mps-field mps-field-wide"><span class="mps-label">Children's Names</span><span class="mps-value">{{ $member->children_names ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Emergency Contact</span><span class="mps-value">{{ $member->emergency_contact_name ?: '—' }}</span></div>
                    <div class="mps-field"><span class="mps-label">Emergency Contact Details</span><span class="mps-value">{{ $member->emergency_contact_relationship ?: '—' }}@if ($member->emergency_contact_phone) · {{ $member->emergency_contact_phone }} @endif</span></div>
                </div>
            </section>

            <section class="mps-section">
                <h2>Education</h2>
                @forelse ($member->educations as $education)
                    @if ($loop->first)
                        <table class="mps-table"><thead><tr><th>Institution</th><th>Level / Qualification</th><th>Field of Study</th><th>Years</th></tr></thead><tbody>
                    @endif
                    <tr><td>{{ $education->institution_name }}</td><td>{{ ucfirst($education->level) }}@if ($education->qualification_obtained)<br>{{ $education->qualification_obtained }}@endif</td><td>{{ $education->field_of_study ?: '—' }}</td><td>{{ $education->start_year ?: '—' }} – {{ $education->end_year ?: 'Present' }}</td></tr>
                    @if ($loop->last)</tbody></table>@endif
                @empty
                    <div class="mps-empty">No education records have been added yet.</div>
                @endforelse
            </section>

            <section class="mps-section">
                <h2>Societies, Ministries and Committees</h2>
                <table class="mps-table">
                    <thead><tr><th>Type</th><th>Name</th><th>Position / Status</th><th>Period</th></tr></thead>
                    <tbody>
                        @forelse ($member->societies as $society)
                            <tr><td>Society</td><td>{{ $society->name }}</td><td>{{ $society->pivot->position_held ?: 'Member' }} · {{ $society->pivot->is_current ? 'Current' : 'Past' }}</td><td>{{ $society->pivot->date_started ?: '—' }} – {{ $society->pivot->date_ended ?: 'Present' }}</td></tr>
                        @empty
                        @endforelse
                        @foreach ($member->ministries as $ministry)
                            <tr><td>Ministry</td><td>{{ $ministry->name }}</td><td>{{ $ministry->pivot->is_current ? 'Current' : 'Past' }}</td><td>{{ $ministry->pivot->date_started ?: '—' }} – {{ $ministry->pivot->date_ended ?: 'Present' }}</td></tr>
                        @endforeach
                        @foreach ($member->committees as $committee)
                            <tr><td>Committee</td><td>{{ $committee->name }}</td><td>{{ $committee->pivot->is_current ? 'Current' : 'Past' }}</td><td>{{ $committee->pivot->date_started ?: '—' }} – {{ $committee->pivot->date_ended ?: 'Present' }}</td></tr>
                        @endforeach
                        @if ($member->societies->isEmpty() && $member->ministries->isEmpty() && $member->committees->isEmpty())
                            <tr><td colspan="4" class="mps-empty">No society, ministry or committee memberships recorded.</td></tr>
                        @endif
                    </tbody>
                </table>
            </section>

            <section class="mps-section">
                <h2>Society Service Notes</h2>
                <table class="mps-table">
                    <thead><tr><th>Society</th><th>Position Held</th><th>Period</th><th>Achievements</th></tr></thead>
                    <tbody>
                        @forelse ($member->societyServiceNotes as $note)
                            <tr><td>{{ $note->society?->name ?? 'Society removed' }}</td><td>{{ $note->position_held }}</td><td>{{ $note->date_started?->format('j M Y') ?? '-' }} - {{ $note->date_ended?->format('j M Y') ?? 'Present' }}</td><td>{{ $note->achievements }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="mps-empty">No society service notes have been added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="mps-section">
                <h2>Sacramental Records</h2>
                <table class="mps-table">
                    <thead><tr><th>Sacrament</th><th>Date</th><th>Parish</th><th>Priest</th><th>Certificate No.</th></tr></thead>
                    <tbody>
                        @forelse ($member->sacramentalRecords as $record)
                            @if ($record->sacrament === 'holy_communion')
                                <tr><td>First Holy Communion</td><td>{{ $record->date?->format('j M Y') ?? '—' }}</td><td>{{ $record->parish ?: '—' }}</td><td>{{ $record->priest ?: '—' }}</td><td>{{ $record->certificate_number ?: '—' }}</td></tr>
                            @else
                            <tr><td>{{ ucfirst(str_replace('_', ' ', $record->sacrament)) }}</td><td>{{ $record->date?->format('j M Y') ?? '—' }}</td><td>{{ $record->parish ?: '—' }}</td><td>{{ $record->priest ?: '—' }}</td><td>{{ $record->certificate_number ?: '—' }}</td></tr>
                            @endif
                        @empty
                            <tr><td colspan="5" class="mps-empty">No sacramental records have been added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="mps-section">
                <h2>Family Connections</h2>
                <table class="mps-table">
                    <thead><tr><th>Connection</th><th>Person</th><th>Relationship</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($member->familyLinksAsHead as $link)
                            <tr><td>Added by member</td><td>{{ $link->relatedMember?->full_name ?? $link->invited_name }}@if ($link->invited_phone)<br>{{ $link->invited_phone }}@endif</td><td>{{ ucfirst($link->relationship) }}</td><td>{{ $link->is_fully_confirmed ? 'Confirmed' : 'Awaiting confirmation' }}</td></tr>
                        @endforeach
                        @foreach ($member->familyLinksAsRelated as $link)
                            <tr><td>Added by {{ $link->head?->full_name ?? 'another member' }}</td><td>{{ $member->full_name }}</td><td>{{ ucfirst($link->relationship) }}</td><td>{{ $link->is_fully_confirmed ? 'Confirmed' : 'Awaiting confirmation' }}</td></tr>
                        @endforeach
                        @foreach ($member->familyDependents as $dependent)
                            <tr><td>Manual child / dependent</td><td>{{ $dependent->full_name }}</td><td>{{ ucfirst($dependent->relationship) }}@if ($dependent->date_of_birth)<br>Born {{ $dependent->date_of_birth->format('j M Y') }}@endif</td><td>Family record only</td></tr>
                        @endforeach
                        @if ($member->familyLinksAsHead->isEmpty() && $member->familyLinksAsRelated->isEmpty() && $member->familyDependents->isEmpty())
                            <tr><td colspan="4" class="mps-empty">No family connections recorded.</td></tr>
                        @endif
                    </tbody>
                </table>
            </section>

            <section class="mps-section">
                <h2>Giving History</h2>
                <table class="mps-table">
                    <thead><tr><th>Date</th><th>Receipt</th><th>Category</th><th>Method</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse ($member->donations as $donation)
                            <tr><td>{{ $donation->date?->format('j M Y') ?? '—' }}</td><td>{{ $donation->receipt_number }}</td><td>{{ \App\Models\Donation::CATEGORIES[$donation->category] ?? ucfirst(str_replace('_', ' ', $donation->category)) }}</td><td>{{ \App\Models\Donation::PAYMENT_METHODS[$donation->payment_method] ?? ucfirst(str_replace('_', ' ', $donation->payment_method)) }}</td><td>GH₵{{ number_format((float) $donation->amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="mps-empty">No giving records are linked to this member.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            @if ($isAdmin)
                <section class="mps-section">
                    <h2>Staff Review</h2>
                    <div class="mps-grid">
                        <div class="mps-field"><span class="mps-label">Review Status</span><span class="mps-value">{{ $member->needs_review ? 'Needs review' : 'Reviewed' }}</span></div>
                        <div class="mps-field"><span class="mps-label">Last Reviewed</span><span class="mps-value">{{ $member->profile_reviewed_at?->format('j M Y, g:i A') ?? '—' }}@if ($member->reviewedBy) by {{ $member->reviewedBy->name }} @endif</span></div>
                        <div class="mps-field mps-field-wide"><span class="mps-label">Review Notes</span><span class="mps-value">{{ $member->review_notes ?: '—' }}</span></div>
                    </div>
                </section>
            @endif
        </div>

        <footer class="mps-footer">Profile generated {{ now()->format('j M Y, g:i A') }} · Parish ID {{ $member->parish_id ?? '—' }} · System ID {{ $member->global_member_id ?? '—' }}</footer>
    </div>
</article>
