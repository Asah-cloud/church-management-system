<x-layouts.member>
    <div class="max-w-3xl">
        <div class="flex justify-between items-center mb-2">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Academic Record</p>
                <h2 class="font-display text-3xl">My Education</h2>
            </div>
            <a href="{{ route('member.education.create') }}"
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
            @forelse ($educations as $education)
                <div class="hover-lift p-4 rounded-xl flex justify-between items-start" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                    <div>
                        <p class="font-display font-semibold">{{ $education->institution_name }}</p>
                        <p class="text-sm text-gray-600">
                            {{ ucfirst($education->level) }}
                            @if ($education->field_of_study) · {{ $education->field_of_study }} @endif
                        </p>
                        <p class="text-xs font-mono text-gray-400 mt-1">
                            @if ($education->start_year){{ $education->start_year }} – @endif
                            {{ $education->end_year ?? 'Present' }}
                            @if ($education->is_completed) · <span style="color: var(--color-gold);">Completed</span> @endif
                        </p>
                        @if ($education->professional_certifications)
                            <p class="text-xs text-gray-500 mt-1">Certifications: {{ $education->professional_certifications }}</p>
                        @endif
                    </div>

                    <div class="flex gap-3 shrink-0 ml-4">
                        <a href="{{ route('member.education.edit', $education) }}"
                           class="text-sm font-medium hover:underline" style="color: var(--color-rose);">Edit</a>

                        <form method="POST" action="{{ route('member.education.destroy', $education) }}"
                              onsubmit="return confirm('Remove this education record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-medium hover:underline" style="color: var(--color-rose);">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm" style="color: var(--color-mist);">No education records yet — add your first one.</p>
            @endforelse
        </div>
    </div>
</x-layouts.member>