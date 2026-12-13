<x-layouts.member>
    <div class="max-w-2xl">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Academic Record</p>
        <h2 class="font-display text-3xl mb-8">Edit Education Record</h2>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('member.education.update', $education) }}" class="p-6 rounded-xl" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
            @csrf
            @method('PUT')
            @include('member.education._form')

            <button type="submit" class="px-6 py-3 rounded-lg font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                Update Record
            </button>
        </form>
    </div>
</x-layouts.member>