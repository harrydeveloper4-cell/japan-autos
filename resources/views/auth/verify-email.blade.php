<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $config['site_name'] ?? 'Japan Auto Trading' }} - Email Verification</title>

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
                        <p class="text-sm text-ink-500">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
                    </div>

                    <!-- Session Status Message -->
                    @if (session('status') == 'verification-link-sent')
                        <div class="text-sm font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 p-3 rounded-xl text-center">
                            A new verification link has been sent to the email address you provided during registration.
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="space-y-4 pt-2">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="w-full h-12 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition shadow-lg shadow-accent-900/20">
                                Resend Verification Email
                            </button>
                        </form>

                        <div class="flex items-center justify-between pt-3 border-t border-ink-100">
                            <span class="text-xs text-ink-500">Need to switch accounts?</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-accent-900 hover:text-accent-800 font-bold transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-6 text-xs text-ink-400">
                &copy; {{ date('Y') }} {{ $config['site_name'] ?? 'Japan Auto Trading' }}. All rights reserved.
            </div>
        </div>

    </body>
</html>
