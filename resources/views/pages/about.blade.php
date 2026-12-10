@extends('layouts.site')

@section('title', 'Our Company')
@section('meta_description', 'Japan Auto Trading is a Japan-based used vehicle exporter serving buyers across Africa, Asia, the Caribbean, Europe, Oceania and the Americas with inspected vehicles and full export support.')

@section('content')
@php
    $companyName = $config['site_name'] ?? 'Japan Auto Trading';
@endphp

<!-- Page heading -->
<section class="relative overflow-hidden bg-brand-950 text-white">
    <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=wide%20aerial%20view%20of%20rows%20of%20used%20cars%20parked%20at%20a%20port%20export%20terminal%2C%20professional%20photography%2C%20dusk%20lighting&image_size=landscape_16_9');"></div>
    <div class="hero-overlay"></div>
    <div class="relative site-wrap py-14 lg:py-20">
        <nav class="flex items-center gap-2 text-xs font-semibold text-ink-400 mb-5">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-white">Our Company</span>
        </nav>
        <span class="section-kicker !text-accent-400">About {{ $companyName }}</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            {{ $companyName }}: Your direct connection to <span class="text-accent-400">Japanese vehicles</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            We are a Japan-based used vehicle exporter serving buyers in countries across Africa, Asia, the Caribbean, Europe, Oceania, and the Americas. Since our founding, we have helped individual buyers, fleet operators, and auto dealers source quality vehicles directly from Japan at fair prices with full export support.
        </p>
    </div>
</section>

<!-- Story -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <div>
            <span class="section-kicker">Our Story</span>
            <h2 class="section-head">How {{ $companyName }} started</h2>
            <div class="mt-6 space-y-5 text-ink-600 leading-relaxed text-lg">
                <p>
                    {{ $companyName }} was built on a straightforward idea: make it easier for people outside Japan to buy the vehicles that Japanese owners take such good care of.
                </p>
                <p>
                    Japan has one of the most demanding vehicle inspection systems in the world. Every registered car must pass the "shaken" roadworthiness test every two years. That means vehicles in Japan are maintained to a higher standard than most markets require. When owners in Japan trade up, their previous cars still have years of reliable driving left. That is where we come in.
                </p>
                <p>
                    We source vehicles from trusted Japanese auto auctions and licensed dealers across Japan. Our team inspects every vehicle before it is listed on our site. We photograph it, record its specs and condition, and assign it a transparent FOB price. When a buyer places an order, we handle the complete export chain: deregistration, customs paperwork, shipping, and document delivery.
                </p>
                <p>
                    What started as a small operation has grown into a full service export company with a growing inventory of cars, trucks, SUVs, vans, buses, and commercial vehicles. Our customers come back because the process is clear, the prices are honest, and the vehicles arrive as described.
                </p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 lg:gap-6">
            @php
                $storyStats = [
                    ['value' => '10+', 'label' => 'Years in the Export Business', 'icon' => 'fa-award'],
                    ['value' => '25K+', 'label' => 'Vehicles Exported', 'icon' => 'fa-ship', 'offset' => true],
                    ['value' => '50+', 'label' => 'Countries Served', 'icon' => 'fa-earth-americas'],
                    ['value' => '98%', 'label' => 'Customer Satisfaction', 'icon' => 'fa-thumbs-up', 'offset' => true],
                ];
            @endphp
            @foreach($storyStats as $st)
                <div class="sbt-card p-6 lg:p-8 {{ !empty($st['offset']) ? 'mt-8' : '' }}">
                    <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 mb-5">
                        <i class="fa-solid {{ $st['icon'] }} text-lg"></i>
                    </span>
                    <div class="text-4xl lg:text-5xl font-black text-ink-900 leading-none">{{ $st['value'] }}</div>
                    <p class="text-sm font-semibold text-ink-500 mt-3">{{ $st['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- What sets us apart -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">What Sets Us Apart</span>
            <h2 class="section-head">Why buyers choose {{ $companyName }}</h2>
            <p class="text-ink-500 mt-3">Direct auction sourcing, honest pricing and complete export handling from Japan.</p>
        </div>

        @php
            $apart = [
                ['icon' => 'fa-gavel', 'title' => 'Vehicles Sourced Directly From Japanese Auctions', 'desc' => 'We buy from the same auctions that Japanese domestic dealers use. These auctions grade every vehicle on condition, mileage accuracy, accident history, and overall quality. We only list vehicles that pass our buying criteria, so you are shopping from pre-screened stock.'],
                ['icon' => 'fa-hand-holding-dollar', 'title' => 'Transparent, All-Inclusive FOB Pricing', 'desc' => 'Our listed price is the FOB price at the Japanese port. It includes the vehicle cost, auction fees, inland transport within Japan, and all export preparation. There is nothing hidden. When you request a quote, we add your shipping cost so you see the full landed estimate before you decide.'],
                ['icon' => 'fa-ship', 'title' => 'Full Export Handling', 'desc' => 'You do not need a local agent in Japan. We manage every step of the export: vehicle deregistration, export customs clearance, booking the vessel, and preparing every document you need for customs at your end.'],
                ['icon' => 'fa-users', 'title' => 'Experienced Team, Real Communication', 'desc' => 'Our staff includes vehicle inspectors, export specialists, logistics coordinators, and multilingual sales representatives. When you send an inquiry, a real person responds. We work across time zones and understand the import regulations for dozens of destination countries.'],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
            @foreach($apart as $a)
                <div class="group bg-white rounded-2xl border border-ink-200/70 p-6 lg:p-8 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-5 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $a['icon'] }} text-xl"></i>
                    </span>
                    <h3 class="text-xl font-extrabold text-ink-900 mb-3">{{ $a['title'] }}</h3>
                    <p class="text-ink-500 leading-relaxed">{{ $a['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Our Values</span>
            <h2 class="section-head">What drives our business</h2>
            <p class="text-ink-500 mt-3">The principles behind every vehicle we ship.</p>
        </div>

        @php
            $values = [
                ['icon' => 'fa-magnifying-glass-chart', 'title' => 'Accuracy Over Promises', 'desc' => 'We list what is true about every vehicle. The photos are real. The mileage is verified. The condition notes are written by our inspectors, not copied from auction sheets. If a vehicle has a scratch, a dent, or a mechanical note, it is in the listing.'],
                ['icon' => 'fa-bolt', 'title' => 'Speed Without Shortcuts', 'desc' => 'Most vehicles ship within 2 to 3 weeks of payment confirmation. We work to move fast, but we do not skip steps. Fast export does not mean rushed export.'],
                ['icon' => 'fa-handshake-angle', 'title' => 'Support That Lasts Beyond the Sale', 'desc' => 'Our relationship with buyers does not end when the vessel leaves Japan. We stay available through the shipping period, help with document questions when the vehicle reaches your port, and can connect you with clearing agents in your country if you need one.'],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($values as $v)
                <div class="group bg-white rounded-2xl border border-ink-200/70 p-8 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-6 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $v['icon'] }} text-xl"></i>
                    </span>
                    <h3 class="text-xl font-extrabold text-ink-900 mb-3">{{ $v['title'] }}</h3>
                    <p class="text-ink-500 leading-relaxed">{{ $v['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="pb-16 lg:pb-20 bg-white">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Ready to find your next vehicle?</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Browse our latest inventory, request a quote, or reach out to our team. Whether you are buying one car for personal use or stocking a dealership, {{ $companyName }} handles the Japan side so you can focus on the drive.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-car"></i> Browse Inventory
                    </a>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-comments"></i> Get a Free Quote
                    </a>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-headset"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
