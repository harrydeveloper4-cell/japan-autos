@extends('layouts.site')

@section('title', 'How to Buy')

@section('content')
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
            How to buy a car <span class="text-accent-400">the easy way</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Finding and buying your dream car is just 4 simple steps away. We've streamlined everything to make it fast, safe, and stress-free.
        </p>
    </div>
</section>

<!-- Steps -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        @php
        $steps = [
            [
                'number' => 1,
                'title' => 'Browse & Discover',
                'desc' => 'Explore our vast inventory of thousands of quality vehicles. Use powerful filters to narrow down by make, model, price, year, mileage, features, and more. Save your favorites to compare later.',
                'icon' => 'fa-magnifying-glass',
                'tips' => ['Use advanced filters', 'Save favorite cars', 'Compare side-by-side'],
            ],
            [
                'number' => 2,
                'title' => 'Connect with Seller',
                'desc' => 'Once you find a car you love, contact the seller directly through our secure messaging system. Ask questions, request more photos, or schedule a viewing and test drive at a convenient time.',
                'icon' => 'fa-comments',
                'tips' => ['Ask detailed questions', 'Request more photos', 'Schedule test drive'],
            ],
            [
                'number' => 3,
                'title' => 'Inspect & Verify',
                'desc' => 'Every car comes with a detailed inspection report. We recommend getting an independent mechanical inspection for complete peace of mind. Verify service history, ownership documents, and vehicle condition.',
                'icon' => 'fa-clipboard-check',
                'tips' => ['Review inspection report', 'Check service records', 'Verify documentation'],
            ],
            [
                'number' => 4,
                'title' => 'Secure Purchase',
                'desc' => 'Complete your purchase confidently with our secure payment system. Funds are held in escrow until you confirm delivery. We handle all paperwork, title transfer, and registration support for a seamless handover.',
                'icon' => 'fa-money-check-dollar',
                'tips' => ['Escrow payment protection', 'Paperwork assistance', 'Post-purchase support'],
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

                        <p class="text-ink-600 leading-relaxed mb-6">{{ $step['desc'] }}</p>

                        <div class="bg-ink-50 rounded-2xl p-5 border border-ink-100">
                            <h4 class="font-extrabold text-ink-900 mb-3 flex items-center gap-2 text-sm uppercase tracking-wide">
                                <i class="fa-solid fa-lightbulb text-accent-900"></i> Quick Tips
                            </h4>
                            <ul class="space-y-2.5">
                                @foreach($step['tips'] as $tip)
                                    <li class="flex items-center gap-3 text-ink-600">
                                        <i class="fa-solid fa-circle-check text-accent-900 shrink-0"></i>
                                        <span>{{ $tip }}</span>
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

<!-- Why choose -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Why Choose Us</span>
            <h2 class="section-head">Built for your peace of mind</h2>
            <p class="text-ink-500 mt-3">Every purchase comes with exclusive protections and benefits.</p>
        </div>

        @php
        $benefits = [
            ['icon' => 'fa-shield-halved', 'title' => 'Buyer Protection', 'desc' => 'Funds held securely in escrow until you confirm satisfaction with the vehicle delivery and condition.', 'note' => 'Up to $100,000 coverage'],
            ['icon' => 'fa-certificate', 'title' => 'Quality Guaranteed', 'desc' => 'Every vehicle undergoes a rigorous 150-point inspection by certified mechanics before listing.', 'note' => '150-point certified inspection'],
            ['icon' => 'fa-headset', 'title' => '24/7 Support', 'desc' => 'Our dedicated customer success team is available around the clock to help with any questions.', 'note' => 'Always here to help'],
        ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($benefits as $b)
                <div class="group bg-white rounded-2xl border border-ink-200/70 p-6 lg:p-8 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-6 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $b['icon'] }} text-xl"></i>
                    </span>
                    <h3 class="text-xl font-extrabold text-ink-900 mb-3">{{ $b['title'] }}</h3>
                    <p class="text-ink-500 leading-relaxed mb-4">{{ $b['desc'] }}</p>
                    <div class="flex items-center gap-2 text-sm font-bold text-accent-900">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ $b['note'] }}</span>
                    </div>
                </div>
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
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Find your dream car today</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Start browsing thousands of quality vehicles now. Your perfect car is just a few clicks away.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-car"></i> Start Browsing
                    </a>
                    <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-circle-question"></i> Have Questions?
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
