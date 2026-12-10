@extends('layouts.site')

@section('title', 'Shipping & Logistics')
@section('meta_description', 'How Japan Auto Trading ships vehicles from Japan to your port — RoRo and container options, transit times, shipping documents, marine insurance and Japanese export ports.')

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
            <span class="text-white">Shipping &amp; Logistics</span>
        </nav>
        <span class="section-kicker !text-accent-400">Shipping &amp; Logistics</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            Vehicle shipping from Japan <span class="text-accent-400">to your port</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            {{ $companyName }} handles the complete shipping process for every vehicle we export. From the moment your payment is confirmed to the day your car arrives at your destination port, our logistics team manages the booking, documentation, and tracking. Here is everything you need to know about how we ship.
        </p>
        <div class="mt-7 flex flex-col sm:flex-row gap-3">
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-file-invoice-dollar"></i> Request a Shipping Quote
            </a>
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-car"></i> Browse Inventory
            </a>
        </div>
    </div>
</section>

<!-- Shipping methods -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Shipping Methods</span>
            <h2 class="section-head">Two ways to ship your vehicle from Japan</h2>
            <p class="text-ink-500 mt-3">Choose the method that fits your vehicle, budget, and destination.</p>
        </div>

        @php
            $methods = [
                [
                    'icon' => 'fa-ship',
                    'title' => 'RoRo Shipping',
                    'subtitle' => 'Roll on, Roll off',
                    'desc' => 'RoRo is the most common and cost effective way to ship a vehicle from Japan. Your car is driven onto the vessel at the Japanese port and secured on the vehicle deck for the voyage. At the destination port, it is driven off and made available for customs clearance.',
                    'bestTitle' => 'Best for',
                    'best' => ['Single vehicles (cars, SUVs, pickups, vans)', 'Buyers looking for the lowest shipping cost', 'Standard vehicles with no additional cargo to include'],
                    'knowTitle' => 'What to know',
                    'know' => ['The vehicle ships on an open deck, exposed to sea air but sheltered from direct weather', 'Nothing can be left inside the vehicle (personal items, spare parts, tools)', 'RoRo schedules depend on the shipping line and may be less frequent to some ports', 'Typical cost range: $800 to $2,500 depending on vehicle size and destination'],
                ],
                [
                    'icon' => 'fa-box',
                    'title' => 'Container Shipping',
                    'subtitle' => '20ft / 40ft sealed container',
                    'desc' => 'Container shipping places your vehicle inside a sealed steel container (20ft or 40ft) for the entire voyage. The vehicle is loaded, secured with straps and wheel chocks, and the container is sealed until it reaches your port.',
                    'bestTitle' => 'Best for',
                    'best' => ['Higher value vehicles that need full enclosure and protection', 'Buyers shipping spare parts, tires, or accessories alongside the vehicle', 'Multiple vehicles in a single shipment (up to 3 to 4 cars per 40ft container depending on size)', 'Destinations where RoRo service is limited or unavailable'],
                    'knowTitle' => 'What to know',
                    'know' => ['Full protection from weather, salt spray, and handling during transit', 'You can load additional cargo inside the container alongside the vehicle (within weight limits)', 'Container shipping costs more than RoRo, but the per vehicle cost drops when shipping multiple vehicles together', 'We handle container loading, lashing, and sealing at the Japanese port'],
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
            @foreach($methods as $m)
                <div class="sbt-card p-6 lg:p-8 h-full">
                    <div class="flex items-center gap-4 mb-5">
                        <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 shrink-0">
                            <i class="fa-solid {{ $m['icon'] }} text-xl"></i>
                        </span>
                        <div>
                            <h3 class="text-xl lg:text-2xl font-black text-ink-900">{{ $m['title'] }}</h3>
                            <p class="text-sm font-semibold text-accent-900 uppercase tracking-wide">{{ $m['subtitle'] }}</p>
                        </div>
                    </div>
                    <p class="text-ink-600 leading-relaxed mb-6">{{ $m['desc'] }}</p>

                    <div class="grid grid-cols-1 gap-5">
                        <div class="bg-ink-50 rounded-2xl p-5 border border-ink-100">
                            <h4 class="font-extrabold text-ink-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wide">
                                <i class="fa-solid fa-thumbs-up text-accent-900"></i> {{ $m['bestTitle'] }}
                            </h4>
                            <ul class="space-y-2.5">
                                @foreach($m['best'] as $b)
                                    <li class="flex items-start gap-3 text-ink-600 text-sm">
                                        <i class="fa-solid fa-circle-check text-accent-900 shrink-0 mt-1"></i>
                                        <span>{{ $b }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="bg-ink-50 rounded-2xl p-5 border border-ink-100">
                            <h4 class="font-extrabold text-ink-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wide">
                                <i class="fa-solid fa-circle-info text-accent-900"></i> {{ $m['knowTitle'] }}
                            </h4>
                            <ul class="space-y-2.5">
                                @foreach($m['know'] as $k)
                                    <li class="flex items-start gap-3 text-ink-600 text-sm">
                                        <i class="fa-solid fa-circle-check text-accent-900 shrink-0 mt-1"></i>
                                        <span>{{ $k }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Process Timeline</span>
            <h2 class="section-head">From payment to delivery: what happens and when</h2>
            <p class="text-ink-500 mt-3">A typical export runs on this schedule, from the day we receive your payment to arrival at your port.</p>
        </div>

        @php
            $timeline = [
                ['day' => 'Day 1 to 3', 'title' => 'Payment Confirmed, Export Begins', 'desc' => 'After we receive your payment, your vehicle enters the export queue. We begin the deregistration process (removing the vehicle from Japan\'s road registry) and prepare the customs export declaration.', 'icon' => 'fa-money-check-dollar'],
                ['day' => 'Day 3 to 7', 'title' => 'Documents and Port Preparation', 'desc' => 'The Export Certificate is issued. The vehicle is transported from our yard or the auction house to the nearest Japanese export port (Yokohama, Osaka, Nagoya, Kobe, or others depending on the vessel route). For container shipments, the vehicle is loaded and the container is sealed.', 'icon' => 'fa-file-invoice'],
                ['day' => 'Day 7 to 14', 'title' => 'Vessel Booking and Loading', 'desc' => 'We book your vehicle onto the next available vessel heading to your destination port. The vehicle is loaded (RoRo) or the container is placed on the ship. We send you the Bill of Lading, vessel name, voyage number, and estimated arrival date.', 'icon' => 'fa-ship'],
                ['day' => 'Day 14 to 60', 'title' => 'Ocean Transit', 'desc' => 'Transit time depends on the destination. We provide vessel tracking details so you can follow your shipment. Our team sends updates when the vessel departs Japan and when it approaches your port.', 'icon' => 'fa-route'],
                ['day' => 'Arrival', 'title' => 'Customs Clearance and Delivery', 'desc' => 'When the vessel reaches your port, you or your clearing agent use the documents we provided (Bill of Lading, Commercial Invoice, Export Certificate, Inspection Certificate) to clear customs and take delivery of your vehicle.', 'icon' => 'fa-key'],
            ];
        @endphp

        <div class="relative max-w-3xl mx-auto">
            <div class="absolute left-[27px] top-2 bottom-2 w-0.5 bg-ink-200 hidden sm:block"></div>
            <div class="space-y-5">
                @foreach($timeline as $t)
                    <div class="relative flex items-start gap-5">
                        <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 shrink-0 relative z-10 ring-4 ring-ink-50">
                            <i class="fa-solid {{ $t['icon'] }} text-lg"></i>
                        </span>
                        <div class="sbt-card p-6 flex-1">
                            <span class="inline-block text-xs font-black uppercase tracking-wide text-accent-900 mb-1">{{ $t['day'] }}</span>
                            <h3 class="text-lg font-extrabold text-ink-900 mb-2">{{ $t['title'] }}</h3>
                            <p class="text-ink-600 leading-relaxed text-sm">{{ $t['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Destination ports -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Destination Ports</span>
            <h2 class="section-head">Where we ship and how long it takes</h2>
            <p class="text-ink-500 mt-3">{{ $companyName }} ships to ports in over 50 countries. Below are typical transit times from major Japanese export ports.</p>
        </div>

        @php
            $ports = [
                ['region' => 'Southeast Asia', 'ports' => 'Manila, Bangkok, Jakarta, Surabaya', 'time' => '7 to 14 days'],
                ['region' => 'South Asia', 'ports' => 'Colombo, Karachi, Chittagong', 'time' => '14 to 21 days'],
                ['region' => 'East Africa', 'ports' => 'Mombasa, Dar es Salaam, Maputo', 'time' => '25 to 35 days'],
                ['region' => 'Southern Africa', 'ports' => 'Durban, Beira', 'time' => '30 to 40 days'],
                ['region' => 'West Africa', 'ports' => 'Lagos, Tema, Cotonou, Douala', 'time' => '40 to 50 days'],
                ['region' => 'Oceania', 'ports' => 'Sydney, Melbourne, Auckland, Lautoka', 'time' => '10 to 20 days'],
                ['region' => 'Caribbean', 'ports' => 'Kingston, Georgetown, Port of Spain', 'time' => '30 to 45 days'],
                ['region' => 'Central America', 'ports' => 'Manzanillo, Puerto Cortes', 'time' => '30 to 40 days'],
                ['region' => 'South America', 'ports' => 'Callao, Buenaventura, Montevideo', 'time' => '35 to 50 days'],
                ['region' => 'Europe', 'ports' => 'Tilbury, Dublin, Antwerp', 'time' => '35 to 45 days'],
                ['region' => 'Russia / CIS', 'ports' => 'Vladivostok, Novorossiysk', 'time' => '7 to 30 days'],
            ];
        @endphp

        <div class="sbt-card overflow-hidden max-w-4xl mx-auto">
            <div class="overflow-x-auto scrollbar-thin">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-brand-950 text-white">
                            <th class="px-5 py-4 text-xs font-black uppercase tracking-wide">Region</th>
                            <th class="px-5 py-4 text-xs font-black uppercase tracking-wide">Sample Ports</th>
                            <th class="px-5 py-4 text-xs font-black uppercase tracking-wide whitespace-nowrap">Estimated Transit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @foreach($ports as $i => $p)
                            <tr class="{{ $i % 2 ? 'bg-ink-50/60' : 'bg-white' }} hover:bg-brand-50 transition">
                                <td class="px-5 py-4 font-extrabold text-ink-900">{{ $p['region'] }}</td>
                                <td class="px-5 py-4 text-ink-600 text-sm">{{ $p['ports'] }}</td>
                                <td class="px-5 py-4 font-bold text-accent-900 whitespace-nowrap">{{ $p['time'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="text-center text-sm text-ink-400 mt-5 max-w-2xl mx-auto">Transit times are estimates based on direct routes. Actual times vary with shipping line schedules, vessel routes, and port conditions. We provide exact dates once your vessel is booked.</p>
    </div>
</section>

<!-- Documents + Insurance -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
        <!-- Documents -->
        <div>
            <span class="section-kicker">Shipping Documents</span>
            <h2 class="section-head">Documents you receive for every shipment</h2>
            <p class="text-ink-500 mt-3 mb-6">Every vehicle we ship comes with a complete set of export and shipping documents — the documents your customs broker or clearing agent needs to process your import.</p>

            @php
                $documents = [
                    ['title' => 'Bill of Lading (B/L)', 'desc' => 'The shipping receipt issued by the carrier. It proves ownership and is required to claim your vehicle at the destination port.'],
                    ['title' => 'Commercial Invoice', 'desc' => 'Shows the vehicle details, FOB price, and transaction terms. Used by customs to calculate import duty.'],
                    ['title' => 'Export Certificate', 'desc' => 'Issued by Japanese customs confirming the vehicle has been legally exported from Japan.'],
                    ['title' => 'Inspection Certificate', 'desc' => 'Confirms the vehicle\'s condition at the time of export, including mileage, specs, and inspection notes.'],
                    ['title' => 'Packing List (container shipments)', 'desc' => 'Lists everything inside the container, including the vehicle and any additional cargo.'],
                ];
            @endphp
            <div class="space-y-4">
                @foreach($documents as $i => $d)
                    <div class="sbt-card p-5 flex items-start gap-4">
                        <span class="icon-tile w-10 h-10 bg-brand-950 text-accent-400 shrink-0 text-sm font-black">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-extrabold text-ink-900">{{ $d['title'] }}</h3>
                            <p class="text-ink-500 text-sm leading-relaxed mt-1">{{ $d['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="text-ink-500 text-sm mt-5 flex items-start gap-2">
                <i class="fa-solid fa-truck-fast text-accent-900 mt-0.5"></i>
                <span>We send original documents by international courier (DHL, FedEx, or EMS) to your address so they arrive before or shortly after the vessel.</span>
            </p>
        </div>

        <!-- Insurance + export ports -->
        <div class="space-y-8">
            <div class="sbt-card p-6 lg:p-8">
                <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-5">
                    <i class="fa-solid fa-shield-halved text-xl"></i>
                </span>
                <span class="section-kicker">Marine Insurance</span>
                <h3 class="text-xl lg:text-2xl font-black text-ink-900 mb-3">Protect your vehicle during transit</h3>
                <p class="text-ink-600 leading-relaxed mb-5">Marine insurance is optional but recommended for every shipment. It covers physical damage or total loss of your vehicle during ocean transit, from the time it is loaded at the Japanese port until it is unloaded at your destination.</p>

                <h4 class="font-extrabold text-ink-900 mb-3 text-sm uppercase tracking-wide">What it covers</h4>
                <ul class="space-y-2.5 mb-5">
                    @foreach(['Collision, grounding, or sinking of the vessel', 'Fire, explosion, or natural disaster during transit', 'Theft or piracy', 'Damage during loading or unloading'] as $cov)
                        <li class="flex items-start gap-3 text-ink-600 text-sm">
                            <i class="fa-solid fa-circle-check text-accent-900 shrink-0 mt-1"></i>
                            <span>{{ $cov }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-ink-50 rounded-2xl p-5 border border-ink-100 text-sm text-ink-600 space-y-3">
                    <p><span class="font-extrabold text-ink-900">What it costs:</span> Marine insurance is typically calculated as a percentage of the vehicle's CIF (Cost, Insurance, Freight) value. The exact rate depends on the destination and the vehicle's value. We include the insurance cost in your quote if you request it.</p>
                    <p><span class="font-extrabold text-ink-900">How to add it:</span> Tell us you want marine insurance when you request your quote or confirm your order. We arrange the policy through our insurance partners and include the certificate with your shipping documents.</p>
                </div>
            </div>

            <div class="sbt-card p-6 lg:p-8">
                <span class="section-kicker">Japanese Export Ports</span>
                <h3 class="text-xl lg:text-2xl font-black text-ink-900 mb-3">Where your vehicle ships from</h3>
                <p class="text-ink-600 leading-relaxed mb-5">We export from all major Japanese vehicle export ports, including:</p>
                @php
                    $exportPorts = [
                        ['name' => 'Yokohama', 'desc' => 'Japan\'s largest vehicle export port, located near Tokyo. Most of our shipments depart from here.'],
                        ['name' => 'Osaka', 'desc' => 'Major port in western Japan with frequent RoRo and container services.'],
                        ['name' => 'Nagoya', 'desc' => 'Central Japan\'s main port, close to Toyota and other major manufacturers.'],
                        ['name' => 'Kobe', 'desc' => 'Western Japan port with strong connections to Southeast Asia and the Middle East.'],
                        ['name' => 'Hakata (Fukuoka)', 'desc' => 'Kyushu port with services to Korea, Southeast Asia, and Oceania.'],
                        ['name' => 'Toyama / Fushiki', 'desc' => 'Used for Russia and CIS bound shipments.'],
                    ];
                @endphp
                <ul class="space-y-3.5">
                    @foreach($exportPorts as $ep)
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-anchor text-accent-900 shrink-0 mt-1"></i>
                            <p class="text-sm text-ink-600"><span class="font-extrabold text-ink-900">{{ $ep['name'] }}</span> — {{ $ep['desc'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="text-sm text-ink-400 mt-4">The departure port depends on where your vehicle is located in Japan and the best available shipping route to your destination.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="pb-16 lg:pb-24 bg-ink-50">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Get a shipping quote for your vehicle</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Tell us your destination port and the type of vehicle you are looking at. We will send you a shipping estimate within hours, covering both RoRo and container options with transit times and total cost.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Request a Shipping Quote
                    </a>
                    <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-car"></i> Browse Inventory
                    </a>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-headset"></i> Contact Our Team
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
