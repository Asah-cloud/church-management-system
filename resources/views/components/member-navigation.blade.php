<nav class="space-y-6" x-data="{ openSection: 'life' }">
    <div>
        <button type="button" @click="openSection = (openSection === 'portal' ? '' : 'portal')"
                :aria-expanded="(openSection === 'portal').toString()"
                class="flex w-full items-center justify-between text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-400 transition-colors hover:text-white">
            <span>General</span>
            <span x-text="openSection === 'portal' ? '-' : '+'"></span>
        </button>
        <div x-show="openSection === 'portal'" x-cloak class="mt-3 space-y-1 border-l border-slate-700 pl-3">
            <a href="{{ route('member.dashboard') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Dashboard</a>
            <a href="{{ route('member.news-feed.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">News Feed</a>
            <a href="{{ route('member.support.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Contact Admin</a>
        </div>
    </div>

    <div>
        <button type="button" @click="openSection = (openSection === 'life' ? '' : 'life')"
                :aria-expanded="(openSection === 'life').toString()"
                class="flex w-full items-center justify-between text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-400 transition-colors hover:text-white">
            <span>Church Life</span>
            <span x-text="openSection === 'life' ? '-' : '+'"></span>
        </button>
        <div x-show="openSection === 'life'" x-cloak class="mt-3 space-y-1 border-l border-slate-700 pl-3">
            <div x-data="{ societiesOpen: true }" class="rounded border border-white/5 bg-white/[0.02] p-1">
                <button type="button" @click="societiesOpen = ! societiesOpen" :aria-expanded="societiesOpen.toString()" class="flex w-full items-center justify-between rounded px-2 py-2 text-left text-[14px] font-medium text-slate-200 transition hover:bg-white/5 hover:text-white">
                    <span>Societies</span>
                    <span x-text="societiesOpen ? '-' : '+'"></span>
                </button>
                <div x-show="societiesOpen" x-cloak class="space-y-1 border-l border-slate-700 pl-2">
                    <a href="{{ route('member.societies.create') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[13px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Societies</a>
                    <a href="{{ route('member.societies.create', ['type' => 'youth']) }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[13px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Youth Societies</a>
                    <a href="{{ route('member.society-notes.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[13px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Society Notes</a>
                </div>
            </div>
            <div x-data="{ ministriesOpen: true }" class="rounded border border-white/5 bg-white/[0.02] p-1">
                <button type="button" @click="ministriesOpen = ! ministriesOpen" :aria-expanded="ministriesOpen.toString()" class="flex w-full items-center justify-between rounded px-2 py-2 text-left text-[14px] font-medium text-slate-200 transition hover:bg-white/5 hover:text-white">
                    <span>Ministries</span>
                    <span x-text="ministriesOpen ? '-' : '+'"></span>
                </button>
                <div x-show="ministriesOpen" x-cloak class="space-y-1 border-l border-slate-700 pl-2">
                    <a href="{{ route('member.ministries.create') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[13px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">My Ministries</a>
                    <a href="{{ route('member.ministry-notes.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[13px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Ministry Notes</a>
                </div>
            </div>
            <a href="{{ route('member.education.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Education</a>
            <a href="{{ route('member.sacraments.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Sacraments</a>
            <a href="{{ route('member.donations.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Donations</a>
            <a href="{{ route('member.family.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Family</a>
        </div>
    </div>

    <div>
        <button type="button" @click="openSection = (openSection === 'account' ? '' : 'account')"
                :aria-expanded="(openSection === 'account').toString()"
                class="flex w-full items-center justify-between text-[11px] font-semibold uppercase tracking-[0.15em] text-slate-400 transition-colors hover:text-white">
            <span>Account</span>
            <span x-text="openSection === 'account' ? '-' : '+'"></span>
        </button>
        <div x-show="openSection === 'account'" x-cloak class="mt-3 space-y-1 border-l border-slate-700 pl-3">
            <a href="{{ route('member.profile.edit') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Edit Profile</a>
            <a href="{{ route('member.profile.preview') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Preview &amp; Print Profile</a>
            <a href="{{ route('member.feedback.index') }}" @click="$dispatch('member-navigation-selected')" class="block rounded px-3 py-2 text-[14px] text-slate-300 transition-all hover:bg-white/5 hover:text-white">Feedback &amp; Reviews</a>
            <form action="{{ route('member.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded px-3 py-2 text-left text-[14px] text-rose-400 transition-all hover:bg-rose-950/30 hover:text-rose-300">Logout</button>
            </form>
        </div>
    </div>
</nav>
