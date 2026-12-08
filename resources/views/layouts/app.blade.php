<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="@yield('meta_description', 'Marina Trader — Buy and sell quality used cars with confidence. Verified sellers, transparent pricing, and 24/7 support.')">

        <title>@yield('title', 'Home') — {{ $config['site_name'] }}</title>
        
        <link rel="icon" href="{{ asset($config['logo']) }}" type="image/png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ink-800 bg-ink-50">
        <div x-data="{ showTop: false, openMenu: false }"
             @scroll.window="showTop = (window.scrollY > 400)"
             class="min-h-screen flex flex-col">

            <div class="hidden sm:block border-b border-brand-900 bg-brand-950 text-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-6">
                        <span class="flex items-center gap-1.5 hover:text-accent-300 transition cursor-pointer">
                            <i class="fa-solid fa-earth-americas text-accent-400"></i>
                            Global Exporter
                        </span>
                        <span class="flex items-center gap-1.5 hover:text-accent-300 transition cursor-pointer">
                            <i class="fa-solid fa-shield-halved text-accent-400"></i>
                            Safe & Secure Trade
                        </span>
                    </div>
                    <div class="flex items-center gap-6">
                        @guest
                            <a href="{{ route('login') }}" class="hover:text-accent-300 transition">Login</a>
                            <a href="{{ route('register') }}" class="hover:text-accent-300 transition">Register</a>
                        @else
                            <span class="text-accent-300">Welcome, {{ Auth::user()->name }}</span>
                        @endguest
                        <div class="flex items-center gap-3 ml-4 border-l border-white/20 pl-4">
                            <span class="hover:text-accent-300 transition cursor-pointer">English</span>
                            <span class="hover:text-accent-300 transition cursor-pointer">USD ($)</span>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="sticky top-0 z-50 bg-white shadow-md">
                <!-- Middle Bar: Logo & Search -->
                <div class="border-b border-gray-100">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
                        <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                            @if(isset($config['logo']) && !empty($config['logo']))
                                <img src="{{ asset($config['logo']) }}" alt="{{ $config['site_name'] ?? 'Logo' }}" class="h-12 md:h-14">
                            @else
                                <div class="flex items-center gap-2">
                                    <div class="w-12 h-12 rounded-lg bg-brand-950 flex items-center justify-center text-white">
                                        <i class="fa-solid fa-car-side text-2xl"></i>
                                    </div>
                                    <span class="text-2xl font-black text-brand-950 tracking-tighter uppercase italic">
                                        {{ $config['site_name'] ?? 'Marina' }} <span class="text-accent-900">Trader</span>
                                    </span>
                                </div>
                            @endif
                        </a>

                        <div class="flex-1 max-w-2xl w-full">
                            <form action="{{ url('/cars') }}" method="GET" class="relative group">
                                <input type="text" name="search" placeholder="Search by Make, Model, or Keyword..." 
                                       class="w-full pl-5 pr-12 py-3 border-2 border-brand-900 rounded-lg focus:ring-0 focus:border-accent-900 transition-all placeholder:text-gray-400">
                                <button type="submit" class="absolute right-0 top-0 bottom-0 px-5 bg-brand-950 text-white rounded-r-md hover:bg-accent-900 transition-colors">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </form>
                        </div>

                        <div class="hidden lg:flex items-center gap-4 text-brand-950">
                            <div class="flex flex-col items-end">
                                <span class="text-[10px] uppercase font-bold text-gray-400">Call Us Now</span>
                                <a href="tel:{{ $config['number'] }}" class="text-lg font-black hover:text-accent-900 transition leading-none">
                                    {{ $config['number'] }}
                                </a>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-950">
                                <i class="fa-solid fa-phone-volume"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar: Main Menu -->
                <div class="bg-brand-950 hidden md:block">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between h-12">
                            <div class="flex items-center gap-1">
                                @php
                                    $navItems = [
                                        ['url' => url('/'), 'match' => '/', 'label' => 'Home', 'icon' => 'fa-house'],
                                        ['url' => url('/cars'), 'match' => 'cars*', 'label' => 'Inventory', 'icon' => 'fa-car'],
                                        ['url' => url('/how-to-buy'), 'match' => 'how-to-buy*', 'label' => 'How to Buy', 'icon' => 'fa-circle-info'],
                                        ['url' => url('/about'), 'match' => 'about*', 'label' => 'Our Company', 'icon' => 'fa-building'],
                                        ['url' => url('/contact'), 'match' => 'contact*', 'label' => 'Contact Us', 'icon' => 'fa-envelope'],
                                    ];
                                @endphp
                                @foreach($navItems as $item)
                                    <a href="{{ $item['url'] }}"
                                       class="flex items-center gap-2 px-5 h-12 text-sm font-bold text-white hover:bg-accent-900 transition-colors {{ request()->is($item['match']) ? 'bg-accent-900' : '' }}">
                                        <i class="fa-solid {{ $item['icon'] }} text-xs opacity-70"></i>
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                            
                            @auth
                                <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                                    <button @click="open = !open" class="flex items-center gap-2 px-4 h-12 bg-white/10 hover:bg-white/20 text-white transition font-bold text-sm">
                                        <i class="fa-solid fa-user-circle text-lg"></i>
                                        My Account
                                        <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open ? 'rotate-180' : ''"></i>
                                    </button>
                                    <div x-show="open" x-cloak
                                         class="absolute right-0 mt-0 w-56 bg-white shadow-2xl rounded-b-lg border-t-2 border-accent-900 z-[60] py-2 overflow-hidden">
                                        <div class="px-4 py-2 border-b border-gray-100 bg-gray-50">
                                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Signed in as</p>
                                            <p class="text-sm font-black text-brand-950 truncate">{{ Auth::user()->name }}</p>
                                        </div>
                                        <div class="py-1">
                                            @if(Auth::user()->isBuyer())
                                                <a href="{{ url('/buyer/dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-950 font-bold transition">
                                                    <i class="fa-solid fa-gauge-high w-4 opacity-50"></i> Dashboard
                                                </a>
                                            @elseif(Auth::user()->isSeller())
                                                <a href="{{ url('/seller/dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-950 font-bold transition">
                                                    <i class="fa-solid fa-gauge-high w-4 opacity-50"></i> Seller Dashboard
                                                </a>
                                            @else
                                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-950 font-bold transition">
                                                    <i class="fa-solid fa-gauge-high w-4 opacity-50"></i> Admin Dashboard
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-accent-900 hover:bg-red-50 font-bold transition text-left">
                                                    <i class="fa-solid fa-power-off w-4 opacity-70"></i> Log Out
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Mobile Navigation -->
                <div class="md:hidden border-t border-gray-100 bg-white">
                    <div class="flex items-center justify-around py-2">
                        @foreach($navItems as $item)
                            <a href="{{ $item['url'] }}" class="flex flex-col items-center gap-1 text-[10px] font-bold {{ request()->is($item['match']) ? 'text-accent-900' : 'text-brand-950' }}">
                                <i class="fa-solid {{ $item['icon'] }} text-base"></i>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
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

            <footer class="bg-brand-950 text-white pt-16 pb-8 border-t-4 border-accent-900">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                        <!-- Company Info -->
                        <div class="space-y-6">
                            <a href="{{ url('/') }}" class="inline-block">
                                @if(isset($config['logo']) && !empty($config['logo']))
                                    <img src="{{ asset($config['logo']) }}" alt="Logo" class="h-12 brightness-0 invert">
                                @else
                                    <span class="text-2xl font-black italic tracking-tighter uppercase">
                                        {{ $config['site_name'] ?? 'Marina' }} <span class="text-accent-900">Trader</span>
                                    </span>
                                @endif
                            </a>
                            <p class="text-gray-400 text-sm leading-relaxed">
                                Marina Trader is a leading global vehicle exporter. We provide high-quality used cars with a seamless buying experience and trusted logistics support.
                            </p>
                            <div class="flex items-center gap-4">
                                @php
                                    $socials = ['facebook', 'instagram', 'youtube', 'x'];
                                @endphp
                                @foreach($socials as $social)
                                    @if(isset($config[$social]) && !empty($config[$social]))
                                        <a href="{{ $config[$social] }}" target="_blank" class="w-10 h-10 rounded bg-white/5 flex items-center justify-center hover:bg-accent-900 transition-colors text-lg">
                                            <i class="fa-brands fa-{{ $social === 'x' ? 'x-twitter' : $social }}"></i>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div>
                            <h4 class="text-lg font-black mb-6 uppercase tracking-wider border-l-4 border-accent-900 pl-3">Inventory</h4>
                            <ul class="space-y-3 text-sm font-bold text-gray-400">
                                <li><a href="{{ url('/cars') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> All Used Cars</a></li>
                                <li><a href="{{ url('/cars?condition=new') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> New Arrivals</a></li>
                                <li><a href="{{ url('/cars?make=Toyota') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Toyota Cars</a></li>
                                <li><a href="{{ url('/cars?make=Honda') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Honda Cars</a></li>
                                <li><a href="{{ url('/cars?make=Nissan') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Nissan Cars</a></li>
                            </ul>
                        </div>

                        <!-- Support -->
                        <div>
                            <h4 class="text-lg font-black mb-6 uppercase tracking-wider border-l-4 border-accent-900 pl-3">Support</h4>
                            <ul class="space-y-3 text-sm font-bold text-gray-400">
                                <li><a href="{{ url('/how-to-buy') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> How to Buy</a></li>
                                <li><a href="{{ url('/about') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Why Choose Us</a></li>
                                <li><a href="{{ url('/contact') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Contact Support</a></li>
                                <li><a href="#" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Terms & Conditions</a></li>
                                <li><a href="#" class="hover:text-white transition-colors flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[10px] text-accent-900"></i> Privacy Policy</a></li>
                            </ul>
                        </div>

                        <!-- Contact -->
                        <div>
                            <h4 class="text-lg font-black mb-6 uppercase tracking-wider border-l-4 border-accent-900 pl-3">Get In Touch</h4>
                            <ul class="space-y-4 text-sm">
                                <li class="flex items-start gap-4">
                                    <div class="w-10 h-10 shrink-0 rounded bg-white/5 flex items-center justify-center text-accent-900">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <span class="text-gray-400 font-bold leading-tight">{{ $config['address'] }}</span>
                                </li>
                                <li class="flex items-center gap-4">
                                    <div class="w-10 h-10 shrink-0 rounded bg-white/5 flex items-center justify-center text-accent-900">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>
                                    <a href="tel:{{ $config['number'] }}" class="text-gray-400 font-bold hover:text-white transition">{{ $config['number'] }}</a>
                                </li>
                                <li class="flex items-center gap-4">
                                    <div class="w-10 h-10 shrink-0 rounded bg-white/5 flex items-center justify-center text-accent-900">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <a href="mailto:{{ $config['email'] }}" class="text-gray-400 font-bold hover:text-white transition">{{ $config['email'] }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="bg-white/5 rounded-xl p-8 mb-12 border border-white/10">
                        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
                            <div class="max-w-lg">
                                <h3 class="text-2xl font-black mb-2 uppercase tracking-tighter">Subscribe to Newsletter</h3>
                                <p class="text-gray-400 text-sm font-bold">Get updates on new stock and exclusive car deals delivered to your inbox.</p>
                            </div>
                            <form action="{{ route('submit-newsletter') }}" method="POST" class="flex-1 w-full max-w-md">
                                @csrf
                                <div class="flex gap-2 p-1 bg-white rounded-lg">
                                    <input type="email" name="email" placeholder="Your Email Address" required
                                           class="flex-1 border-none focus:ring-0 text-brand-950 font-bold px-4 py-3 rounded-l-lg">
                                    <button type="submit" class="bg-accent-900 text-white px-8 py-3 rounded-md font-black uppercase tracking-widest hover:bg-brand-900 transition-colors">
                                        Join
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Bottom -->
                    <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4 text-[10px] font-black uppercase tracking-widest text-gray-500">
                        <p>© {{ date('Y') }} {{ $config['site_name'] }} Japan Global. All Rights Reserved.</p>
                        <div class="flex items-center gap-6">
                            <a href="#" class="hover:text-white transition">Sitemap</a>
                            <a href="#" class="hover:text-white transition">Cookie Policy</a>
                            <div class="flex items-center gap-2 text-emerald-500">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Server Status: Online
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-12">
                        <div class="lg:col-span-4">
                            <a href="{{ url('/') }}" class="flex items-center gap-2.5 mb-5">
                                <img src="{{ asset($config['logo']) }}" alt="{{ $config['site_name'] ?? 'Logo' }}" class="h-11 object-cover rounded-xl shadow-lg shadow-brand-600/20">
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
                                @php
                                    // Social keys ko database variables ke sath map kiya gaya hai
                                    $socials = [
                                        'x' => $config['x'] ?? '',
                                        'fb' => $config['facebook'] ?? '',
                                        'ig' => $config['instagram'] ?? '',
                                        'yt' => $config['youtube'] ?? ''
                                    ];
                                @endphp

                                @foreach($socials as $key => $url)
                                    @if(!empty($url))
                                        <a href="{{ $url }}" target="_blank" aria-label="{{ $key }}" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-brand-600/30 ring-1 ring-white/10 hover:ring-brand-400/30 flex items-center justify-center text-ink-300 hover:text-white transition">
                                            @if($key === 'x')
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2H21l-6.52 7.45L22 22h-6.86l-4.62-5.94L4.9 22H2l7.06-8.06L2 2h7.02l4.18 5.45L18.244 2Zm-2.41 18h1.94L8.32 4H6.24l9.594 16Z"/></svg>
                                            @elseif($key === 'fb')
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                                            @elseif($key === 'ig')
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                            @endif
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-4">
                            <h3 class="text-white font-bold tracking-tight mb-4">Quick Links</h3>
                            <ul class="space-y-2.5">
                                @foreach([['/cars','Find Cars'],['/cars/create','Sell Your Car'],['/how-to-buy','How to Buy'],['/about','About Us'],['/contact','Contact']] as [$u,$l])
                                    <li><a href="{{ url($u) }}" class="text-sm text-ink-400 hover:text-white transition inline-flex items-center gap-1.5 group">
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
                                    <span class="text-sm text-ink-300 leading-snug">{{ $config['address'] }}</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </span>
                                    <a href="tel:{{ $config['number'] }}" class="text-sm text-ink-300 hover:text-white transition">{{ $config['number'] }}</a>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <a href="mailto:{{ $config['email'] }}" class="text-sm text-ink-300 hover:text-white transition">{{ $config['email'] }}</a>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-brand-600/20 ring-1 ring-brand-500/30 text-brand-300 flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </span>
                                    <div class="text-sm text-ink-300">Mon — Sat: {{ $config['mon-sat'] }}<br><span class="text-ink-500">Sunday: {{ $config['sunday'] }}</span></div>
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
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Saare alerts ko target karein jo is wrapper ke andar hain
                const alerts = document.querySelectorAll('.sticky .alert');
                
                if (alerts.length > 0) {
                    setTimeout(function () {
                        alerts.forEach(alert => {
                            // Smooth fade out animation ke liye opacity aur transition set karein
                            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            alert.style.opacity = '0';
                            alert.style.transform = 'translateY(-10px)';
                            
                            // Animation complete hone ke baad DOM se element remove kar dein
                            setTimeout(() => {
                                alert.remove();
                            }, 500);
                        });
                    }, 5000); // 5000ms = 5 seconds
                }
            });
        </script>
    </body>
</html>
