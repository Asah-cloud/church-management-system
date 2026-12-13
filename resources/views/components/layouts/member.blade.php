<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }

        .glass-panel {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body x-data="{ mobileMenuOpen: false }"
      @keydown.escape.window="mobileMenuOpen = false"
      x-on:member-navigation-selected.window="mobileMenuOpen = false"
      class="min-h-screen bg-slate-950 font-sans antialiased text-slate-200">

    <div class="flex min-h-screen">
        {{-- Desktop sidebar --}}
        <aside class="member-sidebar hidden min-h-screen w-64 shrink-0 flex-col gap-8 border-r border-white/5 p-8 md:flex glass-panel">
            <h1 class="border-b border-white/10 pb-4 text-xl font-bold uppercase tracking-widest text-white opacity-90">OLQP Portal</h1>
            <x-member-navigation />
        </aside>

        {{-- Phone navigation --}}
        <div id="member-mobile-navigation" x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 md:hidden" role="dialog" aria-modal="true" aria-label="Member navigation">
            <button type="button" class="absolute inset-0 bg-slate-950/80" aria-label="Close navigation menu" @click="mobileMenuOpen = false"></button>

            <aside class="relative flex h-full w-80 max-w-[85vw] flex-col gap-8 overflow-y-auto border-r border-white/10 bg-slate-900 p-6 shadow-2xl"
                   @click.outside="mobileMenuOpen = false">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <h1 class="text-lg font-bold uppercase tracking-widest text-white">OLQP Portal</h1>
                    <button type="button" class="rounded-lg p-2 text-slate-300 hover:bg-white/10 hover:text-white" aria-label="Close navigation menu" @click="mobileMenuOpen = false">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
                <x-member-navigation />
            </aside>
        </div>

        <main class="flex min-w-0 flex-1 flex-col p-4 sm:p-6 lg:p-10">
            <div class="member-topbar mb-6 flex items-center justify-between sm:mb-8">
                <button type="button"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-slate-900 px-3 py-2 text-sm text-slate-200 hover:bg-slate-800 md:hidden"
                        @click="mobileMenuOpen = true"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="member-mobile-navigation">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menu</span>
                </button>
                <div class="hidden md:block"></div>

                <div class="flex items-center gap-3 rounded-lg border border-white/5 bg-slate-900 px-4 py-2">
                    <span class="text-xs font-medium text-slate-400">{{ auth('member')->user()->first_name }} {{ auth('member')->user()->surname }}</span>
                    @if (auth('member')->user()->photo)
                        <img src="{{ asset('storage/' . auth('member')->user()->photo) }}" alt="" class="h-7 w-7 rounded-full object-cover">
                    @else
                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-700 text-[10px] text-white">
                            {{ substr(auth('member')->user()->first_name, 0, 1) }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex-1 text-slate-300">
                {{ $slot }}
            </div>

            <x-asah-apex-footer />
        </main>
    </div>

    @livewireScripts
</body>
</html>
