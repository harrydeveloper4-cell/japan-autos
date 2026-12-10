<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $config['site_name'] }} - Admin Dashboard</title>

        <link rel="icon" href="{{ asset($config['logo']) }}" type="image/png">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts & Tailwind CSS (Vite) -->
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
        <style>
            .dataTables_length select {
                background-position: right !important;
                width: 50px !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-800">
        <div class="min-h-screen flex">
            
            <!-- Sidebar (Black Theme) -->
            <aside class="w-64 bg-black text-slate-200 flex flex-col hidden md:flex border-r border-zinc-800">
                <!-- Logo Area -->
                <div class="h-16 flex items-center px-6 bg-black border-b border-zinc-800">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                        <img src="{{ asset($config['logo']) }}" alt="Japan Auto Trading Logo" class="h-8 w-auto">
                    </a>
                </div>

                <!-- Navigation Links with Active State Differentiation -->
                <nav class="flex-1 px-4 py-6 space-y-1.5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.users*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Users Management
                    </a>
                    <a href="{{ route('admin.cars.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.cars*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Cars Management
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.orders*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Orders Management
                    </a>
                    
                    <a href="{{ route('admin.makes.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.makes*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Makers Management
                    </a>
                    <a href="{{ route('admin.newsletters') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.newsletters*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Newsletter
                    </a>
                    <!-- <a href="{{ route('admin.brands.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.brands*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Brand Management
                    </a> -->
                    <!-- <a href="{{ route('admin.testimonials.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.testimonials*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Testimonial Management
                    </a>
                    <a href="{{ route('admin.expertTeams.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.expertTeams*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Expert Team Management
                    </a>
                    <a href="{{ route('admin.buyingProcesses.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.buyingProcesses*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Buying Process Management
                    </a> -->
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.inquiries*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Inquiries
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.settings*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Site Setting
                    </a>
                </nav>

                <!-- Sidebar Footer / Logout -->
                <div class="p-4 border-t border-zinc-800 bg-black">
                    <a href="{{ route('profile.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('profile.index*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2 text-sm font-medium text-red-400 hover:bg-zinc-900 rounded-lg transition">
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Top Navbar (Black Theme) -->
                <header class="h-16 bg-black border-b border-zinc-800 flex items-center justify-between px-6 shadow-sm text-white">
                    <div class="font-semibold text-slate-200">
                        Welcome back, {{ auth()->user()->name ?? 'Admin' }}
                    </div>

                    <!-- User Dropdown (Alpine.js) -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = ! open" class="flex items-center space-x-2 text-sm font-medium text-slate-200 hover:text-white focus:outline-none bg-zinc-900 hover:bg-zinc-800 px-3.5 py-2 rounded-lg border border-zinc-800 transition">
                            <span>{{ ucfirst(auth()->user()->role ?? 'admin') }}</span>
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu Options -->
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-zinc-900 rounded-lg shadow-xl py-1 border border-zinc-800 z-50" style="display: none;">
                            <div class="px-4 py-2 text-xs text-slate-400 border-b border-zinc-800">
                                Logged in as <span class="font-bold text-slate-200">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
                            </div>
                            <span class="block px-4 py-2 text-sm text-slate-200 font-medium bg-zinc-900/50">
                                {{ auth()->user()->name ?? 'Admin User' }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-zinc-800 transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <!-- Page Body Content -->
                <main class="flex-1 p-6 lg:p-8 bg-slate-100">
                    @yield('content')
                </main>
            </div>

        </div>
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

        <!-- jQuery (Pehle load honi chahiye) -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        
        <!-- DataTables JS (jQuery ke baad load honi chahiye) -->
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        @stack('scripts')
    </body>
</html>