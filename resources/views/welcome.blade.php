<!DOCTYPE html>
<html lang="en-GH">
<head>
    <meta charset="UTF-8">
    <title>Our Lady Queen of Peace Catholic Church, Madina | Member Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Official member portal for Our Lady Queen of Peace Catholic Church, Madina. Members can register, access parish updates, and manage their parish records securely.">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#102a43">
    <link rel="canonical" href="https://olqpmadina.org/">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Our Lady Queen of Peace Catholic Church, Madina">
    <meta property="og:title" content="Our Lady Queen of Peace Catholic Church, Madina">
    <meta property="og:description" content="A welcoming Catholic parish community in the Archdiocese of Accra.">
    <meta property="og:url" content="https://olqpmadina.org/">
    <meta property="og:image" content="https://olqpmadina.org/images/logo.png">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Our Lady Queen of Peace Catholic Church, Madina">
    <meta name="twitter:description" content="A welcoming Catholic parish community in the Archdiocese of Accra.">
    <meta name="twitter:image" content="https://olqpmadina.org/images/logo.png">

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "CatholicChurch",
            "name": "Our Lady Queen of Peace Catholic Church, Madina",
            "url": "https://olqpmadina.org/",
            "logo": "https://olqpmadina.org/images/logo.png",
            "description": "A welcoming Catholic parish community in the Archdiocese of Accra."
        }
    </script>
    @vite('resources/css/app.css')
    <script>
        if (! window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('has-motion');
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body { overflow-x: hidden; }

        @supports (overflow: clip) {
            html,
            body { overflow-x: clip; }
        }

        .pulse-link { animation: parish-pulse 2.8s ease-in-out infinite; }
        .pulse-link:hover { animation-play-state: paused; transform: translateY(-2px) scale(1.02); }

        .hover-lift {
            transition: transform 260ms ease, box-shadow 260ms ease, border-color 260ms ease, background-color 260ms ease;
        }
        .hover-lift:hover {
            transform: translateY(-7px);
            box-shadow: 0 20px 32px -20px rgba(15, 23, 42, 0.45);
        }
        .hover-glow:hover { box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.18), 0 20px 35px -24px rgba(245, 158, 11, 0.7); }
        .nav-link { position: relative; }
        .nav-link::after {
            position: absolute;
            right: 0;
            bottom: -5px;
            left: 0;
            height: 2px;
            content: '';
            transform: scaleX(0);
            transform-origin: right;
            background: #d97706;
            transition: transform 220ms ease;
        }
        .nav-link:hover::after { transform: scaleX(1); transform-origin: left; }

        .gallery-frame { overflow: hidden; }
        .gallery-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: scale(1.06);
            pointer-events: none;
            transition: opacity 850ms ease, transform 1100ms cubic-bezier(.22, 1, .36, 1);
        }
        .gallery-slide.is-active { opacity: 1; transform: scale(1); pointer-events: auto; }
        .gallery-slide img { transition: transform 700ms ease, filter 500ms ease; }
        .gallery-frame:hover .gallery-slide.is-active img { transform: scale(1.08); filter: saturate(1.12); }
        .gallery-caption { transform: translateY(12px); opacity: 0; transition: opacity 380ms ease, transform 380ms ease; }
        .gallery-frame:hover .gallery-caption { transform: translateY(0); opacity: 1; }

        @keyframes parish-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
            50% { box-shadow: 0 0 0 10px rgba(245, 158, 11, 0.14); }
        }

        html.has-motion [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 2.5rem, 0) scale(0.985);
            transition: opacity 620ms ease, transform 720ms cubic-bezier(.22, 1, .36, 1);
            transition-delay: var(--reveal-delay, 0ms);
            will-change: opacity, transform;
        }

        html.has-motion [data-reveal].reveal-from-top { transform: translate3d(0, -2.5rem, 0) scale(0.985); }
        html.has-motion [data-reveal].reveal-from-left { transform: translate3d(-3rem, 0, 0) scale(0.985); }
        html.has-motion [data-reveal].reveal-from-right { transform: translate3d(3rem, 0, 0) scale(0.985); }
        html.has-motion [data-reveal].is-visible { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }

        @media (max-width: 640px) {
            html.has-motion [data-reveal],
            html.has-motion [data-reveal].reveal-from-top,
            html.has-motion [data-reveal].reveal-from-left,
            html.has-motion [data-reveal].reveal-from-right { transform: translate3d(0, 1.5rem, 0); }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .pulse-link { animation: none; }
            [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="bg-stone-50 font-sans text-slate-800 antialiased">
    @php
        $member = auth('member')->user();
        $parishGroups = collect(preg_split('/\r\n|\r|\n/', $website->parish_life_groups ?? ''))
            ->filter()
            ->values();
        $rightGalleryImages = $galleryImages->count() > 1
            ? $galleryImages->skip(1)->concat($galleryImages->take(1))
            : $galleryImages;
    @endphp

    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-4 py-3 sm:px-6 lg:px-8">
            <a href="#top" class="flex min-w-0 items-center gap-3 transition duration-300 hover:scale-[1.02]" aria-label="Our Lady Queen of Peace Catholic Church home">
                <img src="{{ asset('images/logo.png') }}" alt="Our Lady Queen of Peace Catholic Church logo" class="h-11 w-11 shrink-0 rounded-full object-contain">
                <span class="min-w-0">
                    <span class="block truncate font-display text-sm font-bold leading-tight text-slate-900 sm:text-base">Our Lady Queen of Peace</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-amber-700">Catholic Church · Madina</span>
                </span>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 lg:flex" aria-label="Public navigation">
                <a href="#history" class="nav-link transition hover:text-amber-700">Our History</a>
                <a href="#gallery" class="nav-link transition hover:text-amber-700">Gallery</a>
                <a href="#parish-life" class="nav-link transition hover:text-amber-700">Parish Life</a>
                <a href="#connect" class="nav-link transition hover:text-amber-700">Connect</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <a href="{{ $member ? route('member.dashboard') : route('member.login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:px-4">
                    {{ $member ? 'Dashboard' : 'Log in' }}
                </a>
                @unless ($member)
                    <a href="{{ route('member.register') }}" class="pulse-link rounded-lg bg-amber-600 px-3 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-amber-700 sm:px-4">
                        Register
                    </a>
                @endunless
            </div>
        </div>
    </header>

    <main id="top">
        <section class="relative overflow-hidden bg-slate-950">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,rgba(245,158,11,0.26),transparent_28%),radial-gradient(circle_at_18%_80%,rgba(30,64,175,0.38),transparent_34%)]"></div>
            <div class="absolute -right-24 top-10 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="absolute -left-20 bottom-0 h-64 w-64 rounded-full border border-white/10"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 md:py-28 lg:grid-cols-[1.15fr_0.85fr] lg:px-8">
                <div class="max-w-3xl" data-reveal data-reveal-origin="left">
                    <p class="mb-5 inline-flex rounded-full border border-amber-300/30 bg-amber-300/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-amber-200">{{ $website->hero_eyebrow }}</p>
                    <h1 class="font-display text-4xl font-bold leading-[1.06] text-white sm:text-5xl lg:text-6xl">{{ $website->hero_title }}</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">{{ $website->hero_description }}</p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="{{ $member ? route('member.dashboard') : route('member.register') }}" class="pulse-link hover-lift rounded-xl bg-amber-500 px-6 py-3.5 font-bold text-slate-950 shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">
                            {{ $member ? 'Go to my dashboard' : 'Join the parish portal' }}
                        </a>
                        <a href="#history" class="hover-lift rounded-xl border border-white/30 px-6 py-3.5 font-semibold text-white transition hover:border-white hover:bg-white/10">Discover our story</a>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-md" data-reveal data-reveal-origin="right" style="--reveal-delay: 120ms">
                    <div class="hover-lift relative rounded-[2rem] border border-white/15 bg-white/10 p-7 shadow-2xl backdrop-blur-sm sm:p-9">
                        <div class="absolute right-6 top-5 text-5xl text-amber-300/35" aria-hidden="true">†</div>
                        <div class="flex h-28 w-28 items-center justify-center rounded-full bg-white p-3 shadow-xl">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-full w-full object-contain">
                        </div>
                        <p class="mt-7 text-xs font-bold uppercase tracking-[0.2em] text-amber-200">Our Patroness</p>
                        <h2 class="mt-2 font-display text-3xl font-bold text-white">Our Lady, Queen of Peace</h2>
                        <p class="mt-4 leading-7 text-slate-300">Guiding our parish to proclaim the Gospel, celebrate the Sacraments, and foster peace, unity and love.</p>
                        <div class="mt-7 border-t border-white/15 pt-5 text-sm font-semibold text-amber-100">Our Lady Queen of Peace, Pray for Us.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:grid-cols-3 sm:px-6 lg:px-8">
                <div class="hover-lift flex items-center gap-4 rounded-2xl p-3" data-reveal data-reveal-origin="left">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-800" aria-hidden="true">✦</span>
                    <div><p class="font-semibold text-slate-900">Celebrate</p><p class="text-sm text-slate-500">A life centred on the Eucharist</p></div>
                </div>
                <div class="hover-lift flex items-center gap-4 rounded-2xl p-3" data-reveal style="--reveal-delay: 100ms">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-800" aria-hidden="true">♡</span>
                    <div><p class="font-semibold text-slate-900">Belong</p><p class="text-sm text-slate-500">A welcoming and faith-filled community</p></div>
                </div>
                <div class="hover-lift flex items-center gap-4 rounded-2xl p-3" data-reveal data-reveal-origin="right" style="--reveal-delay: 200ms">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-800" aria-hidden="true">↗</span>
                    <div><p class="font-semibold text-slate-900">Serve</p><p class="text-sm text-slate-500">Faith expressed through mission and care</p></div>
                </div>
            </div>
        </section>

        <section id="history" class="scroll-mt-24 py-20 sm:py-28">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.75fr_1.25fr] lg:px-8">
                <div data-reveal data-reveal-origin="left">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-700">Our Story</p>
                    <h2 class="mt-4 font-display text-4xl font-bold leading-tight text-slate-900">{{ $website->history_heading }}</h2>
                    <div class="hover-lift mt-7 hidden rounded-2xl bg-amber-50 p-6 lg:block">
                        <p class="font-display text-xl font-semibold text-amber-950">“A place where every member is encouraged to encounter Christ.”</p>
                    </div>
                </div>

                <div class="space-y-6 text-[1.05rem] leading-8 text-slate-600" data-reveal data-reveal-origin="right" style="--reveal-delay: 100ms">
                    @foreach (preg_split('/\r\n\s*\r\n|\r\s*\r|\n\s*\n/', $website->history_content ?? '') as $paragraph)
                        @if (filled(trim($paragraph)))
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>

        <section id="gallery" class="scroll-mt-24 overflow-hidden bg-slate-950 py-20 sm:py-28">
            <div class="mx-auto grid max-w-7xl items-center gap-7 px-4 sm:px-6 lg:grid-cols-[0.7fr_0.9fr_1.25fr] lg:gap-10 lg:px-8">
                @if ($galleryImages->isNotEmpty())
                    <div class="order-3 hidden lg:order-1 lg:block" data-reveal data-reveal-origin="left">
                        @if ($galleryImages->count() > 1)
                            <div class="gallery-frame hover-lift relative aspect-[3/4] rounded-3xl border border-white/15 bg-slate-900 shadow-2xl" data-gallery-carousel>
                                @foreach ($galleryImages as $index => $image)
                                    <figure @class(['gallery-slide', 'is-active' => $index === 0])>
                                        <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}" class="h-full w-full object-cover">
                                        <figcaption class="gallery-caption absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent px-4 pb-4 pt-14 text-white">
                                            <p class="font-display text-base font-bold">{{ $image->title }}</p>
                                            @if ($image->caption)<p class="mt-1 text-xs text-slate-200">{{ $image->caption }}</p>@endif
                                        </figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        @else
                            <div class="flex aspect-[3/4] flex-col items-center justify-center rounded-3xl border border-dashed border-white/25 bg-white/5 p-6 text-center">
                                <span class="text-4xl text-amber-300" aria-hidden="true">✦</span>
                                <p class="mt-5 font-display text-xl font-bold text-white">Add another parish moment</p>
                                <p class="mt-3 text-sm leading-6 text-slate-300">Upload two different photos for the paired slideshow.</p>
                            </div>
                        @endif
                    </div>

                    <div class="order-1 max-w-xl lg:order-2" data-reveal>
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-300">Parish Gallery</p>
                        <h2 class="mt-4 font-display text-4xl font-bold leading-tight text-white">{{ $website->gallery_heading }}</h2>
                        <p class="mt-5 text-lg leading-8 text-slate-300">{{ $website->gallery_description }}</p>
                        <p class="mt-7 rounded-2xl border border-white/10 bg-white/5 p-5 text-sm leading-7 text-slate-300">Photos are managed by parish administrators, so this gallery always reflects authentic moments from our parish family.</p>
                    </div>

                    <div class="order-2 lg:order-3" data-reveal data-reveal-origin="right" style="--reveal-delay: 100ms">
                        <div class="gallery-frame hover-lift relative aspect-[4/5] rounded-3xl border border-white/15 bg-slate-900 shadow-2xl" data-gallery-carousel>
                            @foreach ($rightGalleryImages as $index => $image)
                                <figure @class(['gallery-slide', 'is-active' => $index === 0])>
                                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->title }}" class="h-full w-full object-cover">
                                    <figcaption class="gallery-caption absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent px-5 pb-5 pt-16 text-white">
                                        <p class="font-display text-lg font-bold">{{ $image->title }}</p>
                                        @if ($image->caption)<p class="mt-1 text-sm text-slate-200">{{ $image->caption }}</p>@endif
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="order-1 max-w-xl" data-reveal>
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-300">Parish Gallery</p>
                        <h2 class="mt-4 font-display text-4xl font-bold leading-tight text-white">{{ $website->gallery_heading }}</h2>
                        <p class="mt-5 text-lg leading-8 text-slate-300">{{ $website->gallery_description }}</p>
                    </div>
                    <div class="order-2 rounded-3xl border border-dashed border-white/25 bg-white/5 p-8 text-center lg:col-span-2 sm:p-12" data-reveal data-reveal-origin="right">
                        <img src="{{ asset('images/logo.png') }}" alt="Our Lady Queen of Peace Catholic Church logo" class="mx-auto h-24 w-24 rounded-full bg-white p-2 object-contain">
                        <p class="mt-6 font-display text-2xl font-bold text-white">Your parish photos will appear here.</p>
                        <p class="mx-auto mt-3 max-w-md leading-7 text-slate-300">An administrator can upload and order photos in Settings → Parish Gallery Images.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="bg-slate-100 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-7 lg:grid-cols-2">
                    <article class="hover-lift rounded-3xl bg-white p-7 shadow-sm ring-1 ring-slate-200 sm:p-9" data-reveal data-reveal-origin="left">
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-700">Missionary Commitment</p>
                        <h2 class="mt-4 font-display text-3xl font-bold text-slate-900">Growing beyond our parish boundaries</h2>
                        <p class="mt-5 leading-8 text-slate-600">{{ $website->outstations_intro }}</p>
                        <div class="mt-7 grid gap-3 sm:grid-cols-2">
                            <div class="hover-lift rounded-2xl border border-amber-200 bg-amber-50 p-5"><p class="font-semibold text-amber-950">{{ $website->outstation_one_name }}</p><p class="mt-1 text-sm text-amber-800">{{ $website->outstation_one_location }}</p></div>
                            <div class="hover-lift rounded-2xl border border-amber-200 bg-amber-50 p-5"><p class="font-semibold text-amber-950">{{ $website->outstation_two_name }}</p><p class="mt-1 text-sm text-amber-800">{{ $website->outstation_two_location }}</p></div>
                        </div>
                    </article>

                    <article class="hover-lift hover-glow rounded-3xl bg-slate-900 p-7 text-white shadow-sm sm:p-9" data-reveal data-reveal-origin="right" style="--reveal-delay: 100ms">
                        <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-300">Our Calling</p>
                        <h2 class="mt-4 font-display text-3xl font-bold">{{ $website->mission_title }}</h2>
                        <p class="mt-5 leading-8 text-slate-300">{{ $website->mission_description }}</p>
                        <a href="{{ $member ? route('member.dashboard') : route('member.register') }}" class="hover-lift mt-7 inline-flex rounded-xl bg-white px-5 py-3 font-bold text-slate-900 transition hover:bg-amber-100">{{ $member ? 'Member dashboard' : 'Register with the parish' }}</a>
                    </article>
                </div>
            </div>
        </section>

        <section id="parish-life" class="scroll-mt-24 py-20 sm:py-28">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl" data-reveal data-reveal-origin="left">
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-700">Parish Life</p>
                    <h2 class="mt-4 font-display text-4xl font-bold text-slate-900">{{ $website->parish_life_heading }}</h2>
                    <p class="mt-5 text-lg leading-8 text-slate-600">{{ $website->parish_life_description }}</p>
                </div>
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($parishGroups as $index => $group)
                        <div class="hover-lift rounded-2xl border border-slate-200 bg-white px-5 py-4 font-semibold text-slate-700 shadow-sm" data-reveal style="--reveal-delay: {{ min($index * 45, 225) }}ms">{{ $group }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="connect" class="scroll-mt-24 bg-amber-50 py-20 sm:py-24">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6" data-reveal>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-amber-700">Stay Connected</p>
                <h2 class="mt-4 font-display text-4xl font-bold text-slate-900">Walk with the parish, wherever you are.</h2>
                <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-slate-600">Use the member portal for parish updates, your records, donations, family links, and more. Follow our official social media accounts for timely community news.</p>

                @if ($socialLinks !== [])
                    <div class="mt-8 flex flex-wrap justify-center gap-3">
                        @foreach ($socialLinks as $network => $link)
                            @php($socialNetwork = str($network)->before('-')->toString())
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="hover-lift inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-slate-700">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/15 text-xs font-bold" aria-hidden="true">{{ match ($socialNetwork) { 'facebook' => 'f', 'instagram' => '◎', 'youtube' => '▶', 'whatsapp' => '◔', 'tiktok' => '♪', 'linkedin' => 'in', 'x' => '𝕏', 'telegram' => '✈', default => '↗' } }}</span>
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="mt-8 text-sm font-medium text-amber-900">Official social media links will be added here soon.</p>
                @endif

                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    <a href="{{ $member ? route('member.dashboard') : route('member.login') }}" class="hover-lift rounded-xl border border-slate-300 bg-white px-6 py-3 font-bold text-slate-800 transition hover:border-slate-500">{{ $member ? 'Open dashboard' : 'Member log in' }}</a>
                    @unless ($member)
                        <a href="{{ route('member.register') }}" class="pulse-link hover-lift rounded-xl bg-amber-600 px-6 py-3 font-bold text-white shadow-sm transition hover:bg-amber-700">Create an account</a>
                    @endunless
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950 py-10 text-slate-300" data-reveal>
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-6 px-4 text-center sm:px-6 md:flex-row md:text-left lg:px-8">
            <div>
                <p class="font-display text-lg font-bold text-white">Our Lady Queen of Peace Catholic Church, Madina</p>
                <p class="mt-1 text-sm">Our Lady Queen of Peace, Pray for Us.</p>
            </div>
            <div class="text-sm">
                <a href="/admin" class="font-medium text-amber-300 transition hover:text-amber-100">Parish administration</a>
                <p class="mt-2 text-slate-500">© {{ now()->year }} · Asah Apex — Where elite software architecture meets luxury design.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const revealItems = document.querySelectorAll('[data-reveal]');
            const galleryCarousels = Array.from(document.querySelectorAll('[data-gallery-carousel]'));

            if (document.documentElement.classList.contains('has-motion') && galleryCarousels.length === 2) {
                const gallerySlides = galleryCarousels.map((carousel) => Array.from(carousel.querySelectorAll('.gallery-slide')));

                if (gallerySlides.every((slides) => slides.length > 1) && gallerySlides[0].length === gallerySlides[1].length) {
                    let activeSlide = 0;
                    let timer;

                    const showSlide = (index) => {
                        gallerySlides.forEach((slides) => {
                            slides.forEach((slide, slideIndex) => {
                                slide.classList.toggle('is-active', slideIndex === index);
                            });
                        });
                    };

                    const start = () => {
                        window.clearInterval(timer);
                        timer = window.setInterval(() => {
                            activeSlide = (activeSlide + 1) % gallerySlides[0].length;
                            showSlide(activeSlide);
                        }, 5600);
                    };

                    const stop = () => window.clearInterval(timer);

                    galleryCarousels.forEach((carousel) => {
                        carousel.addEventListener('mouseenter', stop);
                        carousel.addEventListener('mouseleave', start);
                        carousel.addEventListener('focusin', stop);
                        carousel.addEventListener('focusout', start);
                    });
                    start();
                }
            }

            if (! document.documentElement.classList.contains('has-motion') || ! ('IntersectionObserver' in window)) {
                revealItems.forEach((item) => item.classList.add('is-visible'));
                return;
            }

            let previousScrollPosition = window.scrollY;
            let scrollDirection = 'down';

            window.addEventListener('scroll', () => {
                scrollDirection = window.scrollY > previousScrollPosition ? 'down' : 'up';
                previousScrollPosition = window.scrollY;
            }, { passive: true });

            const setOrigin = (item, direction) => {
                item.classList.remove('reveal-from-top', 'reveal-from-bottom', 'reveal-from-left', 'reveal-from-right');

                const preferredOrigin = item.dataset.revealOrigin;

                if (preferredOrigin === 'left' || preferredOrigin === 'right') {
                    item.classList.add(`reveal-from-${preferredOrigin}`);
                    return;
                }

                item.classList.add(direction === 'down' ? 'reveal-from-bottom' : 'reveal-from-top');
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    const item = entry.target;

                    if (entry.isIntersecting) {
                        setOrigin(item, scrollDirection);
                        requestAnimationFrame(() => item.classList.add('is-visible'));
                    } else {
                        item.classList.remove('is-visible');
                        setOrigin(item, scrollDirection);
                    }
                });
            }, { threshold: 0.14, rootMargin: '0px 0px -8% 0px' });

            revealItems.forEach((item) => observer.observe(item));
        });
    </script>
</body>
</html>
