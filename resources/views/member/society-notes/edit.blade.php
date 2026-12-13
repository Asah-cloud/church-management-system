<x-layouts.member>
    <div class="max-w-3xl">
        <p class="font-mono text-xs uppercase tracking-widest" style="color: var(--color-gold);">Church Life</p>
        <h2 class="font-display text-3xl">Edit Society Note</h2>

        @if ($errors->any())
            <div class="mt-6 rounded-lg p-4 text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('member.society-notes.update', $note) }}" class="mt-6 rounded-xl p-5" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
            @csrf
            @method('PUT')
            @include('member.society-notes._form', ['note' => $note, 'societies' => $societies])
            <div class="mt-5 flex flex-wrap gap-3">
                <button type="submit" class="rounded-lg px-6 py-3 font-medium" style="background-color: var(--color-gold); color: var(--color-ink-navy);">Save Changes</button>
                <a href="{{ route('member.society-notes.index') }}" class="rounded-lg border border-slate-400 px-6 py-3 font-medium text-slate-700">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.member>
