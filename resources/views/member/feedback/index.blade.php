<x-layouts.member>
    <div class="max-w-6xl mx-auto space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-amber-400">Your voice matters</p>
            <h2 class="mt-2 text-3xl font-bold text-white">Feedback & Reviews</h2>
            <p class="mt-2 text-slate-400">Share a suggestion, report a problem, or tell us about your experience using the portal.</p>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
            <section class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-white">Send feedback</h3>
                <p class="mt-1 text-sm text-slate-400">Staff can reply here after reviewing your message.</p>

                <form method="POST" action="{{ route('member.feedback.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="category" class="mb-2 block text-sm font-medium text-slate-200">Type of feedback</label>
                        <select id="category" name="category" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-amber-400 focus:outline-none">
                            <option value="app_review" @selected(old('category') === 'app_review')>Portal review</option>
                            <option value="suggestion" @selected(old('category') === 'suggestion')>Suggestion</option>
                            <option value="complaint" @selected(old('category') === 'complaint')>Complaint / problem</option>
                            <option value="compliment" @selected(old('category') === 'compliment')>Compliment</option>
                        </select>
                        @error('category') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="rating" class="mb-2 block text-sm font-medium text-slate-200">Portal rating <span class="text-slate-500">(optional)</span></label>
                        <select id="rating" name="rating" class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-amber-400 focus:outline-none">
                            <option value="">No rating</option>
                            @for ($rating = 5; $rating >= 1; $rating--)
                                <option value="{{ $rating }}" @selected((string) old('rating') === (string) $rating)>{{ $rating }} {{ $rating === 1 ? 'star' : 'stars' }}</option>
                            @endfor
                        </select>
                        @error('rating') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="subject" class="mb-2 block text-sm font-medium text-slate-200">Subject</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-amber-400 focus:outline-none">
                        @error('subject') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message" class="mb-2 block text-sm font-medium text-slate-200">Message</label>
                        <textarea id="message" name="message" rows="6" maxlength="3000" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-amber-400 focus:outline-none">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="rounded-lg bg-amber-400 px-5 py-2.5 font-semibold text-slate-950 transition hover:bg-amber-300">Send feedback</button>
                </form>
            </section>

            <section class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-white">Your feedback history</h3>

                <div class="mt-5 space-y-4">
                    @forelse ($feedbackItems as $feedback)
                        <article class="rounded-xl border border-slate-700/70 bg-slate-950/50 p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h4 class="font-semibold text-white">{{ $feedback->subject }}</h4>
                                    <p class="mt-1 text-xs uppercase tracking-wide text-slate-500">{{ str_replace('_', ' ', $feedback->category) }} · {{ $feedback->created_at->format('d M Y, g:i a') }}</p>
                                </div>
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-amber-400/15 text-amber-300' => $feedback->status === 'new',
                                    'bg-sky-400/15 text-sky-300' => $feedback->status === 'in_review',
                                    'bg-emerald-400/15 text-emerald-300' => $feedback->status === 'resolved',
                                ])>{{ str_replace('_', ' ', $feedback->status) }}</span>
                            </div>
                            @if ($feedback->rating)
                                <p class="mt-3 text-sm text-amber-300">{{ str_repeat('★', $feedback->rating) }}{{ str_repeat('☆', 5 - $feedback->rating) }}</p>
                            @endif
                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-300">{{ $feedback->message }}</p>
                            @if ($feedback->admin_response)
                                <div class="mt-4 rounded-lg border-l-4 border-emerald-400 bg-emerald-400/10 p-3">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-300">Parish staff response</p>
                                    <p class="mt-1 whitespace-pre-line text-sm text-emerald-100">{{ $feedback->admin_response }}</p>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-700 p-8 text-center text-sm text-slate-400">You have not sent any feedback yet.</div>
                    @endforelse
                </div>

                @if ($feedbackItems->hasPages())
                    <div class="mt-6">{{ $feedbackItems->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.member>
