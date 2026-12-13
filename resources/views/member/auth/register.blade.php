<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register — OLQPMadina</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-blue-600 via-indigo-700 to-blue-900 min-h-screen flex items-center justify-center font-sans p-6">

    @php
        $activeTab = $errors->hasAny(['phone', 'alternative_phone', 'email'])
            ? 'contact'
            : ($errors->hasAny(['password', 'password_confirmation']) ? 'security' : 'personal');
    @endphp

    <div x-data="{ tab: @js($activeTab) }" class="max-w-2xl w-full bg-white/10 backdrop-blur-xl p-10 rounded-3xl shadow-2xl border border-white/20">
        
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo.png') }}" alt="Our Lady Queen of Peace Catholic Church logo" class="h-20 w-20 rounded-full bg-white p-1.5 mb-4 mx-auto shadow-lg shadow-blue-950/30">
            <h1 class="text-4xl font-serif text-white mb-2">Create Account</h1>

        </div>

        {{-- Tab Navigation --}}
        <div class="flex gap-2 mb-8 bg-white/10 p-1 rounded-xl">
            <button @click="tab = 'personal'" :class="tab === 'personal' ? 'bg-white text-indigo-900' : 'text-blue-100'" class="flex-1 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">Personal</button>
            <button @click="tab = 'contact'" :class="tab === 'contact' ? 'bg-white text-indigo-900' : 'text-blue-100'" class="flex-1 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">Contact</button>
            <button @click="tab = 'security'" :class="tab === 'security' ? 'bg-white text-indigo-900' : 'text-blue-100'" class="flex-1 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">Security</button>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/20 text-white text-sm border border-red-400/50 backdrop-blur-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('member.register') }}" class="space-y-6">
            @csrf

            {{-- Personal --}}
            <div x-show="tab === 'personal'" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">First Name</label><input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Other Name</label><input type="text" name="other_name" value="{{ old('other_name') }}" class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Surname</label><input type="text" name="surname" value="{{ old('surname') }}" required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Gender</label><select name="gender" class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50"><option value="">—</option><option value="male">Male</option><option value="female">Female</option></select></div>
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Date of Birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Small Christian Community</label>
                    <select name="scc" required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
                        <option value="" class="text-slate-900">Select your SCC</option>
                        @foreach (\App\Models\Member::SCC_OPTIONS as $value => $label)
                            <option value="{{ $value }}" class="text-slate-900" @selected(old('scc') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-blue-100">Your Parish ID will be assigned from this community.</p>
                </div>
            </div>

            {{-- Contact --}}
            <div x-show="tab === 'contact'" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Phone</label><input type="tel" name="phone" value="{{ old('phone') }}" placeholder="024 123 4567 or +1..." required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50"><p class="mt-1 text-xs text-blue-100">Ghana: 024 123 4567. Foreign: begin with + or 00.</p></div>
                    <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Alt. Phone</label><input type="tel" name="alternative_phone" value="{{ old('alternative_phone') }}" placeholder="Optional" class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                </div>
                <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50"></div>
            </div>

            {{-- Security --}}
            <div x-show="tab === 'security'" class="space-y-4">
                <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Password</label><input type="password" name="password" required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                <div><label class="block text-sm font-medium text-blue-50 mb-1 ml-1">Confirm Password</label><input type="password" name="password_confirmation" required class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50"></div>
                <button type="submit" class="w-full py-4 mt-4 rounded-xl bg-white text-indigo-900 font-bold shadow-lg hover:bg-blue-50 transition-all">Register</button>
            </div>
        </form>

        <p class="text-sm text-blue-100 text-center mt-8">
            Already have an account? <a href="{{ route('member.login') }}" class="text-white font-bold hover:underline">Sign in</a>
        </p>
    </div>

</body>
</html>
