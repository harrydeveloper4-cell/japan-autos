<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $config['site_name'] ?? 'Japan Auto Trading' }} - Register</title>

        <link rel="icon" href="{{ asset($config['logo'] ?? '') }}" type="image/png">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts & Tailwind CSS (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-brand-950 min-h-screen flex items-center justify-center p-6">

        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-accent-900 via-accent-600 to-brand-600"></div>

                <div class="p-8 space-y-6">
                    <!-- Logo & Brand Header -->
                    <div class="text-center space-y-3">
                        <div class="flex justify-center">
                            @if(!empty($config['logo']))
                                <img src="{{ asset($config['logo']) }}" alt="Logo" class="h-14 w-auto">
                            @else
                                <span class="text-2xl font-black uppercase tracking-tighter text-brand-950">{{ $config['site_name'] ?? 'Japan Auto Trading' }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-ink-500">Create your new account</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Full Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                class="w-full rounded-xl border border-ink-200 bg-ink-50 px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition">
                            @error('name')
                                <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                class="w-full rounded-xl border border-ink-200 bg-ink-50 px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition">
                            @error('email')
                                <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Password</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                class="w-full rounded-xl border border-ink-200 bg-ink-50 px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition">
                            @error('password')
                                <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Confirm Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                class="w-full rounded-xl border border-ink-200 bg-ink-50 px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition">
                            @error('password_confirmation')
                                <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit Button & Login Link -->
                        <div class="pt-2 space-y-4">
                            <button type="submit" class="w-full h-12 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition shadow-lg shadow-accent-900/20">
                                Register
                            </button>

                            <div class="text-center text-sm text-ink-500">
                                Already registered?
                                <a href="{{ route('login') }}" class="text-accent-900 hover:text-accent-800 font-bold transition">
                                    Log in
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-6 text-xs text-ink-400">
                &copy; {{ date('Y') }} {{ $config['site_name'] ?? 'Japan Auto Trading' }}. All rights reserved.
            </div>
        </div>

    </body>
</html>
