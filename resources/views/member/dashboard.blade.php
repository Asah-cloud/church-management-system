<x-layouts.member>
    <div class="mx-auto max-w-7xl">
        <header class="mb-8">
            <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">
                {{ now()->format('l, F j') }}
            </p>
            <div class="mt-3 flex items-center gap-4">
                <img src="{{ asset('images/logo.png') }}" alt="Our Lady Queen of Peace Catholic Church logo" class="h-16 w-16 rounded-full bg-white p-1 shadow-lg shadow-black/20">
                <h2 class="font-display text-3xl sm:text-4xl">
                    Welcome, {{ auth('member')->user()->first_name }}
                </h2>
            </div>
            <div class="mt-4 flex flex-wrap gap-2 text-sm font-medium" style="color: var(--color-gold);">
                <p class="inline-flex items-center gap-2 rounded-lg px-3 py-2" style="background-color: rgba(212,168,83,0.12);">
                    <span>Parish ID:</span>
                    <span class="font-mono">{{ auth('member')->user()->parish_id }}</span>
                </p>
                <p class="inline-flex items-center gap-2 rounded-lg px-3 py-2" style="background-color: rgba(212,168,83,0.12);">
                    <span>System ID:</span>
                    <span class="font-mono">{{ auth('member')->user()->global_member_id }}</span>
                </p>
            </div>
        </header>

        @if (auth('member')->user()->societies()->doesntExist())
            <div class="mb-6 flex flex-col justify-between gap-3 rounded-xl p-4 sm:flex-row sm:items-center" style="background-color: rgba(212,168,83,0.12); border: 1px solid var(--color-gold);">
                <p class="text-sm">You have not selected your societies yet.</p>
                <a href="{{ route('member.societies.create') }}"
                   class="w-fit rounded-lg px-4 py-2 text-sm font-medium transition-transform hover:scale-105"
                   style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                    Select now
                </a>
            </div>
        @endif

        @php
            $memberPhone = auth('member')->user()->phone_normalized ?: auth('member')->user()->phone;
            $familyAwaiting = auth('member')->user()->familyLinksAsRelated()
                ->where('confirmed_by_invitee', false)
                ->exists()
            || \App\Models\FamilyLink::whereNull('related_member_id')
                ->where('invited_phone', $memberPhone)
                ->exists();
        @endphp

        @if ($familyAwaiting)
            <div class="mb-6 flex flex-col justify-between gap-3 rounded-xl p-4 sm:flex-row sm:items-center" style="background-color: rgba(212,168,83,0.12); border: 1px solid var(--color-gold);">
                <p class="text-sm">Someone added you as a family member &mdash; please confirm.</p>
                <a href="{{ route('member.family.index') }}"
                   class="w-fit rounded-lg px-4 py-2 text-sm font-medium transition-transform hover:scale-105"
                   style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                    Review now
                </a>
            </div>
        @endif

        <div class="grid items-start gap-8 xl:grid-cols-[minmax(0,1.45fr)_minmax(320px,0.75fr)]">
            <livewire:announcements-list />
            <livewire:devotions-list />
        </div>
    </div>
</x-layouts.member>
