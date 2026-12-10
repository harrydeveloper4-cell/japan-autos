<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="@yield('meta_description', ($config['site_name'] ?? 'Japan Auto Trading') . ' — Buy inspected used cars, trucks, SUVs, vans and buses direct from Japan at FOB prices with full export and shipping support.')">

        <title>@yield('title', 'Home') | {{ $config['site_name'] ?? 'Japan Auto Trading' }}</title>

        <link rel="icon" href="{{ asset($config['logo'] ?? 'favicon.ico') }}" type="image/png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ink-800 bg-white">
        @php
            $navItems = [
                ['url' => url('/'), 'match' => '/', 'label' => 'Home'],
                ['url' => url('/cars'), 'match' => 'cars*', 'label' => 'Inventory'],
                ['url' => url('/how-to-buy'), 'match' => 'how-to-buy*', 'label' => 'How to Buy'],
                ['label' => 'Resources', 'match' => 'shipping*|import-guides*|faq*', 'children' => [
                    ['url' => url('/shipping'), 'match' => 'shipping*', 'label' => 'Shipping & Logistics', 'icon' => 'fa-ship'],
                    ['url' => url('/import-guides'), 'match' => 'import-guides*', 'label' => 'Country Import Guides', 'icon' => 'fa-earth-americas'],
                    ['url' => url('/faq'), 'match' => 'faq*', 'label' => 'FAQ', 'icon' => 'fa-circle-question'],
                ]],
                ['url' => url('/about'), 'match' => 'about*', 'label' => 'Our Company'],
                ['url' => url('/contact'), 'match' => 'contact*', 'label' => 'Contact Us'],
            ];
        @endphp

        <div x-data="{ mobileOpen: false, showTop: false }"
             @scroll.window="showTop = (window.scrollY > 500)"
             class="min-h-screen flex flex-col">

            <!-- Utility top bar -->
            <div class="hidden md:block bg-brand-950 text-white border-b border-white/10">
                <div class="site-wrap flex items-center justify-between h-9 text-xs font-medium">
                    <div class="flex items-center gap-6">
                        <a href="tel:{{ $config['number'] ?? '' }}" class="site-topbar-link">
                            <i class="fa-solid fa-phone-volume text-accent-400"></i>
                            {{ $config['number'] ?? '' }}
                        </a>
                        <a href="mailto:{{ $config['email'] ?? '' }}" class="site-topbar-link">
                            <i class="fa-solid fa-envelope text-accent-400"></i>
                            {{ $config['email'] ?? '' }}
                        </a>
                    </div>
                    <div class="flex items-center gap-5">
                        <span class="site-topbar-link"><i class="fa-solid fa-earth-americas text-accent-400"></i> Worldwide Export</span>
                        <span class="site-topbar-link"><i class="fa-solid fa-shield-halved text-accent-400"></i> Safe &amp; Secure Trade</span>

                    </div>
                </div>
            </div>

            <!-- Main header -->
            <header class="sticky top-0 z-50 bg-white shadow-[0_2px_18px_rgba(2,20,45,0.08)]">
                <div class="site-wrap">
                    <div class="flex items-center gap-4 lg:gap-8 py-3.5">
                        <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                            @if(!empty($config['logo']))
                                <img src="{{ asset($config['logo']) }}" alt="{{ $config['site_name'] ?? 'Logo' }}" class="h-11 lg:h-14 w-auto">
                            @else
                                <span class="w-11 h-11 rounded-xl bg-brand-950 flex items-center justify-center text-white">
                                    <i class="fa-solid fa-car-side text-xl"></i>
                                </span>
                                <span class="text-xl lg:text-2xl font-black text-brand-950 tracking-tighter uppercase">
                                    {{ $config['site_name'] ?? 'Japan Auto Trading' }}
                                </span>
                            @endif
                        </a>

                        <!-- Search -->
                        <div class="hidden md:block flex-1 max-w-2xl">
                            <form action="{{ url('/cars') }}" method="GET" class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-ink-400 text-sm"></i>
                                <input type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Search by make, model or keyword…"
                                       class="site-search !pl-12">
                                <button type="submit" aria-label="Search"
                                        class="absolute right-1.5 top-1.5 bottom-1.5 px-5 bg-accent-900 hover:bg-accent-800 text-white rounded-full font-bold text-sm transition-colors">
                                    Search
                                </button>
                            </form>
                        </div>

                        <!-- Contact / account -->
                        <div class="ml-auto flex items-center gap-3">
                            <div class="hidden lg:flex flex-col items-end leading-none pr-3 border-r border-ink-200">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-ink-400 mb-1">Call us now</span>
                                <a href="tel:{{ $config['number'] ?? '' }}" class="text-lg font-black text-brand-950 hover:text-accent-900 transition">
                                    {{ $config['number'] ?? '' }}
                                </a>
                            </div>

                            @auth
                                <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                                    <button @click="open = !open" class="inline-flex items-center gap-2 h-11 px-3 sm:px-4 rounded-full bg-brand-950 text-white font-bold text-sm hover:bg-brand-900 transition">
                                        <i class="fa-solid fa-user-circle text-lg"></i>
                                        <span class="hidden sm:inline max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                                        <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open ? 'rotate-180' : ''"></i>
                                    </button>
                                    <div x-show="open" x-cloak x-transition.origin.top.right
                                         class="absolute right-0 mt-2 w-60 bg-white shadow-2xl rounded-2xl border border-ink-100 z-[60] py-2 overflow-hidden">
                                        <div class="px-4 py-2.5 border-b border-ink-100 bg-ink-50">
                                            <p class="text-[10px] font-black text-ink-400 uppercase tracking-wider">Signed in as</p>
                                            <p class="text-sm font-black text-brand-950 truncate">{{ Auth::user()->name }}</p>
                                        </div>
                                        @if(Auth::user()->isAdmin())
                                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-950 transition">
                                                <i class="fa-solid fa-gauge-high w-4 text-ink-400"></i> Admin Dashboard
                                            </a>
                                        @elseif(Auth::user()->isSeller())
                                            <a href="{{ url('/seller/dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-950 transition">
                                                <i class="fa-solid fa-gauge-high w-4 text-ink-400"></i> Seller Dashboard
                                            </a>
                                        @else
                                            <a href="{{ url('/buyer/dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-950 transition">
                                                <i class="fa-solid fa-gauge-high w-4 text-ink-400"></i> My Dashboard
                                            </a>
                                        @endif
                                        <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-brand-950 transition">
                                            <i class="fa-solid fa-user w-4 text-ink-400"></i> My Profile
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-accent-900 hover:bg-red-50 transition text-left">
                                                <i class="fa-solid fa-power-off w-4"></i> Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-2 h-11 px-4 rounded-full border-2 border-ink-200 text-brand-950 font-bold text-sm hover:border-brand-950 transition">
                                    <i class="fa-solid fa-user"></i> Login
                                </a>
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 h-11 px-4 sm:px-5 rounded-full bg-accent-900 hover:bg-accent-800 text-white font-bold text-sm transition">
                                    <i class="fa-solid fa-user-plus"></i> <span class="hidden sm:inline">Register</span>
                                </a>
                            @endauth

                            <button @click="mobileOpen = !mobileOpen" aria-label="Menu"
                                    class="md:hidden w-11 h-11 rounded-full bg-brand-950 text-white flex items-center justify-center">
                                <i class="fa-solid" :class="mobileOpen ? 'fa-xmark' : 'fa-bars'"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Nav strip -->
                <div class="hidden md:block border-t border-ink-100">
                    <div class="site-wrap">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center -ml-4 xl:-ml-5">
                                @foreach($navItems as $item)
                                    @if(!empty($item['children']))
                                        <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                                            <button type="button" class="site-nav-link {{ request()->is($item['match']) ? 'is-active' : '' }}">
                                                {{ $item['label'] }}
                                                <i class="fa-solid fa-chevron-down text-[10px] transition-transform" :class="open ? 'rotate-180' : ''"></i>
                                            </button>
                                            <div x-show="open" x-cloak x-transition.origin.top.left
                                                 class="absolute left-0 top-full min-w-[250px] bg-white rounded-2xl shadow-2xl border border-ink-100 py-2 z-[60]">
                                                @foreach($item['children'] as $child)
                                                    <a href="{{ $child['url'] }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-ink-700 hover:bg-brand-50 hover:text-accent-900 transition">
                                                        <i class="fa-solid {{ $child['icon'] }} w-4 text-ink-400"></i> {{ $child['label'] }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <a href="{{ $item['url'] }}" class="site-nav-link {{ request()->is($item['match']) ? 'is-active' : '' }}">
                                            {{ $item['label'] }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                            <a href="{{ url('/contact') }}" class="inline-flex items-center gap-2 h-12 px-5 mr-2 bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase text-[13px] tracking-wide transition-colors">
                                <i class="fa-solid fa-comments"></i> Get a Quote
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Mobile drawer -->
            <div x-show="mobileOpen" x-cloak class="md:hidden fixed inset-0 z-[70]">
                <div class="absolute inset-0 bg-brand-950/60" @click="mobileOpen = false"></div>
                <div x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                     class="absolute left-0 top-0 bottom-0 w-80 max-w-[85%] bg-white shadow-2xl flex flex-col">
                    <div class="flex items-center justify-between px-4 h-16 border-b border-ink-100">
                        @if(!empty($config['logo']))
                            <img src="{{ asset($config['logo']) }}" alt="Logo" class="h-9 w-auto">
                        @else
                            <span class="text-lg font-black uppercase text-brand-950">{{ $config['site_name'] ?? 'Japan Auto Trading' }}</span>
                        @endif
                        <button @click="mobileOpen = false" class="w-9 h-9 rounded-lg hover:bg-ink-100 text-ink-500"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form action="{{ url('/cars') }}" method="GET" class="p-4 border-b border-ink-100">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-ink-400 text-sm"></i>
                            <input type="text" name="search" placeholder="Search cars…" class="site-search !pl-11">
                        </div>
                    </form>
                    <nav class="overflow-y-auto">
                        @foreach($navItems as $item)
                            @if(!empty($item['children']))
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['url'] }}" class="site-mobile-link {{ request()->is($child['match']) ? 'text-accent-900' : '' }}">
                                        <i class="fa-solid {{ $child['icon'] }}"></i> {{ $child['label'] }}
                                    </a>
                                @endforeach
                            @else
                                <a href="{{ $item['url'] }}" class="site-mobile-link {{ request()->is($item['match']) ? 'text-accent-900' : '' }}">
                                    {{ $item['label'] }}
                                </a>
                            @endif
                        @endforeach
                        <a href="{{ url('/contact') }}" class="site-mobile-link text-accent-900"><i class="fa-solid fa-comments"></i> Get a Quote</a>
                    </nav>
                    <div class="mt-auto p-4 space-y-3 border-t border-ink-100">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-secondary btn-md w-full"><i class="fa-solid fa-user"></i> Login</a>
                            <a href="{{ route('register') }}" class="btn btn-accent btn-md w-full"><i class="fa-solid fa-user-plus"></i> Register</a>
                        @else
                            <p class="text-xs font-bold text-ink-400 uppercase tracking-wider">Signed in as</p>
                            <p class="font-black text-brand-950 truncate">{{ Auth::user()->name }}</p>
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-md w-full"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
                        @endguest
                    </div>
                </div>
            </div>

            <!-- Flash messages -->
            <div class="pointer-events-none">
                <div class="site-wrap !py-0 pt-3 space-y-2 pointer-events-auto">
                    @if(session()->has('success'))
                        <div class="alert alert-success shadow-lg animate-slide-down">
                            <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    @if(session()->has('error'))
                        <div class="alert alert-error shadow-lg animate-slide-down">
                            <i class="fa-solid fa-circle-exclamation text-red-600 mt-0.5"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                    @if(session()->has('info'))
                        <div class="alert alert-info shadow-lg animate-slide-down">
                            <i class="fa-solid fa-circle-info text-brand-600 mt-0.5"></i>
                            <div>{{ session('info') }}</div>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-error shadow-lg animate-slide-down">
                            <i class="fa-solid fa-triangle-exclamation text-red-600 mt-0.5"></i>
                            <div>
                                <p class="mb-1 font-bold">Please fix the following errors:</p>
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

            <main class="flex-1">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-brand-950 text-white mt-20">
                <div class="h-1 bg-gradient-to-r from-accent-900 via-accent-600 to-brand-600"></div>
                <div class="site-wrap pt-14 pb-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
                        <div class="lg:col-span-3">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 mb-5">
                                @if(!empty($config['logo']))
                                    <img src="{{ asset($config['logo']) }}" alt="Logo" class="h-12 brightness-0 invert">
                                @else
                                    <span class="text-2xl font-black uppercase tracking-tighter">{{ $config['site_name'] ?? 'Japan Auto Trading' }}</span>
                                @endif
                            </a>
                            <p class="text-sm text-ink-300 leading-relaxed mb-6 max-w-sm">
                                {{ $config['site_name'] ?? 'Japan Auto Trading' }} is a Japanese used vehicle exporter based in Japan. We sell and ship inspected used cars, trucks, SUVs, vans, buses, and auto parts to buyers worldwide — sourced from Japanese auctions, inspected before listing, and exported with full documentation and shipping support.
                            </p>
                            <div class="flex items-center gap-3">
                                @foreach(['facebook' => 'facebook-f', 'instagram' => 'instagram', 'youtube' => 'youtube', 'x' => 'x-twitter'] as $key => $icon)
                                    @if(!empty($config[$key]))
                                        <a href="{{ $config[$key] }}" target="_blank" rel="noopener" aria-label="{{ $key }}"
                                           class="w-10 h-10 rounded-xl bg-white/5 ring-1 ring-white/10 hover:bg-accent-900 hover:ring-accent-900 flex items-center justify-center transition">
                                            <i class="fa-brands fa-{{ $icon }}"></i>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-2">
                            <h4 class="text-sm font-black uppercase tracking-wider mb-5 text-white">Inventory</h4>
                            <ul class="space-y-3 text-sm text-ink-300">
                                <li><a href="{{ url('/cars') }}" class="hover:text-white transition">All Vehicles</a></li>
                                <li><a href="{{ url('/cars?sort=featured') }}" class="hover:text-white transition">Featured Stock</a></li>
                                <li><a href="{{ url('/cars?makes%5B%5D=Toyota') }}" class="hover:text-white transition">Toyota Cars</a></li>
                                <li><a href="{{ url('/cars?makes%5B%5D=Honda') }}" class="hover:text-white transition">Honda Cars</a></li>
                                <li><a href="{{ url('/cars?makes%5B%5D=Nissan') }}" class="hover:text-white transition">Nissan Cars</a></li>
                            </ul>
                        </div>

                        <div class="lg:col-span-2">
                            <h4 class="text-sm font-black uppercase tracking-wider mb-5 text-white">Buying Guide</h4>
                            <ul class="space-y-3 text-sm text-ink-300">
                                <li><a href="{{ url('/how-to-buy') }}" class="hover:text-white transition">How to Buy</a></li>
                                <li><a href="{{ url('/shipping') }}" class="hover:text-white transition">Shipping &amp; Logistics</a></li>
                                <li><a href="{{ url('/import-guides') }}" class="hover:text-white transition">Import Guides</a></li>
                                <li><a href="{{ url('/faq') }}" class="hover:text-white transition">FAQ</a></li>
                                <li><a href="{{ url('/contact') }}" class="hover:text-white transition">Request a Quote</a></li>
                            </ul>
                        </div>

                        <div class="lg:col-span-2">
                            <h4 class="text-sm font-black uppercase tracking-wider mb-5 text-white">Company</h4>
                            <ul class="space-y-3 text-sm text-ink-300">
                                <li><a href="{{ url('/about') }}" class="hover:text-white transition">About Us</a></li>
                                <li><a href="{{ url('/about') }}" class="hover:text-white transition">Why Choose Us</a></li>
                                <li><a href="{{ url('/contact') }}" class="hover:text-white transition">Contact Us</a></li>
                                <li><a href="{{ url('/cars') }}" class="hover:text-white transition">Browse Inventory</a></li>
                            </ul>
                        </div>

                        <div class="lg:col-span-3">
                            <h4 class="text-sm font-black uppercase tracking-wider mb-5 text-white">Get in Touch</h4>
                            <ul class="space-y-4 text-sm">
                                {{--
                                <li class="flex items-start gap-3">
                                    <span class="icon-tile w-10 h-10 bg-white/5 ring-1 ring-white/10 text-accent-400"><i class="fa-solid fa-location-dot"></i></span>
                                    <span class="text-ink-300 leading-snug">{{ $config['address'] ?? '' }}</span>
                                </li>
                                --}}
                                <li class="flex items-start gap-3">
                                    <span class="icon-tile w-10 h-10 bg-white/5 ring-1 ring-white/10 text-accent-400"><i class="fa-solid fa-phone"></i></span>
                                    <span>
                                        <a href="tel:{{ $config['number'] ?? '' }}" class="text-ink-300 hover:text-white transition block">{{ $config['number'] ?? '' }}</a>
                                        @if(!empty($config['support_number']))
                                            <a href="tel:{{ $config['support_number'] }}" class="text-ink-500 hover:text-white transition block text-xs mt-0.5">{{ $config['support_number'] }} (Support)</a>
                                        @endif
                                    </span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="icon-tile w-10 h-10 bg-white/5 ring-1 ring-white/10 text-accent-400"><i class="fa-solid fa-envelope"></i></span>
                                    <a href="mailto:{{ $config['email'] ?? '' }}" class="text-ink-300 hover:text-white transition">{{ $config['email'] ?? '' }}</a>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="icon-tile w-10 h-10 bg-white/5 ring-1 ring-white/10 text-accent-400"><i class="fa-solid fa-clock"></i></span>
                                    <span class="text-ink-300">
                                        Mon – Sat: {{ $config['mon-sat'] ?? '' }}<br>
                                        <span class="text-ink-500">Sunday: {{ $config['sunday'] ?? '' }}</span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="mt-14 rounded-2xl bg-white/5 ring-1 ring-white/10 p-6 lg:p-8">
                        <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                            <div class="max-w-lg text-center lg:text-left">
                                <h3 class="text-xl font-black uppercase tracking-tight mb-1">Get new arrivals &amp; price drops</h3>
                                <p class="text-ink-400 text-sm">Join thousands of buyers who get first access to freshly listed vehicles, limited-time deals, and market updates from Japan.</p>
                            </div>
                            <form action="{{ route('submit-newsletter') }}" method="POST" class="w-full max-w-md">
                                @csrf
                                <div class="flex gap-2 p-1.5 bg-white rounded-full">
                                    <input type="email" name="email" placeholder="Your email address" required
                                           class="flex-1 min-w-0 border-0 focus:ring-0 text-brand-950 font-medium px-4 text-sm bg-transparent">
                                    <button type="submit" class="shrink-0 bg-accent-900 hover:bg-accent-800 text-white px-6 py-2.5 rounded-full font-extrabold uppercase text-xs tracking-widest transition">
                                        Join
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-ink-400">
                        <p>&copy; {{ date('Y') }} {{ $config['site_name'] ?? 'Japan Auto Trading' }}. All rights reserved.</p>
                        <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2">
                            <a href="#" class="hover:text-white transition">Privacy Policy</a>
                            <a href="#" class="hover:text-white transition">Terms &amp; Conditions</a>
                            <a href="#" class="hover:text-white transition">Cookie Policy</a>
                            <span class="inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                All systems operational
                            </span>
                        </div>
                    </div>
                </div>
            </footer>

            <button x-show="showTop" x-transition x-cloak @click="window.scrollTo({top:0, behavior:'smooth'})"
                    aria-label="Scroll to top"
                    class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full bg-accent-900 hover:bg-accent-800 text-white shadow-2xl shadow-accent-900/40 flex items-center justify-center transition">
                <i class="fa-solid fa-arrow-up"></i>
            </button>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const alerts = document.querySelectorAll('.alert');
                if (alerts.length > 0) {
                    setTimeout(function () {
                        alerts.forEach(function (alert) {
                            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            alert.style.opacity = '0';
                            alert.style.transform = 'translateY(-10px)';
                            setTimeout(function () { alert.remove(); }, 500);
                        });
                    }, 5000);
                }
            });
        </script>
    </body>
</html>
