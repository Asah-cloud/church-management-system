<x-layouts.member>
    <div>
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">📢 Church Wide</p>
        <h2 class="font-display text-3xl mb-8">News Feed</h2>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($announcements as $announcement)
                <div class="hover-lift rounded-xl overflow-hidden flex flex-col" style="background-color: var(--color-ivory);">
                    @if ($announcement->image_path)
                        <img src="{{ asset('storage/' . $announcement->image_path) }}"
                             alt="{{ $announcement->title }}"
                             class="w-full h-40 object-cover">
                    @endif
                    <div class="p-5 flex-1 flex flex-col" style="color: var(--color-ink-navy);">
                        <p class="font-mono text-xs text-gray-400 mb-1">{{ $announcement->created_at->format('M j, Y') }}</p>
                        <h3 class="font-display font-semibold mb-2">{{ $announcement->title }}</h3>
                        <p class="text-sm text-gray-600 mb-4 flex-1">{{ $announcement->description }}</p>

                        @if ($announcement->attachment_path)
                            <div class="flex gap-4 pt-3 border-t border-gray-100">
                                <a href="{{ asset('storage/' . $announcement->attachment_path) }}" target="_blank"
                                   class="text-sm font-medium hover:underline" style="color: var(--color-rose);">View</a>
                                <a href="{{ route('member.announcements.download', $announcement) }}"
                                   class="text-sm font-medium hover:underline" style="color: var(--color-rose);">Download</a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm" style="color: var(--color-mist);">Nothing posted yet — check back soon.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $announcements->links() }}
        </div>
    </div>
</x-layouts.member>