<x-layouts.member>
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('member.support.index') }}" class="text-sm font-medium text-sky-300 hover:text-sky-200">← All conversations</a>
                <h2 class="mt-3 text-3xl font-bold text-white">{{ $ticket->subject }}</h2>
                <p class="mt-2 text-sm text-slate-400">Opened {{ $ticket->created_at->format('d M Y, g:i a') }}</p>
            </div>
            <span @class([
                'rounded-full px-3 py-1.5 text-sm font-semibold',
                'bg-amber-400/15 text-amber-300' => $ticket->status === 'open',
                'bg-sky-400/15 text-sky-300' => $ticket->status === 'in_progress',
                'bg-slate-700 text-slate-300' => $ticket->status === 'closed',
            ])>{{ str_replace('_', ' ', $ticket->status) }}</span>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-emerald-200">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-rose-200">{{ session('error') }}</div>
        @endif

        <section class="space-y-4 rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-xl">
            <article class="ml-auto max-w-3xl rounded-2xl rounded-tr-sm bg-sky-500 px-5 py-4 text-slate-950">
                <p class="text-xs font-bold uppercase tracking-wide text-sky-950/70">You · {{ $ticket->created_at->format('d M, g:i a') }}</p>
                <p class="mt-2 whitespace-pre-line leading-6">{{ $ticket->message }}</p>
            </article>

            @foreach ($ticket->replies as $reply)
                <article @class([
                    'max-w-3xl rounded-2xl px-5 py-4',
                    'ml-auto rounded-tr-sm bg-sky-500 text-slate-950' => $reply->sender_type === 'member',
                    'rounded-tl-sm border border-slate-700 bg-slate-950 text-slate-200' => $reply->sender_type === 'admin',
                ])>
                    <p @class([
                        'text-xs font-bold uppercase tracking-wide',
                        'text-sky-950/70' => $reply->sender_type === 'member',
                        'text-emerald-300' => $reply->sender_type === 'admin',
                    ])>{{ $reply->sender_type === 'member' ? 'You' : 'Parish staff' }} · {{ $reply->created_at->format('d M, g:i a') }}</p>
                    <p class="mt-2 whitespace-pre-line leading-6">{{ $reply->message }}</p>
                </article>
            @endforeach
        </section>

        @if ($ticket->status !== 'closed')
            <section class="rounded-2xl border border-white/10 bg-slate-900/70 p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-white">Reply to parish staff</h3>
                <form method="POST" action="{{ route('member.support.reply', $ticket) }}" class="mt-4">
                    @csrf
                    <textarea name="message" rows="5" maxlength="3000" required placeholder="Write your reply..." class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-sm text-rose-400">{{ $message }}</p> @enderror
                    <button type="submit" class="mt-3 rounded-lg bg-sky-400 px-5 py-2.5 font-semibold text-slate-950 transition hover:bg-sky-300">Send reply</button>
                </form>
            </section>
        @else
            <div class="rounded-xl border border-slate-700 bg-slate-900 px-5 py-4 text-sm text-slate-300">This conversation has been closed by parish staff. Please open a new message if you still need help.</div>
        @endif
    </div>
</x-layouts.member>
