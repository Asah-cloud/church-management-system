<div class="rounded-2xl p-1"
     style="background: linear-gradient(135deg, var(--color-gold), var(--color-rose)); box-shadow: 0 20px 40px -20px rgba(0,0,0,0.5);"
     x-data="{ current: 0, total: {{ $announcements->count() }} }"
     x-init="total > 1 && setInterval(() => current = (current + 1) % total, 6000)">

    <div class="rounded-[14px] p-6" style="background-color: var(--color-ink-panel);">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Notice Board</p>
        <h3 class="font-display text-xl mb-5">Latest Announcements</h3>

        @if ($announcements->isEmpty())
            <p class="text-mist text-sm">Nothing posted yet — check back soon.</p>
        @else
            <div class="relative overflow-hidden rounded-xl" style="background-color: var(--color-ivory);">
                @foreach ($announcements as $index => $announcement)
                    <div
                        x-show="current === {{ $index }}"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 translate-x-16"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-transition:leave="transition ease-in duration-300 absolute inset-0"
                        x-transition:leave-start="opacity-100 translate-x-0"
                        x-transition:leave-end="opacity-0 -translate-x-16"
                    >
                        <div class="flex flex-col md:flex-row">
                            @if ($announcement->image_path)
                                <img src="{{ asset('storage/' . $announcement->image_path) }}"
                                     alt="{{ $announcement->title }}"
                                     class="w-full md:w-64 h-48 object-cover">
                            @endif

                            <div class="p-6 flex-1" style="color: var(--color-ink-navy);">
                                <p class="font-mono text-xs text-gray-400 mb-1">{{ $announcement->created_at->format('M j, Y') }}</p>
                                <h4 class="font-display text-lg font-semibold mb-2">{{ $announcement->title }}</h4>
                                <p class="text-sm text-gray-600 mb-4">{{ $announcement->description }}</p>

                                @if ($announcement->attachment_path)
                                    <div class="flex gap-4">
                                        <a href="{{ asset('storage/' . $announcement->attachment_path) }}"
                                           target="_blank"
                                           class="text-sm font-medium hover:underline" style="color: var(--color-rose);">View</a>
                                        <a href="{{ route('member.announcements.download', $announcement) }}"
                                           class="text-sm font-medium hover:underline" style="color: var(--color-rose);">Download</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                @if ($announcements->count() > 1)
                    <div class="flex justify-center gap-2 py-3 border-t border-black/5">
                        @foreach ($announcements as $index => $announcement)
                            <button
                                @click="current = {{ $index }}"
                                class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                                :class="current === {{ $index }} ? 'animate-pulse-glow' : ''"
                                :style="current === {{ $index }} ? 'background-color: var(--color-gold)' : 'background-color: #d1d5db'">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>