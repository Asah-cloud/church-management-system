<x-layouts.member>
    <div class="max-w-6xl">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">Church Life</p>
                <h2 class="font-display text-3xl">Ministry Notes</h2>
                <p class="mt-2 text-sm" style="color: var(--color-mist);">Keep a record of the roles you served and what you achieved in each ministry.</p>
            </div>
            <a href="{{ route('member.ministries.create') }}" class="rounded-lg border border-slate-600 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-400 hover:bg-slate-800">Back to Ministries</a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg p-4 text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg p-4 text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <section class="mb-10 overflow-hidden rounded-xl border border-slate-700 bg-slate-900">
            <div class="border-b border-slate-700 px-5 py-4">
                <h3 class="font-display text-lg text-white">My Service Record</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-700 text-left text-sm">
                    <thead class="bg-slate-800 text-xs uppercase tracking-wide text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Ministry</th>
                            <th class="px-4 py-3">Position Held</th>
                            <th class="px-4 py-3">Date Started</th>
                            <th class="px-4 py-3">Date Ended</th>
                            <th class="px-4 py-3">Achievements</th>
                            <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($notes as $note)
                            <tr class="align-top text-slate-300">
                                <td class="px-4 py-4 font-medium text-white">{{ $note->ministry->name }}</td>
                                <td class="px-4 py-4">{{ $note->position_held }}</td>
                                <td class="whitespace-nowrap px-4 py-4">{{ $note->date_started->format('j F Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-4">{{ $note->date_ended?->format('j F Y') ?? 'Present' }}</td>
                                <td class="min-w-72 whitespace-pre-line px-4 py-4 text-slate-400">{{ $note->achievements }}</td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <a href="{{ route('member.ministry-notes.edit', $note) }}" class="text-sm font-medium" style="color: var(--color-gold);">Edit</a>
                                    <form method="POST" action="{{ route('member.ministry-notes.destroy', $note) }}" class="mt-3" onsubmit="return confirm('Remove this ministry service note?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-rose-400 hover:text-rose-300">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">No ministry service notes have been added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl p-5" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
            <h3 class="font-display text-xl">Add a Ministry Note</h3>
            @if ($ministries->isEmpty())
                <p class="mt-3 text-sm text-slate-600">Join a ministry first before adding a service note.</p>
                <a href="{{ route('member.ministries.create') }}" class="mt-4 inline-block font-medium" style="color: #8a5b10;">Go to Ministries</a>
            @else
                <form method="POST" action="{{ route('member.ministry-notes.store') }}" class="mt-5">
                    @csrf
                    @include('member.ministry-notes._form', ['note' => null, 'ministries' => $ministries])
                    <button type="submit" class="mt-5 rounded-lg px-6 py-3 font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">Add Note</button>
                </form>
            @endif
        </section>
    </div>
</x-layouts.member>
