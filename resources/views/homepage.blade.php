@extends('layouts.site')

@section('title', 'Buy Quality Used Cars')
@section('meta_description', 'Browse inspected quality used cars from trusted sellers. Transparent pricing, worldwide export and a seamless buying experience.')

@section('content')
@php
    $heroImage = asset('images/default.jpeg');
    $makeList = $makes;
    $totalCars = $stats['totalCars'] ?? 0;
    $totalSellers = $stats['totalSellers'] ?? 0;
@endphp

<!-- HERO -->
<section class="relative overflow-hidden bg-brand-950">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $heroImage }}');"></div>
    <div class="hero-overlay"></div>

    <div class="relative site-wrap py-14 lg:py-20">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 ring-1 ring-white/20 backdrop-blur text-xs font-bold uppercase tracking-widest text-white mb-5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Trusted by 10,000+ customers worldwide
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.05] tracking-tight">
                Find your ideal car.<br>
                <span class="text-accent-400">Quality you can trust.</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-ink-200 max-w-2xl leading-relaxed">
                Thousands of inspected quality used cars from verified sellers — with transparent pricing, secure payments and full export support.
            </p>
        </div>

        <!-- Search panel -->
        <div class="mt-9 bg-white rounded-2xl shadow-2xl shadow-brand-950/40 p-2 max-w-4xl">
            <form action="{{ url('/cars') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-2">
                <div class="md:col-span-4 relative">
                    <i class="fa-solid fa-car-side absolute left-4 top-1/2 -translate-y-1/2 text-ink-400 text-sm"></i>
                    <select name="make" class="w-full h-14 pl-11 pr-8 rounded-xl border-0 bg-ink-50 text-sm font-semibold text-ink-800 focus:ring-2 focus:ring-accent-500 appearance-none">
                        <option value="">All Makes</option>
                        @foreach($makes as $mk)
                            <option value="{{ $mk }}" {{ request('make') == $mk ? 'selected' : '' }}>{{ $mk }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-ink-400 text-xs pointer-events-none"></i>
                </div>
                <div class="md:col-span-3 relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-ink-400 text-sm"></i>
                    <input type="text" name="model" value="{{ request('model') }}" placeholder="Model / keyword"
                           class="w-full h-14 pl-11 pr-4 rounded-xl border-0 bg-ink-50 text-sm font-semibold text-ink-800 placeholder:text-ink-400 focus:ring-2 focus:ring-accent-500">
                </div>
                <div class="md:col-span-3 relative">
                    <i class="fa-solid fa-tag absolute left-4 top-1/2 -translate-y-1/2 text-ink-400 text-sm"></i>
                    <select name="price_range" class="w-full h-14 pl-11 pr-8 rounded-xl border-0 bg-ink-50 text-sm font-semibold text-ink-800 focus:ring-2 focus:ring-accent-500 appearance-none">
                        <option value="">Any Price</option>
                        <option value="0-10000" {{ request('price_range') == '0-10000' ? 'selected' : '' }}>Under $10,000</option>
                        <option value="10000-25000" {{ request('price_range') == '10000-25000' ? 'selected' : '' }}>$10,000 – $25,000</option>
                        <option value="25000-50000" {{ request('price_range') == '25000-50000' ? 'selected' : '' }}>$25,000 – $50,000</option>
                        <option value="50000-100000" {{ request('price_range') == '50000-100000' ? 'selected' : '' }}>$50,000 – $100,000</option>
                        <option value="100000+" {{ request('price_range') == '100000+' ? 'selected' : '' }}>$100,000+</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-ink-400 text-xs pointer-events-none"></i>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full h-14 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i> Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick links -->
        <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-ink-200">
            <span class="font-bold text-white">Popular:</span>
            @foreach($makes as $mk)
                <a href="{{ url('/cars?make=' . urlencode($mk)) }}" class="hover:text-accent-400 transition">{{ $mk }}</a>
            @endforeach
            <a href="{{ url('/cars') }}" class="text-accent-400 font-bold hover:text-white transition">View all →</a>
        </div>
    </div>

    <!-- Stats bar -->
    <div class="relative border-t border-white/10 bg-brand-950/70 backdrop-blur">
        <div class="site-wrap grid grid-cols-2 md:grid-cols-4 divide-x divide-white/10">
            @php
                $statItems = [
                    ['value' => $totalCars > 0 ? number_format($totalCars) . '+' : '10K+', 'label' => 'Cars in Stock', 'icon' => 'fa-car'],
                    ['value' => $totalSellers > 0 ? number_format($totalSellers) . '+' : '500+', 'label' => 'Verified Sellers', 'icon' => 'fa-user-check'],
                    ['value' => '98%', 'label' => 'Satisfaction Rate', 'icon' => 'fa-thumbs-up'],
                    ['value' => '24/7', 'label' => 'Customer Support', 'icon' => 'fa-headset'],
                ];
            @endphp
            @foreach($statItems as $st)
                <div class="flex items-center gap-3 py-5 px-4 sm:px-6">
                    <span class="icon-tile w-11 h-11 bg-white/10 text-accent-400"><i class="fa-solid {{ $st['icon'] }}"></i></span>
                    <div>
                        <div class="text-xl sm:text-2xl font-black text-white leading-none">{{ $st['value'] }}</div>
                        <div class="text-[11px] font-semibold uppercase tracking-wide text-ink-400 mt-1">{{ $st['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- BROWSE BY TYPE -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <span class="section-kicker">Browse Inventory</span>
                <h2 class="section-head">Shop by body type</h2>
                <p class="text-ink-500 mt-2 max-w-xl">Find the perfect vehicle for your needs — from city cars to family SUVs and commercial trucks.</p>
            </div>
            <a href="{{ url('/cars') }}" class="inline-flex items-center gap-2 font-bold text-accent-900 hover:gap-3 transition-all">
                View all inventory <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        @php
            $types = [
                ['label' => 'Sedan', 'icon' => 'fa-car-side'],
                ['label' => 'SUV', 'icon' => 'fa-truck-monster'],
                ['label' => 'Hatchback', 'icon' => 'fa-car'],
                ['label' => 'Pickup', 'icon' => 'fa-truck-pickup'],
                ['label' => 'Van', 'icon' => 'fa-van-shuttle'],
                ['label' => 'Truck', 'icon' => 'fa-truck'],
                ['label' => 'Bus', 'icon' => 'fa-bus'],
                ['label' => 'Hybrid', 'icon' => 'fa-leaf'],
            ];
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 sm:gap-4">
            @foreach($types as $type)
                <a href="{{ url('/cars') }}" class="group bg-white rounded-2xl border border-ink-200/70 p-4 sm:p-5 flex flex-col items-center gap-3 text-center hover:border-accent-300 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-12 h-12 bg-brand-50 text-brand-950 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $type['icon'] }} text-lg"></i>
                    </span>
                    <span class="text-xs font-bold text-ink-700 group-hover:text-accent-900 transition">{{ $type['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED CARS -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <div>
                <span class="section-kicker">Handpicked Selection</span>
                <h2 class="section-head">Featured vehicles</h2>
                <p class="text-ink-500 mt-2 max-w-xl">Our best value listings, inspected and ready for export.</p>
            </div>
            <a href="{{ url('/cars') }}" class="inline-flex items-center gap-2 font-bold text-accent-900 hover:gap-3 transition-all">
                View all cars <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        @php $featuredCars = $featuredCars ?? collect(); @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
            @if($featuredCars && count($featuredCars) > 0)
                @foreach($featuredCars->take(6) as $car)
                    <x-site-car-card :car="$car" />
                @endforeach
            @else
                @for($i = 1; $i <= 6; $i++)
                    <div class="sbt-card overflow-hidden">
                        <div class="aspect-[16/11] bg-gradient-to-br from-ink-100 to-ink-200 flex items-center justify-center">
                            <i class="fa-solid fa-car-side text-5xl text-ink-300"></i>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-extrabold text-lg text-ink-900">Sample Car {{ $i }}</h3>
                                    <p class="text-xs font-semibold text-ink-500 mt-0.5">{{ 2018 + $i }}</p>
                                </div>
                                <p class="price-tag text-2xl">${{ number_format(15000 + ($i * 7500), 0) }}</p>
                            </div>
                            <ul class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-ink-100 text-xs text-ink-600">
                                <li>{{ number_format(20000 + ($i * 10000)) }} km</li>
                                <li>Petrol</li>
                                <li>Automatic</li>
                                <li>White</li>
                            </ul>
                        </div>
                    </div>
                @endfor
            @endif
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Why Choose Us</span>
            <h2 class="section-head">The smarter way to buy &amp; sell cars</h2>
            <p class="text-ink-500 mt-3">We make car trading simple, secure and transparent — so you can buy with confidence.</p>
        </div>

        @php
            $features = [
                ['icon' => 'fa-shield-halved', 'title' => 'Verified Quality', 'desc' => 'Every vehicle passes a rigorous multi-point inspection by certified mechanics before listing.'],
                ['icon' => 'fa-hand-holding-dollar', 'title' => 'Transparent Pricing', 'desc' => 'No hidden fees and no surprises. See exactly what you pay — honest FOB pricing guaranteed.'],
                ['icon' => 'fa-bolt', 'title' => 'Fast & Easy', 'desc' => 'From browsing to purchase in minutes with a streamlined, paperwork-free buying process.'],
                ['icon' => 'fa-headset', 'title' => '24/7 Support', 'desc' => 'Our dedicated export team is always available to answer your questions in your language.'],
            ];
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
            @foreach($features as $f)
                <div class="group bg-white rounded-2xl border border-ink-200/70 p-6 lg:p-7 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-5 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $f['icon'] }} text-xl"></i>
                    </span>
                    <h3 class="text-lg font-extrabold text-ink-900 mb-2">{{ $f['title'] }}</h3>
                    <p class="text-sm text-ink-500 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Simple Process</span>
            <h2 class="section-head">How it works</h2>
            <p class="text-ink-500 mt-3">Buying your next vehicle takes just four easy steps.</p>
        </div>

        @php
            $steps = [
                ['title' => 'Browse & Select', 'desc' => 'Explore our inventory and use powerful filters to find the car that fits your needs and budget.', 'icon' => 'fa-magnifying-glass'],
                ['title' => 'Send an Inquiry', 'desc' => 'Contact the seller directly through our secure system. Ask questions or request more photos.', 'icon' => 'fa-comments'],
                ['title' => 'Confirm & Inspect', 'desc' => 'Review the inspection report, confirm the details and finalise your offer with confidence.', 'icon' => 'fa-clipboard-check'],
                ['title' => 'Ship & Receive', 'desc' => 'Complete payment securely and we handle the paperwork, logistics and delivery to your port.', 'icon' => 'fa-ship'],
            ];
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @foreach($steps as $i => $step)
                <div class="relative">
                    <div class="relative bg-ink-50 border border-ink-200/70 rounded-2xl p-6 h-full">
                        <span class="step-badge">{{ $i + 1 }}</span>
                        <span class="icon-tile w-12 h-12 bg-white text-accent-900 ring-1 ring-ink-200 mb-4">
                            <i class="fa-solid {{ $step['icon'] }} text-lg"></i>
                        </span>
                        <h3 class="text-base font-extrabold text-ink-900 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-sm text-ink-500 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                    @if($i < 3)
                        <i class="hidden lg:block fa-solid fa-arrow-right absolute top-1/2 -right-5 text-ink-300"></i>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- BRANDS -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="section-kicker justify-center">Trusted Brands</span>
            <h2 class="section-head">Popular car brands</h2>
            <p class="text-ink-500 mt-3">We stock vehicles from the most reputable manufacturers worldwide.</p>
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">
            @foreach($makeList as $mk)
                <a href="{{ url('/cars?make=' . urlencode($mk)) }}"
                   class="group bg-white border border-ink-200/70 rounded-2xl p-5 flex flex-col items-center justify-center gap-3 hover:border-accent-300 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-12 h-12 rounded-full bg-brand-950 text-white font-black text-lg group-hover:bg-accent-900 transition-colors">
                        {{ strtoupper(substr($mk, 0, 1)) }}
                    </span>
                    <span class="text-xs font-bold text-ink-700 group-hover:text-accent-900 transition text-center truncate w-full">{{ $mk }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="pb-16 lg:pb-20 bg-ink-50">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Ready to find your next car?</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Explore thousands of quality vehicles now, or talk to our export specialists for a personalised recommendation.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-car"></i> Browse Cars
                    </a>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-comments"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
