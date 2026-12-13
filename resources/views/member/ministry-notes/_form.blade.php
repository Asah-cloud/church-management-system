<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="ministry_id" class="mb-1 block text-sm font-medium">Ministry</label>
        <select id="ministry_id" name="ministry_id" required class="w-full rounded-lg border px-3 py-2 text-slate-900">
            <option value="">Select ministry</option>
            @foreach ($ministries as $ministry)
                <option value="{{ $ministry->id }}" @selected((string) old('ministry_id', $note?->ministry_id) === (string) $ministry->id)>{{ $ministry->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="position_held" class="mb-1 block text-sm font-medium">Position Held</label>
        <input id="position_held" type="text" name="position_held" value="{{ old('position_held', $note?->position_held) }}" placeholder="e.g. Choir Leader or Member" required class="w-full rounded-lg border px-3 py-2 text-slate-900">
    </div>
    <div>
        <label for="date_started" class="mb-1 block text-sm font-medium">Date Started</label>
        <input id="date_started" type="date" name="date_started" value="{{ old('date_started', $note?->date_started?->format('Y-m-d')) }}" required class="w-full rounded-lg border px-3 py-2 text-slate-900">
    </div>
    <div>
        <label for="date_ended" class="mb-1 block text-sm font-medium">Date Ended <span class="text-slate-400">(optional)</span></label>
        <input id="date_ended" type="date" name="date_ended" value="{{ old('date_ended', $note?->date_ended?->format('Y-m-d')) }}" class="w-full rounded-lg border px-3 py-2 text-slate-900">
    </div>
    <div class="sm:col-span-2">
        <label for="achievements" class="mb-1 block text-sm font-medium">Achievements</label>
        <textarea id="achievements" name="achievements" rows="5" required placeholder="Describe what you did or achieved while serving in this ministry." class="w-full rounded-lg border px-3 py-2 text-slate-900">{{ old('achievements', $note?->achievements) }}</textarea>
    </div>
</div>
