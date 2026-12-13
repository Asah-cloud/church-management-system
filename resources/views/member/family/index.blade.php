<x-layouts.member>
    <div class="max-w-6xl">
        <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">Household</p>
        <h2 class="font-display text-3xl">My Family</h2>
        <p class="mt-2 text-sm" style="color: var(--color-mist);">Link registered family members, or keep a private record for children and dependents who do not have an account yet.</p>

        @if (session('success'))
            <div class="mb-6 mt-6 rounded-lg p-4 text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 mt-6 rounded-lg p-4 text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @if ($awaitingConfirmation->isNotEmpty())
            <section class="mb-8 mt-8">
                <h3 class="mb-3 font-display text-sm font-semibold uppercase tracking-wide" style="color: var(--color-gold);">Awaiting Your Confirmation</h3>
                <div class="grid gap-3">
                    @foreach ($awaitingConfirmation as $link)
                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl p-4" style="background-color: rgba(212,168,83,0.12); border: 1px solid var(--color-gold);">
                            <p class="text-sm"><strong>{{ $link->head->first_name }} {{ $link->head->surname }}</strong> added you as their <strong>{{ $link->relationship }}</strong>. Is this you?</p>
                            <form method="POST" action="{{ route('member.family.confirm', $link) }}">
                                @csrf
                                <button type="submit" class="rounded-lg px-4 py-2 text-sm font-medium" style="background-color: var(--color-gold); color: var(--color-ink-navy);">Confirm</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-8 grid gap-8 xl:grid-cols-2">
            <section>
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h3 class="font-display text-lg font-semibold" style="color: var(--color-gold);">Family Connections</h3>
                    <span class="text-xs" style="color: var(--color-mist);">Organized by relationship</span>
                </div>

                @if ($hasFamilyConnections)
                    <div class="mb-5 grid gap-4">
                        @foreach ($familySections as $section)
                            @if ($section['members']->isNotEmpty())
                                <div class="overflow-hidden rounded-xl border border-slate-700 bg-slate-900">
                                    <div class="flex items-center justify-between border-b border-slate-700 bg-slate-800 px-4 py-3">
                                        <h4 class="font-display text-base font-semibold text-white">{{ $section['title'] }}</h4>
                                        <span class="rounded-full bg-slate-700 px-2.5 py-1 text-xs text-slate-300">{{ $section['members']->count() }}</span>
                                    </div>
                                    <div class="divide-y divide-slate-800">
                                        @foreach ($section['members'] as $person)
                                            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                                                <div>
                                                    <p class="font-medium text-white">{{ $person['name'] }}</p>
                                                    <p class="text-xs text-slate-400">
                                                        {{ $person['relationship'] }}@if ($person['phone']) &middot; {{ $person['phone'] }}@endif
                                                    </p>
                                                </div>
                                                <span @class([
                                                    'rounded-full px-3 py-1 text-xs font-medium',
                                                    'bg-emerald-950 text-emerald-300' => $person['status'] === 'Confirmed',
                                                    'bg-blue-950 text-blue-300' => $person['status'] === 'Family record only',
                                                    'bg-slate-800 text-slate-300' => $person['status'] === 'Awaiting confirmation',
                                                ])>{{ $person['status'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="mb-5 rounded-xl border border-dashed border-slate-700 p-4 text-sm" style="color: var(--color-mist);">No family connections have been added yet.</p>
                @endif

                <form method="POST" action="{{ route('member.family.store') }}" class="rounded-xl p-5" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                    @csrf
                    <h4 class="font-display text-xl">Link a Family Member</h4>
                    <p class="mb-4 mt-1 text-sm text-slate-600">Use their phone number to link their account. They will be asked to confirm the connection.</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium" for="invited_name">Full Name</label>
                            <input id="invited_name" type="text" name="invited_name" value="{{ old('invited_name') }}" required class="w-full rounded-lg border px-3 py-2">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium" for="invited_phone">Phone Number</label>
                            <input id="invited_phone" type="tel" name="invited_phone" value="{{ old('invited_phone') }}" required class="w-full rounded-lg border px-3 py-2">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-sm font-medium" for="relationship">Relationship</label>
                            <select id="relationship" name="relationship" required class="w-full rounded-lg border px-3 py-2">
                                <option value="">Select relationship</option>
                                @foreach (['spouse' => 'Spouse', 'child' => 'Child', 'father' => 'Father', 'mother' => 'Mother', 'parent' => 'Parent / Guardian', 'sibling' => 'Sibling', 'guardian' => 'Guardian', 'other' => 'Other'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('relationship') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="mt-5 rounded-lg px-6 py-3 font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">Link Family Member</button>
                </form>
            </section>

            <section>
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h3 class="font-display text-lg font-semibold" style="color: var(--color-gold);">Children and Dependents</h3>
                    <span class="text-xs" style="color: var(--color-mist);">No phone or login needed</span>
                </div>

                <p class="mb-4 text-sm" style="color: var(--color-mist);">Children added here are automatically reflected in your profile's <strong>Children's Names</strong> and <strong>Number of Children</strong>.</p>

                <div class="mb-5 overflow-hidden rounded-xl border border-slate-700 bg-slate-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-700 text-left text-sm">
                            <thead class="bg-slate-800 text-xs uppercase tracking-wide text-slate-400">
                                <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Relationship</th><th class="px-4 py-3">Date of Birth</th><th class="px-4 py-3">Notes</th><th class="px-4 py-3"><span class="sr-only">Actions</span></th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @forelse ($dependents as $dependent)
                                    <tr class="align-top text-slate-300">
                                        <td class="px-4 py-4 font-medium text-white">{{ $dependent->full_name }}</td>
                                        <td class="px-4 py-4">{{ ucfirst($dependent->relationship) }}</td>
                                        <td class="whitespace-nowrap px-4 py-4">{{ $dependent->date_of_birth->format('j M Y') }}</td>
                                        <td class="max-w-48 px-4 py-4 text-slate-400">{{ $dependent->notes ?: '-' }}</td>
                                        <td class="whitespace-nowrap px-4 py-4">
                                            <a href="{{ route('member.family.dependents.edit', $dependent) }}" class="text-sm font-medium" style="color: var(--color-gold);">Edit</a>
                                            <form method="POST" action="{{ route('member.family.dependents.destroy', $dependent) }}" class="mt-3" onsubmit="return confirm('Remove this child or dependent record?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-rose-400 hover:text-rose-300">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-400">No children or dependents have been added yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <form method="POST" action="{{ route('member.family.dependents.store') }}" class="rounded-xl p-5" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
                    @csrf
                    <h4 class="font-display text-xl">Add a Child or Dependent</h4>
                    <p class="mb-4 mt-1 text-sm text-slate-600">This creates a family record only. It does not create a member account, password, email, or phone number.</p>
                    @include('member.family._dependent-form', ['dependent' => null])
                    <button type="submit" class="mt-5 rounded-lg px-6 py-3 font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">Add Child / Dependent</button>
                </form>
            </section>
        </div>
    </div>
</x-layouts.member>
