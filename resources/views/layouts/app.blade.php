<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="@yield('meta_description', 'Marina Trader — Buy and sell quality used cars with confidence. Verified sellers, transparent pricing, and 24/7 support.')">

        <title>@yield('title', 'Home') — Marina Trader</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ink-800 bg-ink-50">
        <div x-data="{ showTop: false, openMenu: false }"
             @scroll.window="showTop = (window.scrollY > 400)"
             class="min-h-screen flex flex-col">

            <div class="hidden sm:block border-b border-ink-900/90 bg-ink-950 text-ink-200">
                <div class="section-inner !py-2 flex items-center justify-between gap-4 text-xs">
                    <div class="flex items-center gap-5">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-accent-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            150-Point Inspection on Every Car
                        </span>
                        <span class="hidden md:flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Verified Sellers Only
                        </span>
                        <span class="hidden lg:flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            24/7 Customer Support
                        </span>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="tel:+15551234567" class="flex items-center gap-1.5 hover:text-white transition">
                            <svg class="w-3.5 h-3.5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            +1 (555) 123-4567
                        </a>
                        <span class="h-4 w-px bg-ink-700"></span>
                        <a href="{{ url('/cars') }}" class="text-brand-300 hover:text-brand-200 font-semibold transition">
                            10,000+ Cars Listed →
                        </a>
                    </div>
                </div>
            </div>

            <nav class="sticky top-0 z-50 border-b border-ink-200/80 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/75">
                <div class="section-inner !py-0">
                    <div class="flex justify-between items-center h-16 lg:h-20">
                        <div class="flex items-center gap-10">
                            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0 group">
                                <div class="w-11 h-11 rounded-xl shadow-lg shadow-brand-600/20 bg-gradient-to-br from-brand-500 via-brand-600 to-brand-800 flex items-center justify-center transition group-hover:shadow-brand-600/30">
                                    <svg class="w-6.5 h-6.5 text-white" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/>
                                    </svg>
                                </div>
                                <div class="leading-tight">
                                    <span class="text-xl font-extrabold text-ink-900 tracking-tight">Marina</span>
                                    <span class="text-xl font-extrabold tracking-tight gradient-text">Trader</span>
                                </div>
                            </a>

                            <div class="hidden lg:flex items-center gap-1">
                                @php
                                    $navItems = [
                                        ['url' => url('/cars'), 'match' => 'cars*', 'label' => 'Find Cars', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>'],
                                        ['url' => url('/how-to-buy'), 'match' => 'how-to-buy*', 'label' => 'How to Buy', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
                                        ['url' => url('/about'), 'match' => 'about*', 'label' => 'About', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
                                        ['url' => url('/contact'), 'match' => 'contact*', 'label' => 'Contact', 'icon' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>'],
                                    ];
                                @endphp
                                @foreach($navItems as $item)
                                    <a href="{{ $item['url'] }}"
                                       class="nav-link {{ request()->is($item['match']) ? 'nav-link-active' : '' }}">
                                        {!! $item['icon'] !!}
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center gap-2 lg:gap-3">
                            @auth
                                <a href="{{ url('/cars/create') }}" class="hidden sm:inline-flex btn btn-accent btn-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Sell Your Car
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="hidden sm:inline-flex btn btn-secondary btn-md">
                                    Login
                                </a>
                                <a href="{{ url('/cars/create') }}" class="hidden md:inline-flex btn btn-accent btn-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Sell Your Car
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-md">
                                        Get Started
                                    </a>
                                @endif
                            @endauth

                            @auth
                                <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                                    <button @click="open = !open" class="flex items-center gap-2 px-2.5 py-2 rounded-xl border border-ink-200 hover:border-ink-300 bg-white hover:bg-ink-50 transition focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 via-brand-600 to-brand-800 flex items-center justify-center text-white text-sm font-bold shadow-md shadow-brand-600/15">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                        <svg class="w-4 h-4 text-ink-500 transition" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.068l3.71-3.838a.75.75 0 111.08 1.04l-4.25 4.399a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                                    </button>
                                    <div x-show="open"
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 -translate-y-1"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 -translate-y-1"
                                         x-cloak
                                         class="absolute right-0 z-50 mt-2 w-60 origin-top-right rounded-2xl border border-ink-200 bg-white shadow-card-hover overflow-hidden">
                                        <div class="px-4 py-3 bg-gradient-to-br from-brand-50 to-white border-b border-ink-100">
                                            <p class="text-sm font-bold text-ink-900 truncate">{{ Auth::user()->name }}</p>
                                            <p class="text-xs text-ink-500 truncate">{{ Auth::user()->email }}</p>
                                            <span class="badge badge-primary mt-2">
                                                <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                                                {{ ucfirst(Auth::user()->role) }}
                                            </span>
                                        </div>
                                        <div class="py-2">
                                            @if(Auth::user()->isBuyer())
                                                <a href="{{ url('/dashboard/buyer') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 hover:bg-ink-50 hover:text-ink-900 transition">
                                                    <svg class="w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                                    My Dashboard
                                                </a>
                                            @else
                                                <a href="{{ Auth::user()->isSeller() ? url('/dashboard/seller') : route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 hover:bg-ink-50 hover:text-ink-900 transition">
                                                    <svg class="w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                    {{ Auth::user()->isSeller() ? 'Seller Dashboard' : 'Dashboard' }}
                                                </a>
                                            @endif
                                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 hover:bg-ink-50 hover:text-ink-900 transition">
                                                <svg class="w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                Profile Settings
                                            </a>
                                            <a href="{{ url('/cars/create') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-ink-700 hover:bg-ink-50 hover:text-ink-900 transition md:hidden">
                                                <svg class="w-4 h-4 text-ink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                Sell Your Car
                                            </a>
                                        </div>
                                        <div class="border-t border-ink-100 py-2">
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                                    Log Out
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endauth

                            <button @click="openMenu = ! openMenu" class="inline-flex lg:hidden items-center justify-center p-2 rounded-xl text-ink-600 hover:text-ink-900 hover:bg-ink-100 transition focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                <svg x-show="!openMenu" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                                <svg x-show="openMenu" x-cloak class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div x-show="openMenu"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     x-cloak
                     class="lg:hidden border-t border-ink-200 bg-white shadow-lg">
                    <div class="section-inner !py-4 space-y-1">
                        @foreach($navItems as $item)
                            <a href="{{ $item['url'] }}" class="nav-link w-full {{ request()->is($item['match']) ? 'nav-link-active' : '' }}">
                                {!! $item['icon'] !!}
                                {{ $item['label'] }}
                            </a>
                        @endforeach

                        @guest
                            <div class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-ink-100">
                                <a href="{{ route('login') }}" class="btn btn-secondary btn-md justify-center">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-primary btn-md justify-center">Register</a>
                            </div>
                            <a href="{{ url('/cars/create') }}" class="btn btn-accent btn-md w-full justify-center mt-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Sell Your Car
                            </a>
                        @endauth
                    </div>
                </div>
            </nav>

            <div class="sticky top-16 lg:top-20 z-40 pointer-events-none">
                <div class="section-inner !py-0 pt-3 space-y-2 pointer-events-auto">
                    @if(session()->has('success'))
                        <div class="alert alert-success shadow-lg shadow-emerald-500/10 animate-slide-down">
                            <svg class="w-5 h-5 shrink-0 mt-0.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-error shadow-lg shadow-red-500/10 animate-slide-down">
                            <svg class="w-5 h-5 shrink-0 mt-0.5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/></svg>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                    @if(session()->has('info'))
                        <div class="alert alert-info shadow-lg shadow-brand-500/10 animate-slide-down">
                            <svg class="w-5 h-5 shrink-0 mt-0.5 text-brand-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/></svg>
                            <div>{{ session('info') }}</div>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-error shadow-lg shadow-red-500/10 animate-slide-down">
                            <svg class="w-5 h-5 shrink-0 mt-0.5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/></svg>
                            <div>
                                <p class="mb-1">Please fix the following errors:</p>
                                <ul class="list-disc list-inside text-xs space-y-0.5 opacity-90">
                                    @foreach($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @isset($header)
                <header class="bg-white/80 backdrop-blur border-b border-ink-200/60">
                    <div class="section-inner py-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="relative mt-auto text-ink-300 overflow-hidden bg-[radial-gradient(ellipse_at_top_left,_rgba(59,130,246,0.12),_transparent_50%),radial-gradient(ellipse_at_bottom_right,_rgba(249,115,22,0.08),_transparent_50%)] bg-ink-950">
                <div class="section-inner py-14 lg:py-20">
                    <div class="card border-0 !bg-gradient-to-r !from-brand-600/95 !via-brand-600 !to-accent-500 !text-white shadow-2xl shadow-brand-900/40 overflow-hidden -mt-28 mb-16 relative">
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_20%_20%,white,transparent_45%),radial-gradient(circle_at_80%_80%,white,transparent_40%)]"></div>
                        <div class="relative grid md:grid-cols-2 gap-8 items-center px-6 sm:px-10 py-10 sm:py-12">
                            <div>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-[0.14em] bg-white/15 backdrop-blur text-white px-3 py-1 rounded-full ring-1 ring-white/30">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.5 5.5A3.5 3.5 0 016 2h8a3.5 3.5 0 013.5 3.5v1a.5.5 0 01-.5.5H3a.5.5 0 01-.5-.5v-1zM2 11h16v3.5A3.5 3.5 0 0114.5 18h-9A3.5 3.5 0 012 14.5V11z"/></svg>
                                    Newsletter
                                </span>
                                <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">Get weekly handpicked car deals in your inbox</h3>
                                <p class="mt-2 text-white/80 max-w-lg">Join 25,000+ smart buyers. Price drops, fresh listings, and buying tips — every Tuesday.</p>
                            </div>
                            <form class="w-full" onsubmit="event.preventDefault(); this.querySelector('button').innerText='Subscribed ✓';">
                                @csrf
                                <label class="sr-only" for="newsletter-email">Email</label>
                                <div class="flex flex-col sm:flex-row gap-2 bg-white/10 backdrop-blur p-1.5 rounded-2xl ring-1 ring-white/25 shadow-inner">
                                    <input id="newsletter-email" type="email" required placeholder="you@example.com"
                                           class="flex-1 px-4 py-3 rounded-xl bg-white text-ink-900 placeholder:text-ink-400 focus:outline-none focus:ring-2 focus:ring-white/40">
                                    <button type="submit" class="btn btn-md bg-ink-950 hover:bg-ink-900 text-white">
                                        Subscribe
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </button>
                                </div>
                                <p class="text-[11px] mt-2 text-white/70 pl-2">No spam. Unsubscribe anytime.</p>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-12">
                        <div class="lg:col-span-4">
                            <a href="{{ url('/') }}" class="flex items-center gap-2.5 mb-5">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-brand-500 to-brand-800 shadow-lg shadow-brand-900/50 flex items-center justify-center">
                                    <svg width="24" height="24" fill="none" stroke="white" stroke-width="2.1" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/>
                                    </svg>
                                </div>
                                <div class="leading-tight">
                                    <span class="text-xl font-extrabold tracking-tight text-white">Marina</span>
                                    <span class="text-xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-brand-300 to-accent-300">Trader</span>
                                </div>
                            </a>
                            <p class="text-sm text-ink-400 leading-relaxed max-w-sm mb-6">Your trusted partner in finding the perfect car. Quality vehicles, transparent deals, and exceptional customer service every step of the way.</p>
                            <div class="grid grid-cols-3 gap-3 mb-6">
                                <div class="text-center p-3 rounded-xl bg-white/5 ring-1 ring-white/10">
                                    <div class="text-lg font-extrabold text-white">10K+</div>
                                    <div class="text-[11px] text-ink-400 mt-0.5">Listings</div>
                                </div>
                                <div class="text-center p-3 rounded-xl bg-white/5 ring-1 ring-white/10">
                                    <div class="text-lg font-extrabold text-white">500+</div>
                                    <div class="text-[11px] text-ink-400 mt-0.5">Sellers</div>
                                </div>
                                <div class="text-center p-3 rounded-xl bg-white/5 ring-1 ring-white/10">
                                    <div class="text-lg font-extrabold text-white">98%</div>
                                    <div class="text-[11px] text-ink-400 mt-0.5">Satisfaction</div>
                                </div>
                            </div>
                            <div class="flex gap-2.5">
                                @foreach(['x','fb','ig','yt'] as $s)
                                    <a href="#" aria-label="social" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-brand-600/30 ring-1 ring-white/10 hover:ring-brand-400/30 flex items-center justify-center text-ink-300 hover:text-white transition">
                                        @if($s==='x')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2H21l-6.52 7.45L22 22h-6.86l-4.62-5.94L4.9 22H2l7.06-8.06L2 2h7.02l4.18 5.45L18.244 2Zm-2.41 18h1.94L8.32 4H6.24l9.594 16Z"/></svg>
                                        @elseif($s==='fb')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                                        @elseif($s==='ig')
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <h3 class="text-white font-bold tracking-tight mb-4">Quick Links</h3>
                            <ul class="space-y-2.5">
                                @foreach([['/cars','Find Cars'],['/cars/create','Sell Your Car'],['/how-to-buy','How to Buy'],['/about','About Us'],['/contact','Contact']] as [$u,$l])
                                    <li><a href="{{ url($u) }}" class="text-sm text-ink-400 hover:text-white transition inline-flex items-center gap-1.5 group">
                                        <span class="w-0 group-hover:w-3 h-px bg-accent-400 transition-all"></span>{{ $l }}
                                    </a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="lg:col-span-2">
                            <h3 class="text-white font-bold tracking-tight mb-4">Support</h3>
                            <ul class="space-y-2.5">
                                @foreach([['#','Help Center'],['#','FAQ'],['#','Privacy Policy'],['#','Terms of Service'],['#','Refund Policy']] as [$u,$l])
                                    <li><a href="{{ $u }}" class="text-sm text-ink-400 hover:text-white transition inline-flex items-center gap-1.5 group">
                                        <span class="w-0 group-hover:w-3 h-px bg-accent-400 transition-all"></span>{{ $l }}
                                    </a></li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="lg:col-span-4">
                            <h3 class="text-white font-bold tracking-tight mb-4">Get in Touch</h3>
                            <ul class="space-y-3.5">
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </span>
                                    <span class="text-sm text-ink-300 leading-snug">123 Auto Plaza Blvd<br><span class="text-ink-500">Business District, 10001</span></span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </span>
                                    <a href="tel:+15551234567" class="text-sm text-ink-300 hover:text-white transition">+1 (555) 123-4567</a>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <a href="mailto:info@marinatrader.com" class="text-sm text-ink-300 hover:text-white transition">info@marinatrader.com</a>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                    <div class="text-sm text-ink-300">Mon — Sat: 9:00 AM – 6:00 PM<br><span class="text-ink-500">Sunday: Closed</span></div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="border-t border-white/10 mt-14 pt-6 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-ink-500">
                        <p>© {{ date('Y') }} Marina Trader. All rights reserved.</p>
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                            <a href="#" class="hover:text-white transition">Privacy Policy</a>
                            <a href="#" class="hover:text-white transition">Terms of Service</a>
                            <a href="#" class="hover:text-white transition">Cookie Preferences</a>
                            <span class="hidden md:inline-flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                All systems operational
                            </span>
                        </div>
                    </div>
                </div>
            </footer>

            <button x-show="showTop"
                    x-transition
                    x-cloak
                    @click="window.scrollTo({top:0, behavior:'smooth'})"
                    aria-label="Scroll to top"
                    class="fixed bottom-6 right-6 z-50 btn btn-primary btn-sm shadow-2xl shadow-brand-900/40 !w-11 !h-11 !p-0 rounded-full">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
            </button>
        </div>
    </body>
</html>
