@extends('layouts.site')

@section('title', 'Country Import Guides')
@section('meta_description', 'Country import guides for buying a used vehicle from Japan — destination ports and transit times, common import restrictions, required documents and how to check your market\'s rules.')

@section('content')
@php
    $companyName = $config['site_name'] ?? 'Japan Auto Trading';
@endphp

<!-- Page heading -->
<section class="relative overflow-hidden bg-brand-950 text-white">
    <div class="hero-overlay"></div>
    <div class="relative site-wrap py-14 lg:py-20">
        <nav class="flex items-center gap-2 text-xs font-semibold text-ink-400 mb-5">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-white">Country Import Guides</span>
        </nav>
        <span class="section-kicker !text-accent-400">Import Guides</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            Country import <span class="text-accent-400">guides</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Importing a used vehicle from Japan is straightforward in most markets, but the rules vary by country. Use these region guides to see where we ship, how long transit takes, and what to check before you buy. Contact us with your country and we will confirm the current requirements.
        </p>
        <div class="mt-7 flex flex-col sm:flex-row gap-3">
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-globe"></i> Ask About Your Country
            </a>
            <a href="{{ url('/shipping') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-ship"></i> Shipping &amp; Logistics
            </a>
        </div>
    </div>
</section>

<!-- What affects import eligibility -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Before You Import</span>
            <h2 class="section-head">What affects whether a vehicle can be imported</h2>
            <p class="text-ink-500 mt-3">Most countries allow the import of used vehicles from Japan, but the rules vary. These are the common restrictions to check.</p>
        </div>

        @php
            $factors = [
                ['icon' => 'fa-calendar-days', 'title' => 'Vehicle Age Limits', 'desc' => 'Many countries only allow vehicles under a certain age — commonly 5, 8, or 15 years old from the year of manufacture. Age is one of the first things customs checks.'],
                ['icon' => 'fa-leaf', 'title' => 'Emissions Standards', 'desc' => 'Some markets require the vehicle to meet a minimum emissions standard (for example Euro or local equivalents). Newer Japanese vehicles generally comply more easily.'],
                ['icon' => 'fa-steering-wheel', 'title' => 'Left vs Right Hand Drive', 'desc' => 'Japan is a right-hand drive market. Some countries restrict or ban right-hand drive imports, while others have no restriction. Check your local rules before choosing a vehicle.'],
                ['icon' => 'fa-shield-halved', 'title' => 'Safety Requirements', 'desc' => 'Certain destinations require compliance with local safety or roadworthiness standards. We supply the inspection and export documents that help your clearing agent process the import.'],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
            @foreach($factors as $f)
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

<!-- Region guides -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Region Guides</span>
            <h2 class="section-head">Where we ship and how long it takes</h2>
            <p class="text-ink-500 mt-3">{{ $companyName }} ships to ports in over 50 countries. Use these guides to find your region, sample destination ports, and typical transit times.</p>
        </div>

        @php
            $regions = [
                ['region' => 'Southeast Asia', 'icon' => 'fa-earth-asia', 'ports' => ['Manila', 'Bangkok', 'Jakarta', 'Surabaya'], 'time' => '7 to 14 days'],
                ['region' => 'South Asia', 'icon' => 'fa-earth-asia', 'ports' => ['Colombo', 'Karachi', 'Chittagong'], 'time' => '14 to 21 days'],
                ['region' => 'East Africa', 'icon' => 'fa-earth-africa', 'ports' => ['Mombasa', 'Dar es Salaam', 'Maputo'], 'time' => '25 to 35 days'],
                ['region' => 'Southern Africa', 'icon' => 'fa-earth-africa', 'ports' => ['Durban', 'Beira'], 'time' => '30 to 40 days'],
                ['region' => 'West Africa', 'icon' => 'fa-earth-africa', 'ports' => ['Lagos', 'Tema', 'Cotonou', 'Douala'], 'time' => '40 to 50 days'],
                ['region' => 'Oceania', 'icon' => 'fa-earth-oceania', 'ports' => ['Sydney', 'Melbourne', 'Auckland', 'Lautoka'], 'time' => '10 to 20 days'],
                ['region' => 'Caribbean', 'icon' => 'fa-earth-americas', 'ports' => ['Kingston', 'Georgetown', 'Port of Spain'], 'time' => '30 to 45 days'],
                ['region' => 'Central America', 'icon' => 'fa-earth-americas', 'ports' => ['Manzanillo', 'Puerto Cortes'], 'time' => '30 to 40 days'],
                ['region' => 'South America', 'icon' => 'fa-earth-americas', 'ports' => ['Callao', 'Buenaventura', 'Montevideo'], 'time' => '35 to 50 days'],
                ['region' => 'Europe', 'icon' => 'fa-earth-europe', 'ports' => ['Tilbury', 'Dublin', 'Antwerp'], 'time' => '35 to 45 days'],
                ['region' => 'Russia / CIS', 'icon' => 'fa-earth-europe', 'ports' => ['Vladivostok', 'Novorossiysk'], 'time' => '7 to 30 days'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
            @foreach($regions as $r)
                <div class="sbt-card p-6 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 shrink-0">
                            <i class="fa-solid {{ $r['icon'] }} text-lg"></i>
                        </span>
                        <h3 class="text-lg font-black text-ink-900">{{ $r['region'] }}</h3>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($r['ports'] as $port)
                            <span class="badge badge-ink">{{ $port }}</span>
                        @endforeach
                    </div>

                    <div class="mt-auto flex items-center justify-between gap-3 pt-4 border-t border-ink-100">
                        <span class="text-xs font-bold uppercase tracking-wide text-ink-400">Transit time</span>
                        <span class="inline-flex items-center gap-2 text-sm font-black text-accent-900">
                            <i class="fa-solid fa-clock"></i> {{ $r['time'] }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="text-center text-sm text-ink-400 mt-6 max-w-2xl mx-auto">Transit times are estimates from the date the vessel departs Japan and vary with shipping line schedules, routes, and port conditions. Contact us for exact dates and country-specific import notes.</p>
    </div>
</section>

<!-- Documents + how it works -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
        <div>
            <span class="section-kicker">Documents You Need</span>
            <h2 class="section-head">The paperwork for your import</h2>
            <p class="text-ink-500 mt-3 mb-6">We prepare and send the standard documents your customs broker or clearing agent needs to process your import. We send originals by international courier so they arrive before or shortly after the vessel.</p>

            @php
                $documents = [
                    ['title' => 'Bill of Lading (B/L)', 'desc' => 'Proof of ownership issued by the carrier, required to claim your vehicle at the destination port.'],
                    ['title' => 'Commercial Invoice', 'desc' => 'Shows vehicle details, FOB price, and transaction terms. Used by customs to calculate import duty.'],
                    ['title' => 'Export Certificate', 'desc' => 'Confirms the vehicle has been legally exported from Japan.'],
                    ['title' => 'Inspection Certificate', 'desc' => 'Confirms the vehicle\'s condition, mileage, and specs at the time of export.'],
                    ['title' => 'Packing List', 'desc' => 'Included for container shipments, listing everything inside the container.'],
                ];
            @endphp
            <ul class="space-y-4">
                @foreach($documents as $d)
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-file-lines text-accent-900 shrink-0 mt-1"></i>
                        <p class="text-ink-600 text-sm leading-relaxed"><span class="font-extrabold text-ink-900">{{ $d['title'] }}</span> — {{ $d['desc'] }}</p>
                    </li>
                @endforeach
            </ul>
            <p class="text-sm text-ink-400 mt-5">If your country requires additional documentation, let us know and we will prepare it.</p>
        </div>

        <div class="sbt-card p-6 lg:p-8">
            <span class="section-kicker">How to Check Your Rules</span>
            <h2 class="text-2xl lg:text-3xl font-black text-ink-900 mb-6">Importing to your country, step by step</h2>

            @php
                $steps = [
                    ['title' => 'Tell us your country and port', 'desc' => 'Send us your destination country and nearest port so we can confirm the current import regulations for your market.'],
                    ['title' => 'Check eligibility', 'desc' => 'We confirm the age limits, emissions rules, and drive-side restrictions that apply to your destination.'],
                    ['title' => 'Choose your vehicle', 'desc' => 'We match you with vehicles from our inventory (or source to order) that qualify for import into your country.'],
                    ['title' => 'We handle the Japan side', 'desc' => 'Once you order, we handle deregistration, export paperwork, shipping, and prepare all the documents you need for clearance.'],
                    ['title' => 'Clear customs at your port', 'desc' => 'You or your clearing agent use our documents to clear customs. We can recommend trusted brokers in many markets.'],
                ];
            @endphp
            <div class="space-y-5">
                @foreach($steps as $i => $s)
                    <div class="flex items-start gap-4">
                        <span class="icon-tile w-9 h-9 bg-accent-900 text-white shrink-0 text-sm font-black">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-extrabold text-ink-900">{{ $s['title'] }}</h3>
                            <p class="text-ink-500 text-sm leading-relaxed mt-1">{{ $s['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-7 bg-ink-50 rounded-2xl p-5 border border-ink-100 flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-accent-900 mt-0.5"></i>
                <p class="text-sm text-ink-600">Customs clearance at your destination port is your responsibility (or your clearing agent's). We handle everything on the Japan export side and provide all documents needed for clearance.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="pb-16 lg:pb-24 bg-white">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Not sure if you can import to your country?</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Send us your destination country and port, and the type of vehicle you are looking at. Our team will confirm the current import regulations and whether the vehicle qualifies — usually within hours.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-globe"></i> Ask About My Country
                    </a>
                    <a href="{{ url('/faq') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-circle-question"></i> Read the FAQ
                    </a>
                    <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-car"></i> Browse Inventory
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
