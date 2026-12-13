<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In —  Chapel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Applied the Blue Gradient here for the whole page --}}
<body class="bg-gradient-to-br from-blue-600 via-indigo-700 to-blue-900 min-h-screen flex items-center justify-center font-sans p-6">

    {{-- Glassmorphism Card: White/Translucent with a soft glow --}}
    <div class="max-w-md w-full bg-white/10 backdrop-blur-xl p-10 rounded-3xl shadow-2xl border border-white/20">
        
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo.png') }}" alt="Our Lady Queen of Peace Catholic Church logo" class="h-20 w-20 rounded-full bg-white p-1.5 mx-auto mb-4 shadow-lg shadow-blue-950/30">
            <h1 class="text-4xl font-serif text-white mb-2">Member Login</h1>
            <p class="text-blue-100">Welcome home, please sign in.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/20 text-white text-sm border border-emerald-400/50 backdrop-blur-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/20 text-white text-sm border border-red-400/50 backdrop-blur-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('member.login') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-blue-50 mb-1.5 ml-1">Email Address or Phone Number</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" placeholder="name@example.com or 024 123 4567"
                       class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all">
            </div>

            <div>
                <label class="block text-sm font-medium text-blue-50 mb-1.5 ml-1">Password</label>
                <input type="password" name="password" required
                       class="w-full border-none rounded-xl px-4 py-3 bg-white/20 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-blue-100 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-none bg-white/20 text-indigo-600 focus:ring-white">
                    Remember me
                </label>
                <a href="{{ route('member.password.request') }}" class="text-sm text-white font-semibold hover:underline">Forgot password?</a>
            </div>

            {{-- High Contrast Action Button --}}
            <button type="submit"
                    class="w-full py-4 rounded-xl bg-white text-indigo-900 font-bold 
                           shadow-lg shadow-black/20 
                           hover:bg-blue-50 hover:scale-[1.02] active:scale-[0.98] 
                           transition-all duration-300">
                Sign In
            </button>
        </form>

        <p class="text-sm text-blue-100 text-center mt-8">
            Don't have an account?
            <a href="{{ route('member.register') }}" class="text-white font-bold hover:underline">Register here</a>
        </p>
    </div>

</body>
</html>
