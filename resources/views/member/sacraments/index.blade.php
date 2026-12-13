<x-layouts.member>
    <div class="max-w-3xl">
        <div class="flex justify-between items-center mb-2">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Sacred Milestones</p>
                <h2 class="font-display text-3xl">Sacramental Records</h2>
            </div>
            <a href="{{ route('member.sacraments.create') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-transform hover:scale-105"
               style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                + Add Record
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6 mb-2 p-4 rounded-lg text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-3 mt-6">
            @forelse ($records as $record)
                <div class="hover-lift p-4 rounded-xl flex justify-between items-start" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                    <div>
                        <p class="font-display font-semibold">{{ $record->sacrament_label }}</p>
                        @if ($record->date)
                            <p class="text-xs font-mono text-gray-400 mt-1">{{ $record->date->format('M j, Y') }}</p>
                        @endif
                        @if ($record->parish)
                            <p class="text-sm text-gray-600">Parish: {{ $record->parish }}</p>
                        @endif
                        @if ($record->priest)
                            <p class="text-sm text-gray-600">Priest: {{ $record->priest }}</p>
                        @endif
                        @if ($record->certificate_number)
                            <p class="text-xs text-gray-500">Cert #: {{ $record->certificate_number }}</p>
                        @endif
                        @if ($record->certificate_path)
                            <a href="{{ asset('storage/' . $record->certificate_path) }}" target="_blank"
                               class="text-sm font-medium hover:underline" style="color: var(--color-rose);">View Certificate</a>
                        @endif
                    </div>

                    <div class="flex gap-3 shrink-0 ml-4">
                        <a href="{{ route('member.sacraments.edit', $record) }}"
                           class="text-sm font-medium hover:underline" style="color: var(--color-rose);">Edit</a>
                        <form method="POST" action="{{ route('member.sacraments.destroy', $record) }}"
                              onsubmit="return confirm('Remove this record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium hover:underline" style="color: var(--color-rose);">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm" style="color: var(--color-mist);">No sacramental records yet — add your first one.</p>
            @endforelse
        </div>
    </div>
</x-layouts.member>
