<x-layouts.member>
    <div class="max-w-2xl">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">One-Time Selection</p>
        <h2 class="font-display text-3xl mb-2">Choose Your Ministries</h2>
        <p class="text-sm mb-8" style="color: var(--color-mist);">
            Select the ministries you serve in. Once saved, only an admin can make changes.
        </p>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('member.ministries.store') }}">
            @csrf

            <div class="grid gap-3 mb-8">
                @forelse ($ministries as $ministry)
                    <label class="hover-lift flex items-start gap-3 p-4 rounded-xl cursor-pointer" style="background-color: var(--color-ivory);">
                        <input type="checkbox" name="ministries[]" value="{{ $ministry->id }}"
                               class="mt-1 w-4 h-4 rounded" style="accent-color: var(--color-gold);">
                        <div style="color: var(--color-ink-navy);">
                            <p class="font-display font-semibold">{{ $ministry->name }}</p>
                            @if ($ministry->description)
                                <p class="text-sm text-gray-600">{{ $ministry->description }}</p>
                            @endif
                        </div>
                    </label>
                @empty
                    <p class="text-sm" style="color: var(--color-mist);">No ministries have been set up yet — check back later.</p>
                @endforelse
            </div>

            @if ($ministries->isNotEmpty())
                <button type="submit"
                        class="px-6 py-3 rounded-lg font-medium transition-transform hover:scale-105"
                        style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                    Save My Ministries
                </button>
            @endif
        </form>
    </div>
</x-layouts.member>