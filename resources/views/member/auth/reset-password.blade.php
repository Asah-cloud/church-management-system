<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password — OLQP Madina</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-600 via-indigo-700 to-blue-900 min-h-screen flex items-center justify-center font-sans p-6">
    <div class="max-w-md w-full bg-white/10 backdrop-blur-xl p-10 rounded-3xl shadow-2xl border border-white/20">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-serif text-white mb-2">Reset Password</h1>
            <p class="text-blue-100">Enter the six-digit code sent to your phone, then choose a new password.</p>
        </div>

        @if (session('status'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/20 text-white text-sm border border-emerald-400/50">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/20 text-white text-sm border border-red-400/50">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('member.password.update') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-blue-50 mb-1.5 ml-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required autofocus
                       class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-50 mb-1.5 ml-1">SMS Reset Code</label>
                <input type="text" name="code" value="{{ old('code') }}" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required
                       class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white tracking-[0.5em] focus:outline-none focus:ring-2 focus:ring-white/50">
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-50 mb-1.5 ml-1">New Password</label>
                <input type="password" name="password" autocomplete="new-password" required
                       class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
            </div>
            <div>
                <label class="block text-sm font-medium text-blue-50 mb-1.5 ml-1">Confirm New Password</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" required
                       class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
            </div>
            <button type="submit" class="w-full py-4 rounded-xl bg-white text-indigo-900 font-bold shadow-lg hover:bg-blue-50 transition-all">Reset Password</button>
        </form>

        <p class="text-sm text-blue-100 text-center mt-8">
            <a href="{{ route('member.password.request') }}" class="text-white font-bold hover:underline">Request a new code</a>
        </p>
    </div>
</body>
</html>
