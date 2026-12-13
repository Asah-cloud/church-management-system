<x-layouts.member>
    <style>
        @media print {
            .member-sidebar,
            .member-topbar,
            .profile-print-controls {
                display: none !important;
            }

            main {
                padding: 0 !important;
            }

            body {
                background: #fff !important;
            }
        }
    </style>

    <div class="profile-print-controls mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-400">My parish record</p>
            <h2 class="mt-1 text-2xl font-semibold text-white">Profile preview</h2>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('member.profile.edit') }}" class="rounded-lg border border-slate-600 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-slate-800">Edit Profile</a>
            <button type="button" onclick="window.print()" class="rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-amber-300">Print Profile</button>
        </div>
    </div>

    <x-member-profile-summary :member="$member" />
</x-layouts.member>
