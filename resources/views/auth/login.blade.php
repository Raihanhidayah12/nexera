<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NEXERA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <style>
        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
        }

        .text-gradient {
            background: linear-gradient(to right, #9CA3AF, #F9FAFB);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-glass {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.25);
            backdrop-filter: blur(20px);
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 35px -18px rgba(15, 23, 42, 0.8);
        }

        .btn-primary {
            background: linear-gradient(to right, #4B5563, #6B7280);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #6B7280, #9CA3AF);
        }
    </style>
</head>
<body class="bg-[#020617] text-white min-h-screen flex items-center justify-center px-4">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-16 w-72 h-72 bg-red-600 rounded-full mix-blend-screen filter blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-purple-600 rounded-full mix-blend-screen filter blur-3xl opacity-20"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 w-64 h-64 bg-pink-500 rounded-full mix-blend-screen filter blur-3xl opacity-10"></div>
    </div>

    <div class="relative z-10 max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <div class="hidden md:block">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 mb-8 text-sm text-gray-400 hover:text-gray-200 transition">
                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full border border-gray-600">
                    ←
                </span>
                <span>Back to homepage</span>
            </a>

            <h1 class="text-3xl lg:text-4xl font-bold mb-4 leading-snug">
                Welcome back to <span class="text-gradient">NEXERA</span>
            </h1>
            <p class="text-gray-400 text-sm lg:text-base mb-6 max-w-md">
                Sign in to manage your projects, track progress, and collaborate with the NEXERA team on your digital experiences.
            </p>

            <div class="flex flex-wrap gap-4 text-xs text-gray-400">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Secure client dashboard
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
                    Real-time project updates
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-violet-400"></span>
                    Dedicated support
                </div>
            </div>
        </div>

        <div class="w-full">
            <div class="card-glass rounded-2xl p-6 sm:p-8 hover-lift">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-semibold mb-1">Sign in</h2>
                        <p class="text-xs sm:text-sm text-gray-400">Use your account credentials to continue.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <img src="/assets/logo.png" alt="NEXERA Logo" class="w-9 h-9 object-contain" />
                        <span class="text-sm font-semibold tracking-tight">NEXERA</span>
                    </div>
                </div>

                @if (session('status'))
                    <div class="mb-4 text-xs sm:text-sm text-emerald-300 bg-emerald-900/40 border border-emerald-700/60 rounded-lg px-3 py-2">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 text-xs sm:text-sm text-red-300 bg-red-900/40 border border-red-700/60 rounded-lg px-3 py-2">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs sm:text-sm font-medium text-gray-200">
                            Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="w-full rounded-lg border border-gray-700 bg-slate-900/70 px-3 py-2.5 text-sm text-gray-100 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                            placeholder="you@example.com"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs sm:text-sm font-medium text-gray-200">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-gray-400 hover:text-gray-200">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            class="w-full rounded-lg border border-gray-700 bg-slate-900/70 px-3 py-2.5 text-sm text-gray-100 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                            placeholder="••••••••"
                        >
                    </div>

                    <div class="flex items-center justify-between text-xs sm:text-sm text-gray-400">
                        <label class="inline-flex items-center gap-2">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-600 bg-slate-900 text-gray-300 focus:ring-gray-500"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <span>Remember me</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full btn-primary text-sm font-semibold text-white rounded-lg py-2.5 sm:py-3 mt-2 shadow-lg shadow-slate-900/60 hover:shadow-xl transition"
                    >
                        Sign in
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="mt-6 text-center text-xs sm:text-sm text-gray-400">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-gray-200 font-medium hover:underline">
                            Create one
                        </a>
                    </p>
                @endif
            </div>

            <p class="mt-4 text-[10px] sm:text-xs text-gray-500 text-center">
                Protected client area • NEXERA Digital Studio
            </p>
        </div>
    </div>
</body>
</html>

