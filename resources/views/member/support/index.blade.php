<x-layouts.member>
    <div class="max-w-6xl mx-auto space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-sky-400">Private parish support</p>
            <h2 class="mt-2 text-3xl font-bold text-white">Contact Admin</h2>
            <p class="mt-2 text-slate-400">Send a private message to the parish staff. You can follow and continue the conversation here.</p>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
            <section class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-white">New message</h3>
                <form method="POST" action="{{ route('member.support.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="subject" class="mb-2 block text-sm font-medium text-slate-200">Subject</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">
                        @error('subject') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message" class="mb-2 block text-sm font-medium text-slate-200">How can we help?</label>
                        <textarea id="message" name="message" rows="7" maxlength="3000" required class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="rounded-lg bg-sky-400 px-5 py-2.5 font-semibold text-slate-950 transition hover:bg-sky-300">Send private message</button>
                </form>
            </section>

            <section class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-white">Your conversations</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($tickets as $ticket)
                        <a href="{{ route('member.support.show', $ticket) }}" class="block rounded-xl border border-slate-700/70 bg-slate-950/50 p-4 transition hover:border-sky-400/60 hover:bg-slate-900">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h4 class="font-semibold text-white">{{ $ticket->subject }}</h4>
                                    <p class="mt-1 text-sm text-slate-400">{{ \Illuminate\Support\Str::limit($ticket->message, 110) }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if ($ticket->unread_admin_replies_count)
                                        <span class="rounded-full bg-sky-400 px-2 py-1 text-xs font-bold text-slate-950">{{ $ticket->unread_admin_replies_count }} new</span>
                                    @endif
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        'bg-amber-400/15 text-amber-300' => $ticket->status === 'open',
                                        'bg-sky-400/15 text-sky-300' => $ticket->status === 'in_progress',
                                        'bg-slate-700 text-slate-300' => $ticket->status === 'closed',
                                    ])>{{ str_replace('_', ' ', $ticket->status) }}</span>
                                </div>
                            </div>
                            <p class="mt-3 text-xs text-slate-500">Last activity {{ optional($ticket->last_reply_at ?? $ticket->updated_at)->format('d M Y, g:i a') }}</p>
                        </a>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-700 p-8 text-center text-sm text-slate-400">No conversations yet. Send a message when you need assistance.</div>
                    @endforelse
                </div>

                @if ($tickets->hasPages())
                    <div class="mt-6">{{ $tickets->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.member>
