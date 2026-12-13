<x-layouts.member>
    <div class="max-w-2xl">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Your Groups</p>
        <div class="mb-2 flex flex-wrap items-end justify-between gap-3">
            <h2 class="font-display text-3xl">{{ $category === 'youth' ? 'My Youth Societies' : 'My Societies' }}</h2>
            <a href="{{ route('member.society-notes.index') }}" class="rounded-lg border border-slate-600 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-slate-400 hover:bg-slate-800">Society Notes</a>
        </div>
        <p class="text-sm mb-8" style="color: var(--color-mist);">
            You can update your details below or join another society. Societies you've already joined can't be removed here — contact an admin for that.
        </p>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('member.societies.store', ['type' => $category]) }}">
            @csrf

            {{-- Already-joined societies: editable details, but locked in (no way to uncheck/remove) --}}
            @if ($myMemberships->isNotEmpty())
                <h3 class="font-display font-semibold mb-3 text-sm uppercase tracking-wide" style="color: var(--color-gold);">Currently Joined</h3>
                <div class="grid gap-3 mb-8">
                    @foreach ($myMemberships as $society)
                        <div class="p-4 rounded-xl" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                            <p class="font-display font-semibold mb-3">{{ $society->name }}</p>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium mb-1">Membership Number</label>
                                    <input type="text" name="existing[{{ $society->id }}][membership_number]"
                                           value="{{ old("existing.{$society->id}.membership_number", $society->pivot->membership_number) }}"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium mb-1">Position Held</label>
                                    <input type="text" name="existing[{{ $society->id }}][position_held]"
                                           value="{{ old("existing.{$society->id}.position_held", $society->pivot->position_held) }}"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium mb-1">Date Joined</label>
                                    <input type="date" name="existing[{{ $society->id }}][date_started]"
                                           value="{{ old("existing.{$society->id}.date_started", $society->pivot->date_started ? \Carbon\Carbon::parse($society->pivot->date_started)->format('Y-m-d') : null) }}"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>
                                <label class="flex items-center gap-2 mt-5">
                                    <input type="hidden" name="existing[{{ $society->id }}][is_current]" value="0">
                                    <input type="checkbox" name="existing[{{ $society->id }}][is_current]" value="1"
                                           @checked(old("existing.{$society->id}.is_current", $society->pivot->is_current))
                                           style="accent-color: var(--color-gold);">
                                    <span class="text-sm">Active</span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Societies not yet joined --}}
            @if ($availableSocieties->isNotEmpty())
                <h3 class="font-display font-semibold mb-3 text-sm uppercase tracking-wide" style="color: var(--color-gold);">Join Another {{ $category === 'youth' ? 'Youth Society' : 'Society' }}</h3>
                <div class="grid gap-3 mb-8">
                    @foreach ($availableSocieties as $society)
                        <div x-data="{ checked: false }" class="rounded-xl overflow-hidden" style="background-color: var(--color-ivory);">
                            <label class="hover-lift flex items-start gap-3 p-4 cursor-pointer">
                                <input type="checkbox" name="new_societies[]" value="{{ $society->id }}"
                                       x-model="checked"
                                       class="mt-1 w-4 h-4 rounded" style="accent-color: var(--color-gold);">
                                <div style="color: var(--color-ink-navy);">
                                    <p class="font-display font-semibold">{{ $society->name }}</p>
                                    @if ($society->description)
                                        <p class="text-sm text-gray-600">{{ $society->description }}</p>
                                    @endif
                                </div>
                            </label>

                            <div x-show="checked" x-cloak class="px-4 pb-4 grid grid-cols-2 gap-3" style="color: var(--color-ink-navy);">
                                <div>
                                    <label class="block text-xs font-medium mb-1">Membership Number</label>
                                    <input type="text" name="new_details[{{ $society->id }}][membership_number]"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium mb-1">Position Held</label>
                                    <input type="text" name="new_details[{{ $society->id }}][position_held]"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium mb-1">Date Joined</label>
                                    <input type="date" name="new_details[{{ $society->id }}][date_started]"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">
                                </div>
                                <label class="flex items-center gap-2 mt-5">
                                    <input type="hidden" name="new_details[{{ $society->id }}][is_current]" value="0">
                                    <input type="checkbox" name="new_details[{{ $society->id }}][is_current]" value="1" checked
                                           style="accent-color: var(--color-gold);">
                                    <span class="text-sm">Active</span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                @if ($myMemberships->isEmpty())
                    <p class="text-sm mb-8" style="color: var(--color-mist);">No societies have been set up yet — check back later.</p>
                @endif
            @endif

            @if ($myMemberships->isNotEmpty() || $availableSocieties->isNotEmpty())
                <button type="submit"
                        class="px-6 py-3 rounded-lg font-medium transition-transform hover:scale-105"
                        style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                    Save Changes
                </button>
            @endif
        </form>
    </div>
</x-layouts.member>
