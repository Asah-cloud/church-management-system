<x-layouts.member>
    <div class="max-w-2xl">
        <p class="font-mono text-xs uppercase tracking-widest mb-1" style="color: var(--color-gold);">Account</p>
        <h2 class="font-display text-3xl mb-2">Edit Profile</h2>
        <div class="mb-8 space-y-1 text-sm" style="color: var(--color-mist);">
            <p>Parish ID: <span class="font-mono" style="color: var(--color-gold);">{{ $member->parish_id }}</span></p>
            <p>System Member ID: <span class="font-mono">{{ $member->global_member_id }}</span></p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(212,168,83,0.15); color: var(--color-gold);">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg text-sm" style="background-color: rgba(193,73,90,0.15); color: var(--color-rose);">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data" class="space-y-5 p-6 rounded-xl" style="background-color: var(--color-ivory); color: var(--color-ink-navy);">
            @csrf
            @method('PUT')

            {{-- Digital Photograph --}}
            <div class="flex items-center gap-4">
                <img src="{{ $member->photo ? asset('storage/' . $member->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($member->first_name . ' ' . $member->surname) . '&background=D4A853&color=141B2E' }}"
                    alt="Current photo"
                    class="w-20 h-20 rounded-full object-cover" style="border: 2px solid var(--color-gold);">
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1">Digital Photograph</label>
                    <input type="file" name="photo" accept="image/*"
                           class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG. Max 2MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Other Name</label>
                    <input type="text" name="other_name" value="{{ old('other_name', $member->other_name) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Surname</label>
                    <input type="text" name="surname" value="{{ old('surname', $member->surname) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $member->email) }}" required class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $member->phone) }}" required class="w-full border rounded-lg px-3 py-2">
                    <p class="mt-1 text-xs text-gray-400">Ghana: 024 123 4567. Foreign: begin with + or 00.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Alternative Phone</label>
                    <input type="tel" name="alternative_phone" value="{{ old('alternative_phone', $member->alternative_phone) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $member->date_of_birth?->format('Y-m-d')) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Gender</label>
                    <select name="gender" class="w-full border rounded-lg px-3 py-2">
                        <option value="">—</option>
                        <option value="male" @selected(old('gender', $member->gender) === 'male')>Male</option>
                        <option value="female" @selected(old('gender', $member->gender) === 'female')>Female</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nationality</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $member->nationality) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Marital Status</label>
                    <select name="marital_status" class="w-full border rounded-lg px-3 py-2">
                        <option value="">—</option>
                        @foreach (['single', 'married', 'divorced', 'widowed'] as $status)
                            <option value="{{ $status }}" @selected(old('marital_status', $member->marital_status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Occupation</label>
                    <input type="text" name="occupation" value="{{ old('occupation', $member->occupation) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Profession</label>
                    <input type="text" name="profession" value="{{ old('profession', $member->profession) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Residential Address</label>
                    <textarea name="address" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('address', $member->address) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">GPS Address</label>
                    <input type="text" name="gps_address" value="{{ old('gps_address', $member->gps_address) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200">
                <h3 class="font-display font-semibold mb-3 text-sm uppercase tracking-wide" style="color: var(--color-gold);">Church Information</h3>

                <div class="grid grid-cols-1 gap-4 mb-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Small Christian Community</label>
                        <select name="scc" required class="w-full border rounded-lg px-3 py-2">
                            <option value="">Select your SCC</option>
                            @foreach (\App\Models\Member::SCC_OPTIONS as $value => $label)
                                <option value="{{ $value }}" @selected(old('scc', $member->scc) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-400">Changing SCC updates your Parish ID.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Mass Centre</label>
                        <input type="text" name="mass_centre" value="{{ old('mass_centre', $member->mass_centre) }}" class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Home Station</label>
                        <input type="text" name="home_station" value="{{ old('home_station', $member->home_station) }}" class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Church Marriage Status</label>
                        <select name="church_marriage_status" class="w-full border rounded-lg px-3 py-2">
                            <option value="">â€”</option>
                            @foreach ([
                                'not_married' => 'Not Married',
                                'married_in_church' => 'Married in Church',
                                'married_outside_church' => 'Married Outside Church (Needs Blessing)',
                                'widowed' => 'Widowed',
                                'separated' => 'Separated',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('church_marriage_status', $member->church_marriage_status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Church Marriage Date</label>
                        <input type="date" name="date_of_marriage" value="{{ old('date_of_marriage', $member->date_of_marriage?->format('Y-m-d')) }}" class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-3 text-sm font-medium">
                        <input type="hidden" name="is_baptized" value="0">
                        <input type="checkbox" name="is_baptized" value="1" @checked((bool) old('is_baptized', $member->is_baptized)) class="rounded border-gray-300" style="accent-color: var(--color-gold);">
                        Baptized
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-3 text-sm font-medium">
                        <input type="hidden" name="is_confirmed" value="0">
                        <input type="checkbox" name="is_confirmed" value="1" @checked((bool) old('is_confirmed', $member->is_confirmed)) class="rounded border-gray-300" style="accent-color: var(--color-gold);">
                        Confirmed
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-3 text-sm font-medium">
                        <input type="hidden" name="first_holy_communion" value="0">
                        <input type="checkbox" name="first_holy_communion" value="1" @checked((bool) old('first_holy_communion', $member->first_holy_communion)) class="rounded border-gray-300" style="accent-color: var(--color-gold);">
                        First Holy Communion
                    </label>
                </div>
                <p class="mt-2 text-xs text-gray-400">These are marked automatically when you add Baptism, Confirmation, or First Holy Communion in the Sacraments section. You can still correct older profile records here.</p>
            </div>

            <div class="pt-4 border-t border-gray-200">
    <h3 class="font-display font-semibold mb-3 text-sm uppercase tracking-wide" style="color: var(--color-gold);">Family Information</h3>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium mb-1">Father's Name</label>
            <input type="text" name="father_name" value="{{ old('father_name', $member->father_name) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Mother's Name</label>
            <input type="text" name="mother_name" value="{{ old('mother_name', $member->mother_name) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
    </div>
    <p class="-mt-2 mb-4 text-xs text-gray-400">You can enter these names here, or link a Father or Mother from your Family page to fill the matching field automatically.</p>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium mb-1">Spouse</label>
            <input type="text" name="spouse_name" value="{{ old('spouse_name', $member->spouse_name) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Number of Children</label>
            <input type="number" value="{{ $member->number_of_children ?? 0 }}" disabled class="w-full border rounded-lg bg-gray-100 px-3 py-2 text-gray-600">
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Children's Names</label>
        <textarea rows="2" disabled class="w-full border rounded-lg bg-gray-100 px-3 py-2 text-gray-600">{{ $member->children_names }}</textarea>
        <p class="mt-1 text-xs text-gray-400">Managed automatically from your Family page when you add or update children.</p>
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Emergency Contact</label>
            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $member->emergency_contact_name) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Relationship</label>
            <input type="text" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $member->emergency_contact_relationship) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Emergency Phone</label>
            <input type="tel" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
    </div>
</div>

            <div class="pt-4 border-t border-gray-200 text-sm text-gray-500">
                <p><span class="font-medium">Parish ID:</span> {{ $member->parish_id }}</p>
                <p><span class="font-medium">System Member ID:</span> {{ $member->global_member_id }}</p>
                <p><span class="font-medium">Membership Status:</span> {{ ucfirst(str_replace('_', ' ', $member->membership_status)) }}</p>
                @if ($member->join_date)
                    <p><span class="font-medium">Join Date:</span> {{ $member->join_date->format('M j, Y') }}</p>
                @endif
                <p class="text-xs mt-1 text-gray-400">These fields are managed by the church administration.</p>
            </div>

            <button type="submit" class="px-6 py-3 rounded-lg font-medium transition-transform hover:scale-105" style="background-color: var(--color-gold); color: var(--color-ink-navy);">
                Save Changes
            </button>
        </form>
    </div>
</x-layouts.member>
