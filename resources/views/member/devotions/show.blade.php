<x-layouts.member>
    <article class="mx-auto max-w-7xl overflow-hidden rounded-2xl border border-white/10 shadow-2xl" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
        <div @class([
            'lg:grid lg:grid-cols-[minmax(0,1.15fr)_minmax(24rem,0.85fr)]' => $devotion->image_path,
        ])>
            @if ($devotion->image_path)
                <figure class="flex min-h-80 items-center justify-center bg-slate-950 p-3 sm:p-5 lg:min-h-[42rem] lg:p-6">
                    <a href="{{ asset('storage/' . $devotion->image_path) }}" target="_blank" rel="noopener" class="flex h-full w-full items-center justify-center" title="Open the devotion image at full size">
                        <img
                            src="{{ asset('storage/' . $devotion->image_path) }}"
                            alt="{{ $devotion->title }}"
                            class="max-h-[70vh] w-full rounded-xl object-contain shadow-2xl lg:max-h-[calc(100vh-8rem)]"
                        >
                    </a>
                </figure>
            @endif

            <div class="p-6 sm:p-10 lg:p-12">
                <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold hover:underline" style="color: var(--color-rose);">&larr; Back to dashboard</a>
                <p class="mt-8 font-mono text-xs uppercase tracking-widest" style="color: var(--color-rose);">Daily devotion &middot; {{ $devotion->devotion_date->format('l, F j, Y') }}</p>
                <h1 class="mt-3 font-display text-3xl font-semibold leading-tight sm:text-4xl">{{ $devotion->title }}</h1>

                @if ($devotion->image_path)
                    <p class="mt-4 text-sm leading-6 text-slate-500">Tap or click the image to open the original full-size version for easier reading.</p>
                @endif

                <div class="mt-8 whitespace-pre-line border-t border-stone-200 pt-8 text-base leading-8 text-slate-700 sm:text-lg sm:leading-9">{{ $devotion->description }}</div>
            </div>
        </div>
    </article>
</x-layouts.member>
