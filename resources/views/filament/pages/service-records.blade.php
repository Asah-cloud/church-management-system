<x-filament-panels::page>
    @php($records = $this->getRecords())

    <style>
        .service-records-table {
            border-collapse: collapse;
            border: 1px solid rgb(229 231 235);
        }

        .service-records-table th,
        .service-records-table td {
            border: 1px solid rgb(229 231 235);
            padding: 0.875rem 1rem;
            vertical-align: top;
        }

        .service-records-table th {
            background: rgb(249 250 251);
        }

        .dark .service-records-table,
        .dark .service-records-table th,
        .dark .service-records-table td {
            border-color: rgb(255 255 255 / 0.12);
        }

        .dark .service-records-table th {
            background: rgb(255 255 255 / 0.05);
        }

        @media print {
            .fi-sidebar,
            .fi-topbar,
            .fi-breadcrumbs,
            .service-records-actions,
            .service-records-filters {
                display: none !important;
            }
        }
    </style>

    <div class="space-y-6">
        <x-filament::section>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-primary-600 dark:text-primary-400">Member history</p>
                    <h2 class="mt-1 text-xl font-semibold text-gray-950 dark:text-white">Society &amp; Ministry Service Records</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Review roles, periods of service, and achievements recorded by members.</p>
                </div>
                <div class="service-records-actions flex flex-wrap gap-3">
                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-white/15 dark:text-gray-200 dark:hover:bg-white/5">
                        <x-filament::icon icon="heroicon-o-printer" class="h-4 w-4" />
                        Print
                    </button>
                    <button type="button" wire:click="downloadCsv" wire:loading.attr="disabled" class="inline-flex items-center gap-2 rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-500 disabled:cursor-wait disabled:opacity-70">
                        <x-filament::icon icon="heroicon-o-arrow-down-tray" class="h-4 w-4" />
                        Export CSV
                    </button>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section class="service-records-filters" heading="Filter records" description="Open this section to search or narrow the service history." collapsible collapsed persist-collapsed>
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-200">Record type</span>
                    <select wire:model.live="type" class="w-full rounded-lg border-gray-300 text-sm shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white">
                        <option value="all">All records</option>
                        <option value="society">Society notes</option>
                        <option value="ministry">Ministry notes</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-200">Search</span>
                    <input wire:model.live.debounce.350ms="search" type="search" placeholder="Member, Parish ID, group, role..." class="w-full rounded-lg border-gray-300 text-sm shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white">
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-200">Date started from</span>
                    <input wire:model.live="from" type="date" class="w-full rounded-lg border-gray-300 text-sm shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white">
                </label>
                <label class="block">
                    <span class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-200">Date started until</span>
                    <input wire:model.live="until" type="date" class="w-full rounded-lg border-gray-300 text-sm shadow-sm dark:border-white/10 dark:bg-white/5 dark:text-white">
                </label>
            </div>
            <button type="button" wire:click="resetFilters" class="mt-5 rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-white/15 dark:text-gray-200 dark:hover:bg-white/5">Clear filters</button>
        </x-filament::section>

        <x-filament::section heading="Service records" :description="number_format($records->count()).' record(s) matching the current filters.'" collapsible persist-collapsed>
            <div class="overflow-x-auto">
                <table class="service-records-table min-w-[1050px] w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="font-medium">Member</th>
                            <th class="font-medium">Parish ID</th>
                            <th class="font-medium">Record Type</th>
                            <th class="font-medium">Society / Ministry</th>
                            <th class="font-medium">Position Held</th>
                            <th class="whitespace-nowrap font-medium">Date Started</th>
                            <th class="whitespace-nowrap font-medium">Date Ended</th>
                            <th class="min-w-80 font-medium">Achievements</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr class="align-top text-gray-700 dark:text-gray-200">
                                <td class="font-medium text-gray-950 dark:text-white">{{ $record['member_name'] }}</td>
                                <td class="font-mono text-xs">{{ $record['parish_id'] ?: '—' }}</td>
                                <td>{{ $record['type'] }}</td>
                                <td class="font-medium text-gray-950 dark:text-white">{{ $record['group'] }}</td>
                                <td>{{ $record['position_held'] }}</td>
                                <td class="whitespace-nowrap">{{ $record['date_started']->format('j F Y') }}</td>
                                <td class="whitespace-nowrap">{{ $record['date_ended']?->format('j F Y') ?? 'Present' }}</td>
                                <td class="whitespace-pre-line text-gray-600 dark:text-gray-300">{{ $record['achievements'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-10 text-center text-sm text-gray-500 dark:text-gray-400">No service records match the current filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
