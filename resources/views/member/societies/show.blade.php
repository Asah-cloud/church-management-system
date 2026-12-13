<x-layouts.member>
    <div class="max-w-2xl">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Your Groups</p>
        <h2 class="font-display text-3xl mb-2">My Societies</h2>
        <p class="text-sm mb-8" style="color: var(--color-mist);">
            This was a one-time selection. Contact an admin if you need changes.
        </p>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-3">
            @foreach ($mySocieties as $society)
                <div class="hover-lift p-4 rounded-xl" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                    <p class="font-display font-semibold">{{ $society->name }}</p>
                    @if ($society->description)
                        <p class="text-sm text-gray-600 mb-2">{{ $society->description }}</p>
                    @endif
                    <p class="text-xs font-mono text-gray-400">
                        Started {{ \Carbon\Carbon::parse($society->pivot->date_started)->format('M j, Y') }}
                        @if ($society->pivot->is_current)
                            · <span style="color: var(--color-gold);">Currently active</span>
                        @elseif ($society->pivot->date_ended)
                            · Ended {{ \Carbon\Carbon::parse($society->pivot->date_ended)->format('M j, Y') }}
                        @endif
                    </p>
                    @if ($society->pivot->position_held)
                        <p class="text-xs font-mono text-gray-500 mb-1">Position: {{ $society->pivot->position_held }}</p>
                    @endif
                    @if ($society->pivot->membership_number)
                        <p class="text-xs font-mono text-gray-500 mb-1">Membership #: {{ $society->pivot->membership_number }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.member>