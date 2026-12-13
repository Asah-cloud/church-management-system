<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="society_id" class="mb-1 block text-sm font-medium">Society</label>
        <select id="society_id" name="society_id" required class="w-full rounded-lg border px-3 py-2 text-slate-900">
            <option value="">Select society</option>
            @foreach ($societies as $society)
                <option value="{{ $society->id }}" @selected((string) old('society_id', $note?->society_id) === (string) $society->id)>{{ $society->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="position_held" class="mb-1 block text-sm font-medium">Position Held</label>
        <input id="position_held" type="text" name="position_held" value="{{ old('position_held', $note?->position_held) }}" placeholder="e.g. Secretary or Member" required class="w-full rounded-lg border px-3 py-2 text-slate-900">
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
        <textarea id="achievements" name="achievements" rows="5" required placeholder="Describe what you did or achieved while serving in this society." class="w-full rounded-lg border px-3 py-2 text-slate-900">{{ old('achievements', $note?->achievements) }}</textarea>
    </div>
</div>
