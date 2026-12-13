@php
    $rec = $record ?? null;
@endphp

<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium mb-1">Sacrament</label>
        <select name="sacrament" required class="w-full border rounded-lg px-3 py-2">
            <option value="">—</option>
            @foreach (\App\Models\SacramentalRecord::SACRAMENTS as $value => $label)
                <option value="{{ $value }}" @selected(old('sacrament', $rec?->sacrament) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Date</label>
        <input type="date" name="date" value="{{ old('date', $rec?->date?->format('Y-m-d')) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
</div>

<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium mb-1">Parish</label>
        <input type="text" name="parish" value="{{ old('parish', $rec?->parish) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Priest</label>
        <input type="text" name="priest" value="{{ old('priest', $rec?->priest) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Certificate Number</label>
    <input type="text" name="certificate_number" value="{{ old('certificate_number', $rec?->certificate_number) }}" class="w-full border rounded-lg px-3 py-2">
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Certificate Upload</label>
    @if ($rec?->certificate_path)
        <p class="text-xs text-gray-500 mb-1">
            Current: <a href="{{ asset('storage/' . $rec->certificate_path) }}" target="_blank" class="underline" style="color: var(--color-rose);">View existing file</a>
        </p>
    @endif
    <input type="file" name="certificate" accept="image/*,.pdf"
           class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200">
    <p class="text-xs text-gray-400 mt-1">JPG, PNG, or PDF. Max 4MB.</p>
</div>
