<x-filament-panels::page>
    @php
        $stats = $this->getStats();

        $reportGroups = [
            'Member lists' => [
                'all' => ['label' => 'All Members', 'description' => 'Complete parish register'],
                'new_members' => ['label' => 'New Members', 'description' => 'Joined in the last 30 days'],
                'inactive' => ['label' => 'Inactive Members', 'description' => 'Members marked inactive'],
            ],
            'Demographics' => [
                'men' => ['label' => 'Men', 'description' => 'Male members'],
                'women' => ['label' => 'Women', 'description' => 'Female members'],
                'single' => ['label' => 'Single Members', 'description' => 'Members recorded as single'],
                'married' => ['label' => 'Married Members', 'description' => 'Members recorded as married'],
            ],
            'Pastoral care' => [
                'children' => ['label' => 'Children (0-12)', 'description' => 'Members aged 12 and under'],
                'youth' => ['label' => 'Youth (13-35)', 'description' => 'Members aged 13 to 35'],
                'elderly' => ['label' => 'Elderly (60+)', 'description' => 'Members aged 60 and above'],
                'baptized' => ['label' => 'Baptized Members', 'description' => 'Members with baptism recorded'],
                'needs_confirmation' => ['label' => 'Needs Confirmation', 'description' => 'Baptized but not confirmed'],
            ],
        ];

        $summaryRows = [
            ['metric' => 'Total Parishioners', 'value' => $stats['total'], 'description' => 'All registered members'],
            ['metric' => 'New Members', 'value' => $stats['new_members'], 'description' => 'Joined in the last 30 days'],
            ['metric' => 'Baptized Members', 'value' => $stats['baptized'], 'description' => 'Baptism recorded in the system'],
            ['metric' => 'Needs Attention', 'value' => $stats['inactive_members'] + $stats['needs_confirmation'], 'description' => 'Inactive or awaiting confirmation'],
        ];

        $demographicRows = [
            ['metric' => 'Men', 'value' => $stats['men']],
            ['metric' => 'Women', 'value' => $stats['women']],
            ['metric' => 'Married', 'value' => $stats['married']],
            ['metric' => 'Single', 'value' => $stats['single']],
            ['metric' => 'Children (0-12)', 'value' => $stats['children']],
            ['metric' => 'Youth (13-35)', 'value' => $stats['youth']],
            ['metric' => 'Elderly (60+)', 'value' => $stats['elderly']],
        ];

        $pastoralRows = [
            ['metric' => 'Awaiting Confirmation', 'value' => $stats['needs_confirmation'], 'description' => 'Baptized members not yet confirmed'],
            ['metric' => 'Inactive Members', 'value' => $stats['inactive_members'], 'description' => 'Members who may need pastoral outreach'],
            ['metric' => 'Elderly Members', 'value' => $stats['elderly'], 'description' => 'Members aged 60 and above'],
        ];
    @endphp

    <style>
        .report-table {
            border-collapse: collapse;
            border: 1px solid rgb(229 231 235);
        }

        .report-table th,
        .report-table td {
            border: 1px solid rgb(229 231 235);
            padding: 0.875rem 1rem;
            vertical-align: middle;
        }

        .report-table th {
            background: rgb(249 250 251);
        }

        .dark .report-table,
        .dark .report-table th,
        .dark .report-table td {
            border-color: rgb(255 255 255 / 0.12);
        }

        .dark .report-table th {
            background: rgb(255 255 255 / 0.05);
        }
    </style>

    <div class="space-y-6">
        <x-filament::section>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-primary-600 dark:text-primary-400">Parish intelligence</p>
                    <h2 class="mt-1 text-xl font-semibold text-gray-950 dark:text-white">Reports centre</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Review parish data, plan follow-up, and download focused member lists.</p>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Updated {{ now()->format('j M Y') }}</p>
            </div>
        </x-filament::section>

        <x-filament::section heading="Parish summary" description="A high-level view of the current parish register." collapsible persist-collapsed>
            <div class="overflow-x-auto">
                <table class="report-table w-full text-sm">
                    <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                        <tr>
                            <th class="pb-3 font-medium">Metric</th>
                            <th class="pb-3 text-right font-medium">Members</th>
                            <th class="pb-3 pl-6 font-medium">Meaning</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @foreach ($summaryRows as $row)
                            <tr>
                                <td class="py-3 font-medium text-gray-950 dark:text-white">{{ $row['metric'] }}</td>
                                <td class="py-3 text-right font-semibold text-gray-950 dark:text-white">{{ number_format($row['value']) }}</td>
                                <td class="py-3 pl-6 text-gray-500 dark:text-gray-400">{{ $row['description'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-filament::section heading="Member demographics" description="Member counts by gender, marital status, and age group." collapsible collapsed persist-collapsed>
                <div class="overflow-x-auto">
                    <table class="report-table w-full text-sm">
                        <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <tr>
                                <th class="pb-3 font-medium">Group</th>
                                <th class="pb-3 text-right font-medium">Members</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @foreach ($demographicRows as $row)
                                <tr>
                                    <td class="py-3 font-medium text-gray-950 dark:text-white">{{ $row['metric'] }}</td>
                                    <td class="py-3 text-right text-gray-600 dark:text-gray-300">{{ number_format($row['value']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::section>

            <x-filament::section heading="Pastoral follow-up" description="Groups that may need formation or outreach." collapsible collapsed persist-collapsed>
                <div class="overflow-x-auto">
                    <table class="report-table w-full text-sm">
                        <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <tr>
                                <th class="pb-3 font-medium">Group</th>
                                <th class="pb-3 text-right font-medium">Members</th>
                                <th class="pb-3 pl-6 font-medium">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @foreach ($pastoralRows as $row)
                                <tr>
                                    <td class="py-3 font-medium text-gray-950 dark:text-white">{{ $row['metric'] }}</td>
                                    <td class="py-3 text-right text-gray-600 dark:text-gray-300">{{ number_format($row['value']) }}</td>
                                    <td class="py-3 pl-6 text-gray-500 dark:text-gray-400">{{ $row['description'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <x-filament::section heading="Society membership" description="Current active members by society." collapsible collapsed persist-collapsed>
                <div class="overflow-x-auto">
                    <table class="report-table w-full text-sm">
                        <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <tr>
                                <th class="pb-3 font-medium">Society</th>
                                <th class="pb-3 text-right font-medium">Active members</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @forelse ($stats['societies'] as $society)
                                <tr>
                                    <td class="py-3 font-medium text-gray-950 dark:text-white">{{ $society->name }}</td>
                                    <td class="py-3 text-right text-gray-600 dark:text-gray-300">{{ number_format($society->members_count) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-6 text-center text-gray-400">No society memberships recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>

            <x-filament::section heading="Education levels" description="Members grouped by recorded education level." collapsible collapsed persist-collapsed>
                <div class="overflow-x-auto">
                    <table class="report-table w-full text-sm">
                        <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                            <tr>
                                <th class="pb-3 font-medium">Level</th>
                                <th class="pb-3 text-right font-medium">Members</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @forelse ($stats['education_levels'] as $row)
                                <tr>
                                    <td class="py-3 font-medium text-gray-950 dark:text-white">{{ ucfirst($row->level) }}</td>
                                    <td class="py-3 text-right text-gray-600 dark:text-gray-300">{{ number_format($row->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-6 text-center text-gray-400">No education records yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        </div>

        <x-filament::section heading="Top occupations" description="The ten most common occupations recorded for members." collapsible collapsed persist-collapsed>
            <div class="overflow-x-auto">
                <table class="report-table w-full text-sm">
                    <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                        <tr>
                            <th class="pb-3 font-medium">Occupation</th>
                            <th class="pb-3 text-right font-medium">Members</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($stats['occupations'] as $row)
                            <tr>
                                <td class="py-3 font-medium text-gray-950 dark:text-white">{{ $row->occupation }}</td>
                                <td class="py-3 text-right text-gray-600 dark:text-gray-300">{{ number_format($row->total) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-6 text-center text-gray-400">No occupation data recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section heading="Download reports" description="Generate a PDF member list for a selected category." collapsible collapsed persist-collapsed>
            <div class="overflow-x-auto">
                <table class="report-table w-full text-sm">
                    <thead class="border-b border-gray-200 text-left text-xs uppercase tracking-wide text-gray-500 dark:border-white/10 dark:text-gray-400">
                        <tr>
                            <th class="pb-3 font-medium">Category</th>
                            <th class="pb-3 font-medium">Report</th>
                            <th class="pb-3 font-medium">Description</th>
                            <th class="pb-3 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @foreach ($reportGroups as $groupName => $reports)
                            @foreach ($reports as $key => $report)
                                <tr>
                                    <td class="py-3 text-gray-500 dark:text-gray-400">{{ $groupName }}</td>
                                    <td class="py-3 font-medium text-gray-950 dark:text-white">{{ $report['label'] }}</td>
                                    <td class="py-3 text-gray-500 dark:text-gray-400">{{ $report['description'] }}</td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.reports.members.download', ['category' => $key]) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg bg-primary-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-primary-500">
                                            <x-filament::icon icon="heroicon-o-arrow-down-tray" class="h-4 w-4" />
                                            PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
