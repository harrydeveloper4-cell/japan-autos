@extends('layouts.site')

@section('title', 'How to Buy a Used Car From Japan')
@section('meta_description', 'Buying a vehicle directly from Japan does not have to be complicated. Follow our step-by-step guide from your first search to the moment your car arrives at your port.')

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
            <span class="text-white">How to Buy</span>
        </nav>
        <span class="section-kicker !text-accent-400">Buying Process</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            How to buy a used car <span class="text-accent-400">from Japan</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Buying a vehicle directly from Japan does not have to be complicated. {{ $companyName }} makes it simple for first time importers and experienced dealers alike. Here is exactly how the process works, from your first search to the moment your car arrives at your port.
        </p>
        <div class="mt-7 flex flex-col sm:flex-row gap-3">
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-car"></i> Browse Inventory
            </a>
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-comments"></i> Get a Free Quote
            </a>
        </div>
    </div>
</section>

<!-- Steps -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Step by Step</span>
            <h2 class="section-head">Your purchase, step by step</h2>
            <p class="text-ink-500 mt-3">Six clear stages — handled remotely, with our team managing everything on the Japan side.</p>
        </div>

        @php
        $steps = [
            [
                'number' => 1,
                'title' => 'Browse Our Inventory',
                'desc' => 'Start on our inventory page. Use the search filters to narrow down by make, model, year, price, mileage, body type, transmission, or fuel type. Every listing includes real photos taken at the auction or our yard, the auction grade sheet, full vehicle specs, and mileage reading. Save vehicles to your favorites list and compare multiple options side by side.',
                'icon' => 'fa-magnifying-glass',
                'listTitle' => 'What you will see on each listing',
                'list' => ['Exterior and interior photos', 'Auction grade and inspector notes', 'Engine size, fuel type, transmission, and drive type', 'Mileage (verified at auction)', 'FOB price at the Japanese port'],
            ],
            [
                'number' => 2,
                'title' => 'Send an Inquiry or Request a Quote',
                'desc' => 'Found a vehicle you want? Click "Inquire" or "Get a Quote" on the listing page. Our team responds within a few hours with a full cost breakdown that includes the vehicle price (FOB), estimated shipping cost to your nearest port, and insurance if you need it. If you want additional photos, a video walkaround, or details on a specific part of the vehicle, just ask in your inquiry.',
                'icon' => 'fa-comments',
                'listTitle' => 'What we include in your quote',
                'list' => ['Vehicle FOB price', 'Shipping cost (RoRo or container) to your destination port', 'Marine insurance (optional)', 'Estimated arrival time', 'Any country-specific notes for your import'],
            ],
            [
                'number' => 3,
                'title' => 'Confirm Your Order and Make Payment',
                'desc' => 'Once you are happy with the quote, confirm your order and make payment through our secure system. We accept bank wire transfers (T/T) and other payment methods depending on your region. After payment is confirmed, your vehicle enters the export process immediately.',
                'icon' => 'fa-money-check-dollar',
                'listTitle' => 'What happens after payment',
                'list' => ['We reserve your vehicle', 'Export paperwork begins (deregistration, export certificate, customs declaration)', 'Shipping is booked on the next available vessel to your port'],
            ],
            [
                'number' => 4,
                'title' => 'Export and Shipping',
                'desc' => 'We handle everything on the Japan side. That includes deregistering the vehicle from the Japanese road registry, obtaining the Export Certificate, preparing customs documents, and booking your vehicle onto a shipping vessel. You choose between RoRo shipping (the vehicle is driven onto the ship) or container shipping (the vehicle is loaded into a steel container for extra protection).',
                'icon' => 'fa-ship',
                'listTitle' => 'Documents we prepare and send to you',
                'list' => ['Original Bill of Lading (B/L)', 'Commercial Invoice', 'Export Certificate', 'Inspection Certificate', 'Packing List (for container shipments)'],
            ],
            [
                'number' => 5,
                'title' => 'Track Your Shipment',
                'desc' => 'Once your vehicle is on the water, we share the vessel name, voyage number, departure date, and estimated arrival date. You can track your shipment online in real time. We also send updates at key points: when the ship departs Japan, when it passes major waypoints, and when it is approaching your port.',
                'icon' => 'fa-location-dot',
                'list' => [],
            ],
            [
                'number' => 6,
                'title' => 'Receive Your Vehicle',
                'desc' => 'When the vessel arrives at your destination port, you (or your clearing agent) use the documents we sent to clear customs and take delivery. If you need help finding a reliable customs broker or clearing agent in your country, our team can recommend one. After customs clearance, the vehicle is yours to register and drive.',
                'icon' => 'fa-key',
                'list' => [],
            ],
        ];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
            @foreach($steps as $step)
                <div class="relative">
                    <div class="sbt-card p-6 lg:p-8 h-full">
                        <div class="flex items-start gap-5 mb-6">
                            <div class="relative shrink-0">
                                <span class="icon-tile w-16 h-16 bg-brand-950 text-accent-400">
                                    <i class="fa-solid {{ $step['icon'] }} text-2xl"></i>
                                </span>
                                <span class="step-badge !-top-2 !-right-2 !-left-auto">{{ $step['number'] }}</span>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-black text-ink-900 pt-2">{{ $step['title'] }}</h3>
                        </div>

                        <p class="text-ink-600 leading-relaxed {{ !empty($step['list']) ? 'mb-6' : '' }}">{{ $step['desc'] }}</p>

                        @if(!empty($step['list']))
                            <div class="bg-ink-50 rounded-2xl p-5 border border-ink-100">
                                <h4 class="font-extrabold text-ink-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-solid fa-list-check text-accent-900"></i> {{ $step['listTitle'] }}
                                </h4>
                                <ul class="space-y-2.5">
                                    @foreach($step['list'] as $item)
                                        <li class="flex items-start gap-3 text-ink-600">
                                            <i class="fa-solid fa-circle-check text-accent-900 shrink-0 mt-1"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10 flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-car"></i> Browse Inventory
            </a>
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-brand-950 hover:bg-brand-900 text-white font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-comments"></i> Get a Free Quote
            </a>
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl border-2 border-ink-200 hover:border-brand-950 text-ink-800 font-extrabold uppercase tracking-wide text-sm transition">
                <i class="fa-solid fa-headset"></i> Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Buyer Protection -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Buyer Protection</span>
            <h2 class="section-head">Your purchase is protected</h2>
            <p class="text-ink-500 mt-3">Every order comes with the safeguards experienced importers expect.</p>
        </div>

        @php
        $protection = [
            ['icon' => 'fa-clipboard-check', 'title' => 'Vehicle Inspection Guarantee', 'desc' => 'Every vehicle on ' . $companyName . ' is inspected before listing. We verify the auction grade, check for accident history, confirm the mileage, and assess overall condition. If a vehicle does not meet our standards, it does not make it to the site. What you read in the listing matches what ships from Japan.'],
            ['icon' => 'fa-lock', 'title' => 'Secure Payment Processing', 'desc' => 'Your payment goes through our verified banking channels. We issue a Proforma Invoice before you pay, so every cost is documented. After payment, you receive a payment confirmation and your order moves into the export queue.'],
            ['icon' => 'fa-file-invoice', 'title' => 'Full Documentation Support', 'desc' => 'We prepare and send every document you need to clear customs in your country. That includes the Bill of Lading, Export Certificate, Commercial Invoice, and Inspection Certificate. No missing paperwork, no delays at your port.'],
            ['icon' => 'fa-satellite-dish', 'title' => 'Real-Time Shipment Tracking', 'desc' => 'From the day your vehicle leaves Japan, you know exactly where it is. We share the vessel details and tracking link so you can follow your car across the ocean. Our team stays in touch throughout the shipping period and alerts you before arrival.'],
        ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
            @foreach($protection as $p)
                <div class="group bg-white rounded-2xl border border-ink-200/70 p-6 lg:p-7 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-5 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $p['icon'] }} text-xl"></i>
                    </span>
                    <h3 class="text-lg font-extrabold text-ink-900 mb-2">{{ $p['title'] }}</h3>
                    <p class="text-sm text-ink-500 leading-relaxed">{{ $p['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Still have questions -->
<section class="pb-16 lg:pb-20 bg-ink-50">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Not sure where to start?</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Whether you are importing your first vehicle from Japan or adding to a dealer stock, our team is here to walk you through every step. No question is too basic. Reach out and we will get back to you within hours, not days.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-comments"></i> Contact Our Team
                    </a>
                    <a href="{{ url('/faq') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-circle-question"></i> Read Our FAQ
                    </a>
                    <a href="{{ url('/shipping') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-ship"></i> Get a Shipping Estimate
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
