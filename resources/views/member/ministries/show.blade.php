<x-layouts.member>
    <div class="max-w-2xl">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Your Service</p>
        <h2 class="font-display text-3xl mb-2">My Ministries</h2>
        <p class="text-sm mb-8" style="color: var(--color-mist);">
            This was a one-time selection. Contact an admin if you need changes.
        </p>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-3">
            @foreach ($myMinistries as $ministry)
                <div class="hover-lift p-4 rounded-xl" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                    <p class="font-display font-semibold">{{ $ministry->name }}</p>
                    @if ($ministry->description)
                        <p class="text-sm text-gray-600 mb-2">{{ $ministry->description }}</p>
                    @endif
                    <p class="text-xs font-mono text-gray-400">
                        Started {{ \Carbon\Carbon::parse($ministry->pivot->date_started)->format('j F Y') }}
                        @if ($ministry->pivot->is_current)
                            · <span style="color: var(--color-gold);">Currently serving</span>
                        @elseif ($ministry->pivot->date_ended)
                            · Ended {{ \Carbon\Carbon::parse($ministry->pivot->date_ended)->format('j F Y') }}
                        @endif
                    </p>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('member.ministries.create') }}" class="px-6 py-3 rounded-lg font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                Edit My Ministries
            </a>
            <a href="{{ route('member.ministry-notes.index') }}" class="rounded-lg border border-slate-600 px-6 py-3 font-medium text-slate-200 transition hover:border-slate-400 hover:bg-slate-800">Ministry Notes</a>
        </div>
    </div>
</x-layouts.member>
