@extends('layouts.site')

@section('title', 'Frequently Asked Questions')
@section('meta_description', 'Answers to the most common questions from first time importers, repeat buyers and auto dealers about buying, shipping and importing used vehicles from Japan.')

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
            <span class="text-white">FAQ</span>
        </nav>
        <span class="section-kicker !text-accent-400">Help Center</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            Frequently asked <span class="text-accent-400">questions</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Answers to the most common questions from first time importers, repeat buyers, and auto dealers about buying, shipping, and importing used vehicles from Japan.
        </p>
    </div>
</section>

@php
    $faqGroups = [
        [
            'title' => 'Buying From Japan',
            'icon' => 'fa-car',
            'items' => [
                ['q' => 'How do I buy a used car from Japan through ' . $companyName . '?', 'a' => 'Start by browsing our inventory. Use the search filters to find vehicles by make, model, year, price, body type, or mileage. When you find a vehicle you want, click "Inquire" or "Get a Quote." Our team responds with a full cost breakdown. Once you confirm and pay, we handle the entire export and shipping process from Japan to your destination port.'],
                ['q' => 'Do I need to be in Japan to buy a vehicle?', 'a' => 'No. The entire process is handled remotely. You browse, inquire, and pay online. We handle all the physical work in Japan, including vehicle inspection, export paperwork, and shipping. Most of our buyers have never been to Japan.'],
                ['q' => 'Can I buy more than one vehicle at a time?', 'a' => 'Yes. Individual buyers and auto dealers regularly order multiple vehicles. If you are buying in volume, contact our sales team for a consolidated shipping quote. Multiple vehicles can ship together in a container, which often reduces the per unit shipping cost.'],
                ['q' => 'What payment methods do you accept?', 'a' => 'We accept bank wire transfers (Telegraphic Transfer / T/T) as our primary payment method. Depending on your region, additional options may be available. We issue a Proforma Invoice before payment so every cost is documented. Payment must be received in full before export processing begins.'],
                ['q' => 'Can I request a specific car that is not in your current inventory?', 'a' => 'Yes. If you are looking for a specific make, model, year, or specification that is not currently listed, let us know. We attend Japanese auto auctions regularly and can source vehicles to order. We will notify you when a matching vehicle comes up and send you the details before bidding.'],
            ],
        ],
        [
            'title' => 'Vehicle Condition and Inspection',
            'icon' => 'fa-clipboard-check',
            'items' => [
                ['q' => 'Are your vehicles inspected before listing?', 'a' => 'Yes. Every vehicle on our site is inspected by our team. We verify the auction grade, check for signs of accident damage, confirm the odometer reading, and assess overall mechanical and cosmetic condition. The listing includes real photos, the auction grade sheet, and our inspector\'s notes.'],
                ['q' => 'What is a Japanese auction grade, and what does it mean?', 'a' => 'Japanese auto auctions assign a condition grade to every vehicle, typically on a scale from 1 to 5 (with S being the highest for near-new vehicles). The grade covers overall condition, interior, exterior, and mechanical soundness. A grade of 4 or higher generally indicates a well maintained vehicle with minimal wear. We include the auction grade and grade sheet in every listing so you can assess the vehicle\'s condition yourself.'],
                ['q' => 'What does "shaken" mean, and why does it matter?', 'a' => 'Shaken is Japan\'s mandatory vehicle inspection, required every two years for passenger cars. It covers everything from brakes and suspension to emissions and structural integrity. Vehicles that do not pass are either repaired or taken off the road. Because of this system, used cars in Japan tend to be in better mechanical condition than used cars in many other countries, even at higher mileage.'],
                ['q' => 'Can I request additional photos or a video of a vehicle?', 'a' => 'Yes. If the listing photos do not cover what you need to see, send us a request through the inquiry form. We can take additional photos of specific areas (engine bay, undercarriage, interior details, tire condition) or record a short video walkaround.'],
            ],
        ],
        [
            'title' => 'Pricing and Costs',
            'icon' => 'fa-tags',
            'items' => [
                ['q' => 'What does FOB price mean?', 'a' => 'FOB stands for Free on Board. It means the price covers the vehicle itself, the auction purchase cost, inland transport to the Japanese export port, and all export preparation (deregistration, customs paperwork). It does not include ocean shipping, marine insurance, or destination side costs like import duty and customs clearance. When you request a quote, we include the shipping cost so you see the total estimated cost before committing.'],
                ['q' => 'Are there any hidden fees?', 'a' => 'No. The FOB price is the FOB price. When we send you a quote, it includes the vehicle FOB price and the shipping cost to your port. If you opt for marine insurance, that is listed separately. We do not add processing fees, handling surcharges, or other surprise charges after payment.'],
                ['q' => 'How much does shipping cost from Japan?', 'a' => 'Shipping costs depend on the destination port, the size of the vehicle, and the shipping method (RoRo or container). As a rough guide, RoRo shipping for a standard sedan typically ranges from $800 to $2,500 depending on the destination. Container shipping is higher but provides extra protection and allows you to include spare parts or personal items alongside the vehicle. Contact us with your destination port for an exact quote.'],
            ],
        ],
        [
            'title' => 'Shipping and Delivery',
            'icon' => 'fa-ship',
            'items' => [
                ['q' => 'What is the difference between RoRo and container shipping?', 'a' => 'RoRo (Roll on, Roll off) means the vehicle is driven onto the ship and secured on the vehicle deck. It is the most common and affordable method for single vehicles. Container shipping means the vehicle is loaded into a 20ft or 40ft steel container and secured inside. Container shipping costs more but offers full enclosure, protection from weather and salt spray, and room for additional cargo.'],
                ['q' => 'How long does shipping take from Japan?', 'a' => 'Shipping times vary by destination. Typical transit times from Japan: Southeast Asia 7 to 14 days; East Africa (Mombasa, Dar es Salaam) 25 to 35 days; West Africa (Lagos, Tema) 40 to 50 days; Australia and New Zealand 10 to 20 days; Caribbean and Central America 30 to 45 days; Europe (UK, Ireland) 35 to 45 days; South America 35 to 50 days. These are approximate transit times from the date the vessel departs Japan. Actual times depend on the shipping line, route, and port schedules.'],
                ['q' => 'Can I track my shipment?', 'a' => 'Yes. After your vehicle ships, we provide the vessel name, voyage number, departure date, and estimated arrival date. You can track the vessel online using public vessel tracking tools, and we send updates at key points during transit.'],
                ['q' => 'What documents will I receive for customs clearance?', 'a' => 'We send you the original Bill of Lading (B/L), Commercial Invoice, Export Certificate, and Inspection Certificate. For container shipments, we also include a Packing List. These are the standard documents needed for customs clearance in most countries. If your country requires additional documentation, let us know and we will prepare it.'],
            ],
        ],
        [
            'title' => 'Import Regulations',
            'icon' => 'fa-scale-balanced',
            'items' => [
                ['q' => 'Can I import a Japanese used car into my country?', 'a' => 'Most countries allow the import of used vehicles from Japan, but the rules vary. Common restrictions include vehicle age limits (some countries only allow vehicles under 5, 8, or 15 years old), emissions standards, left-hand vs right-hand drive rules, and safety requirements. Contact us with your country, and we will let you know the current import regulations and whether the vehicle you are interested in qualifies.'],
                ['q' => 'Do you handle customs clearance at my destination?', 'a' => 'We handle everything on the Japan export side. Customs clearance at your destination port is your responsibility (or your clearing agent\'s). We provide all the documents needed for clearance. If you need help finding a customs broker or clearing agent in your country, we can recommend trusted contacts in many markets.'],
                ['q' => 'Is the vehicle insured during shipping?', 'a' => 'Marine insurance is optional and available at the time of order. It covers damage or total loss during ocean transit. We recommend it for all shipments, especially for higher value vehicles. If you choose insurance, the cost is included in your quote before payment.'],
            ],
        ],
        [
            'title' => 'Auto Parts',
            'icon' => 'fa-gears',
            'items' => [
                ['q' => 'Do you export used auto parts from Japan?', 'a' => 'Yes. We source and export used engines, transmissions, body panels, suspension parts, electrical components, and other auto parts from Japan. Send us the part name, the vehicle it fits (make, model, year, engine code), and your destination, and we will check availability and send you a quote.'],
                ['q' => 'Can I ship parts together with a vehicle?', 'a' => 'Yes, if you choose container shipping. Parts can be packed inside the container alongside the vehicle at no additional shipping cost (within the container\'s weight limit). This is a popular option for dealers and mechanics importing both vehicles and spare parts.'],
            ],
        ],
    ];
@endphp

<!-- FAQ -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        @foreach($faqGroups as $group)
            <div class="mb-12 last:mb-0">
                <div class="flex items-center gap-3 mb-6">
                    <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400">
                        <i class="fa-solid {{ $group['icon'] }} text-lg"></i>
                    </span>
                    <h2 class="text-2xl lg:text-3xl font-black text-ink-900">{{ $group['title'] }}</h2>
                </div>

                <div class="space-y-4">
                    @foreach($group['items'] as $item)
                        <div x-data="{ open: false }" class="sbt-card overflow-hidden">
                            <button type="button" @click="open = !open"
                                    class="w-full flex items-center justify-between gap-4 text-left p-6 lg:p-7">
                                <span class="text-lg font-extrabold text-ink-900 pr-4">{{ $item['q'] }}</span>
                                <span class="icon-tile w-9 h-9 bg-ink-100 text-accent-900 shrink-0 transition-transform duration-200" :class="open ? 'rotate-45' : ''">
                                    <i class="fa-solid fa-plus"></i>
                                </span>
                            </button>
                            <div x-show="open" x-cloak x-transition class="px-6 lg:px-7 pb-6 lg:pb-7 -mt-1">
                                <p class="text-ink-600 leading-relaxed border-t border-ink-100 pt-5">{{ $item['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- CTA -->
<section class="pb-16 lg:pb-24 bg-ink-50">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Still have a question?</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">If your question is not answered here, send us a message. Our team responds to every inquiry, usually within a few hours on business days.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-comments"></i> Contact Us
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $config['number'] ?? '') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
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
