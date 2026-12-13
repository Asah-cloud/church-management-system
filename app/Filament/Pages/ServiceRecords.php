<?php

namespace App\Filament\Pages;

use App\Models\MinistryServiceNote;
use App\Models\SocietyServiceNote;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Combines Society Notes and Ministry Notes into one searchable staff report.
 * Society Secretaries are restricted to their assigned society's records and
 * do not receive ministry records, even through export or direct URL access.
 */
class ServiceRecords extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Service Records';

    protected static ?string $title = 'Service Records';

    protected string $view = 'filament.pages.service-records';

    public static function canAccess(): bool
    {
        return auth()->user()?->canViewServiceRecords() ?? false;
    }

    public string $type = 'all';

    public string $search = '';

    public ?string $from = null;

    public ?string $until = null;

    public function resetFilters(): void
    {
        $this->type = 'all';
        $this->search = '';
        $this->from = null;
        $this->until = null;
    }

    /**
     * Normalise the two different note models to one common array shape before
     * applying filters. This lets the screen and CSV export use identical data.
     */
    public function getRecords(): Collection
    {
        $records = collect();

        if ($this->type !== 'ministry') {
            $records = $records->merge($this->societyRecords());
        }

        if ($this->type !== 'society' && ! $this->isLimitedToAssignedSociety()) {
            $records = $records->merge($this->ministryRecords());
        }

        $search = Str::lower(trim($this->search));

        return $records
            ->filter(function (array $record) use ($search): bool {
                if ($this->from && $record['date_started']->toDateString() < $this->from) {
                    return false;
                }

                if ($this->until && $record['date_started']->toDateString() > $this->until) {
                    return false;
                }

                if ($search === '') {
                    return true;
                }

                return str_contains(Str::lower(implode(' ', [
                    $record['member_name'],
                    $record['parish_id'] ?? '',
                    $record['type'],
                    $record['group'],
                    $record['position_held'],
                    $record['achievements'],
                ])), $search);
            })
            ->sortByDesc('date_started')
            ->values();
    }

    /**
     * Stream the filtered result rather than writing a temporary file to disk.
     * The export therefore obeys the same role scope as the visible table.
     */
    public function downloadCsv()
    {
        $records = $this->getRecords();

        return response()->streamDownload(function () use ($records): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, [
                'Member',
                'Parish ID',
                'Record Type',
                'Society or Ministry',
                'Position Held',
                'Date Started',
                'Date Ended',
                'Achievements',
            ]);

            foreach ($records as $record) {
                fputcsv($output, [
                    $record['member_name'],
                    $record['parish_id'],
                    $record['type'],
                    $record['group'],
                    $record['position_held'],
                    $record['date_started']->format('j F Y'),
                    $record['date_ended']?->format('j F Y') ?? 'Present',
                    $record['achievements'],
                ]);
            }

            fclose($output);
        }, 'service-records-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function societyRecords(): Collection
    {
        return SocietyServiceNote::query()
            ->with(['member', 'society'])
            ->when(
                $this->isLimitedToAssignedSociety(),
                fn ($query) => $query->where('society_id', auth()->user()->assigned_society_id),
            )
            ->get()
            ->map(fn (SocietyServiceNote $note): array => [
                'type' => 'Society',
                'member_name' => $note->member->full_name,
                'parish_id' => $note->member->parish_id,
                'group' => $note->society->name,
                'position_held' => $note->position_held,
                'date_started' => $note->date_started,
                'date_ended' => $note->date_ended,
                'achievements' => $note->achievements,
            ]);
    }

    private function ministryRecords(): Collection
    {
        return MinistryServiceNote::query()
            ->with(['member', 'ministry'])
            ->get()
            ->map(fn (MinistryServiceNote $note): array => [
                'type' => 'Ministry',
                'member_name' => $note->member->full_name,
                'parish_id' => $note->member->parish_id,
                'group' => $note->ministry->name,
                'position_held' => $note->position_held,
                'date_started' => $note->date_started,
                'date_ended' => $note->date_ended,
                'achievements' => $note->achievements,
            ]);
    }

    private function isLimitedToAssignedSociety(): bool
    {
        return auth()->user()?->isSocietySecretary() ?? false;
    }
}
