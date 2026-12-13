<div class="grid gap-3 sm:grid-cols-2">
    <div>
        <label for="first_name" class="mb-1 block text-sm font-medium">First Name</label>
        <input id="first_name" type="text" name="first_name" value="{{ old('first_name', $dependent?->first_name) }}" required class="w-full rounded-lg border px-3 py-2">
    </div>
    <div>
        <label for="surname" class="mb-1 block text-sm font-medium">Surname</label>
        <input id="surname" type="text" name="surname" value="{{ old('surname', $dependent?->surname) }}" required class="w-full rounded-lg border px-3 py-2">
    </div>
    <div>
        <label for="other_name" class="mb-1 block text-sm font-medium">Other Name <span class="text-slate-400">(optional)</span></label>
        <input id="other_name" type="text" name="other_name" value="{{ old('other_name', $dependent?->other_name) }}" class="w-full rounded-lg border px-3 py-2">
    </div>
    <div>
        <label for="relationship" class="mb-1 block text-sm font-medium">Relationship</label>
        <select id="relationship" name="relationship" required class="w-full rounded-lg border px-3 py-2">
            <option value="child" @selected(old('relationship', $dependent?->relationship ?? 'child') === 'child')>Child</option>
            <option value="dependent" @selected(old('relationship', $dependent?->relationship) === 'dependent')>Dependent</option>
        </select>
    </div>
    <div>
        <label for="date_of_birth" class="mb-1 block text-sm font-medium">Date of Birth</label>
        <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $dependent?->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border px-3 py-2">
    </div>
    <div>
        <label for="gender" class="mb-1 block text-sm font-medium">Gender <span class="text-slate-400">(optional)</span></label>
        <select id="gender" name="gender" class="w-full rounded-lg border px-3 py-2">
            <option value="">Select gender</option>
            <option value="male" @selected(old('gender', $dependent?->gender) === 'male')>Male</option>
            <option value="female" @selected(old('gender', $dependent?->gender) === 'female')>Female</option>
        </select>
    </div>
    <div class="sm:col-span-2">
        <label for="notes" class="mb-1 block text-sm font-medium">Notes <span class="text-slate-400">(optional)</span></label>
        <textarea id="notes" name="notes" rows="3" placeholder="Optional family note" class="w-full rounded-lg border px-3 py-2">{{ old('notes', $dependent?->notes) }}</textarea>
    </div>
</div>
