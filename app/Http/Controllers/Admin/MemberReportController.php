<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MemberReportController extends Controller
{
    /**
     * Generates a PDF listing members matching a named report category.
     * Each category encapsulates its own filtering logic, so the route
     * only needs to know the category name (e.g. ?category=single).
     */
    public function download(Request $request)
    {
        abort_unless($request->user()?->canViewParishReports(), 403);

        $category = $request->query('category', 'all');

        [$query, $title] = $this->buildQuery($category);

        $members = $query->orderBy('surname')->get();

        $pdf = Pdf::loadView('reports.members-pdf', [
            'members' => $members,
            'title' => $title,
        ]);

        return $pdf->download(str($title)->slug().'-report.pdf');
    }

    /**
     * Maps a report category key to its query + display title.
     * Add a new 'case' here any time a new report category is needed.
     */
    private function buildQuery(string $category): array
    {
        return match ($category) {
            'single' => [Member::where('marital_status', 'single'), 'Single Members'],
            'married' => [Member::where('marital_status', 'married'), 'Married Members'],

            'men' => [Member::where('gender', 'male'), 'Men'],
            'women' => [Member::where('gender', 'female'), 'Women'],

            'children' => [
                Member::whereNotNull('date_of_birth')
                    ->whereRaw("CAST((julianday('now') - julianday(date_of_birth)) / 365.25 AS INTEGER) <= 12"),
                'Children (0–12)',
            ],
            'youth' => [
                Member::whereNotNull('date_of_birth')
                    ->whereRaw("CAST((julianday('now') - julianday(date_of_birth)) / 365.25 AS INTEGER) BETWEEN 13 AND 35"),
                'Youth (13–35)',
            ],
            'elderly' => [
                Member::whereNotNull('date_of_birth')
                    ->whereRaw("CAST((julianday('now') - julianday(date_of_birth)) / 365.25 AS INTEGER) >= 60"),
                'Elderly Members (60+)',
            ],

            'baptized' => [Member::where('is_baptized', true), 'Baptized Members'],
            'needs_confirmation' => [
                Member::where('is_baptized', true)->where('is_confirmed', false),
                'Members Needing Confirmation',
            ],

            'new_members' => [Member::where('created_at', '>=', now()->subDays(30)), 'New Members (Last 30 Days)'],
            'inactive' => [Member::where('membership_status', 'inactive'), 'Inactive Members'],

            default => [Member::query(), 'All Members'],
        };
    }
}
