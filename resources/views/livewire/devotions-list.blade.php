<section class="rounded-2xl border border-white/10 p-6 shadow-xl" style="background-color: var(--color-ink-panel);">
    <div class="mb-5 flex items-start justify-between gap-4">
        <div>
            <p class="mb-1 font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">Daily Bread</p>
            <h3 class="font-display text-xl text-white">Devotions</h3>
        </div>
        <span class="rounded-full px-2.5 py-1 text-xs font-medium" style="background-color: rgba(212,168,83,0.12); color: var(--color-gold);">{{ $devotions->count() }} posted</span>
    </div>

    @if ($devotions->isEmpty())
        <p class="text-sm" style="color: var(--color-mist);">No devotions posted yet.</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
            @foreach ($devotions as $devotion)
                <a href="{{ route('member.devotions.show', $devotion) }}" target="_blank" rel="noopener" class="hover-lift group block overflow-hidden rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-300" style="background-color: var(--color-ivory);">
                    @if ($devotion->image_path)
                        <img src="{{ asset('storage/' . $devotion->image_path) }}"
                             alt="{{ $devotion->title }}"
                             class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                    @endif
                    <div class="p-5" style="color: var(--color-ink-navy);">
                        <p class="mb-1 font-mono text-xs text-gray-400">{{ $devotion->devotion_date->format('M j, Y') }}</p>
                        <h4 class="mb-2 font-display font-semibold">{{ $devotion->title }}</h4>
                        <p class="line-clamp-3 text-sm text-gray-600">{{ $devotion->description }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold" style="color: var(--color-rose);">Read full devotion <span aria-hidden="true">↗</span></span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
