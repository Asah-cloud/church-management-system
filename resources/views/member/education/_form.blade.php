@php
    $edu = $education ?? null;
@endphp

<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium mb-1">School Attended</label>
        <input type="text" name="institution_name" value="{{ old('institution_name', $edu?->institution_name) }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Highest Qualification</label>
        <select name="level" required class="w-full border rounded-lg px-3 py-2">
            <option value="">—</option>
            @foreach (['primary' => 'Primary', 'secondary' => 'Secondary', 'certificate' => 'Certificate', 'diploma' => 'Diploma', 'bachelor' => "Bachelor's", 'masters' => "Master's", 'doctorate' => 'Doctorate', 'other' => 'Other'] as $value => $label)
                <option value="{{ $value }}" @selected(old('level', $edu?->level) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium mb-1">Course</label>
        <input type="text" name="field_of_study" value="{{ old('field_of_study', $edu?->field_of_study) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Qualification Obtained</label>
        <input type="text" name="qualification_obtained" value="{{ old('qualification_obtained', $edu?->qualification_obtained) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Professional Certifications</label>
    <input type="text" name="professional_certifications" value="{{ old('professional_certifications', $edu?->professional_certifications) }}" class="w-full border rounded-lg px-3 py-2">
</div>

<div class="grid grid-cols-3 gap-4 mb-4 items-end">
    <div>
        <label class="block text-sm font-medium mb-1">Start Year</label>
        <input type="number" name="start_year" value="{{ old('start_year', $edu?->start_year) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Year Completed</label>
        <input type="number" name="end_year" value="{{ old('end_year', $edu?->end_year) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
    <label class="flex items-center gap-2 mb-2.5">
        <input type="checkbox" name="is_completed" value="1" @checked(old('is_completed', $edu?->is_completed ?? true)) style="accent-color: var(--color-gold);">
        <span class="text-sm">Completed</span>
    </label>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Notes</label>
    <textarea name="notes" rows="2" class="w-full border rounded-lg px-3 py-2">{{ old('notes', $edu?->notes) }}</textarea>
</div>