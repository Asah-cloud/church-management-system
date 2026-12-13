<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AgeGroupsChart;
use App\Filament\Widgets\EducationLevelsChart;
use App\Filament\Widgets\MembersByGenderChart;
use App\Filament\Widgets\MembersByMaritalStatusChart;
use App\Filament\Widgets\MembersByStatusChart;
use App\Filament\Widgets\MembershipTrendChart;
use App\Filament\Widgets\OccupationChart;
use App\Filament\Widgets\SacramentsChart;
use App\Filament\Widgets\SocietyMembershipChart;
use App\Models\Member;
use App\Models\MemberEducation;
use App\Models\Society;
use Filament\Pages\Page;

/**
 * Staff-only parish analytics page. It keeps database-specific calculations out
 * of the Blade template and uses portable date comparisons so the same report
 * works with local SQLite and production MySQL.
 */
class ParishReports extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Reports';

    protected static ?string $title = 'Parish Reports';

    protected string $view = 'filament.pages.parish-reports';

    public static function canAccess(): bool
    {
        return auth()->user()?->canViewParishReports() ?? false;
    }

    /**
     * All the aggregate stats the report page needs, computed here
     * and passed to the Blade view. Kept as one method so the view
     * stays simple and all the query logic lives in one place.
     */
    public function getStats(): array
    {
        $total = Member::count();
        $today = today();

        // Use regular date comparisons rather than database-specific age functions.
        // The application runs on SQLite locally and MySQL in production, so this
        // keeps the report portable between both databases.
        $ageThirteenDate = $today->copy()->subYears(13);
        $ageThirtySixDate = $today->copy()->subYears(36);
        $ageSixtyDate = $today->copy()->subYears(60);

        return [
            'total' => $total,

            'men' => Member::where('gender', 'male')->count(),
            'women' => Member::where('gender', 'female')->count(),

            // Age brackets, based on date_of_birth. Future dates are excluded.
            'children' => Member::whereNotNull('date_of_birth')
                ->whereDate('date_of_birth', '>', $ageThirteenDate)
                ->whereDate('date_of_birth', '<=', $today)
                ->count(),
            'youth' => Member::whereNotNull('date_of_birth')
                ->whereDate('date_of_birth', '>', $ageThirtySixDate)
                ->whereDate('date_of_birth', '<=', $ageThirteenDate)
                ->count(),
            'elderly' => Member::whereNotNull('date_of_birth')
                ->whereDate('date_of_birth', '<=', $ageSixtyDate)
                ->count(),

            'married' => Member::where('marital_status', 'married')->count(),
            'single' => Member::where('marital_status', 'single')->count(),

            'baptized' => Member::where('is_baptized', true)->count(),
            // Needs Confirmation: already baptized, but not yet confirmed
            'needs_confirmation' => Member::where('is_baptized', true)
                ->where('is_confirmed', false)
                ->count(),

            'new_members' => Member::where('created_at', '>=', now()->subDays(30))->count(),
            'inactive_members' => Member::where('membership_status', 'inactive')->count(),

            // Society membership: name + count of current members in each
            'societies' => Society::withCount(['members' => function ($query) {
                // withCount provides an Eloquent query builder, not the relation
                // instance, so qualify the pivot-table column directly.
                $query->where('member_society.is_current', true);
            }])->orderByDesc('members_count')->get(),

            // Education levels: group by highest qualification across all education records
            'education_levels' => MemberEducation::selectRaw('level, count(distinct member_id) as total')
                ->groupBy('level')
                ->orderByDesc('total')
                ->get(),

            // Top 10 occupations (skipping blanks)
            'occupations' => Member::whereNotNull('occupation')
                ->where('occupation', '!=', '')
                ->selectRaw('occupation, count(*) as total')
                ->groupBy('occupation')
                ->orderByDesc('total')
                ->limit(10)
                ->get(),
        ];
    }

    /**
     * Charts belong to this dedicated reports page rather than the Filament
     * dashboard, keeping the everyday admin home page focused and uncluttered.
     */
    protected function getHeaderWidgets(): array
    {
        return [
            MembersByGenderChart::class,
            MembersByMaritalStatusChart::class,
            MembersByStatusChart::class,
            AgeGroupsChart::class,
            SacramentsChart::class,
            MembershipTrendChart::class,
            SocietyMembershipChart::class,
            EducationLevelsChart::class,
            OccupationChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 2,
        ];
    }
}
