@extends('layouts.site')

@section('title', 'About Us')

@section('content')
@php
    $company = $config['site_name'] ?? 'Marina Trader';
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
        <span class="section-kicker !text-accent-400">About {{ $company }}</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            Your trusted partner in <span class="text-accent-400">car trading</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Since 2010, {{ $company }} has been connecting buyers and sellers with transparency, integrity, and a passion for great cars.
        </p>
    </div>
</section>

<!-- Story -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
        <div>
            <span class="section-kicker">Our Story</span>
            <h2 class="section-head">Revolutionizing the way you buy &amp; sell cars</h2>
            <div class="mt-6 space-y-5 text-ink-600 leading-relaxed text-lg">
                <p>
                    Founded by automotive enthusiasts, {{ $company }} started with a simple mission: to make car trading fair, transparent, and accessible for everyone. What began as a small local marketplace has grown into one of the most trusted automotive platforms.
                </p>
                <p>
                    We believe that buying or selling a car shouldn't be a stressful experience. That's why we've built every aspect of our platform around trust — from verifying every seller to inspecting every vehicle listed on our marketplace.
                </p>
                <p>
                    Today, thousands of happy customers rely on {{ $company }} every month to find their dream car or get the best value for their vehicle. Our dedicated team works around the clock to ensure every transaction is smooth and secure.
                </p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 lg:gap-6">
            @php
                $storyStats = [
                    ['value' => '15+', 'label' => 'Years of Experience', 'icon' => 'fa-award'],
                    ['value' => '50K+', 'label' => 'Cars Sold', 'icon' => 'fa-car-side', 'offset' => true],
                    ['value' => '100K+', 'label' => 'Happy Customers', 'icon' => 'fa-users'],
                    ['value' => '98%', 'label' => 'Satisfaction Rate', 'icon' => 'fa-thumbs-up', 'offset' => true],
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

<!-- Values -->
<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Our Values</span>
            <h2 class="section-head">What drives us</h2>
            <p class="text-ink-500 mt-3">Core principles that guide everything we do.</p>
        </div>

        @php
            $values = [
                ['icon' => 'fa-shield-halved', 'title' => 'Trust & Transparency', 'desc' => 'Every vehicle is inspected, every seller is verified, and every price is honest. No hidden fees, no surprises.'],
                ['icon' => 'fa-heart', 'title' => 'Customer First', 'desc' => 'Our 24/7 support team goes above and beyond to ensure your experience is nothing short of exceptional.'],
                ['icon' => 'fa-bolt', 'title' => 'Innovation', 'desc' => 'We constantly innovate to make car trading easier — from smart search algorithms to secure digital transactions.'],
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

<!-- Team -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Our Team</span>
            <h2 class="section-head">Meet the experts</h2>
            <p class="text-ink-500 mt-3">A passionate team dedicated to transforming car trading.</p>
        </div>

        @php
            $team = [
                ['name' => 'Alex Johnson', 'role' => 'Founder & CEO', 'initials' => 'AJ'],
                ['name' => 'Sarah Mitchell', 'role' => 'Head of Operations', 'initials' => 'SM'],
                ['name' => 'David Chen', 'role' => 'Chief Technology Officer', 'initials' => 'DC'],
                ['name' => 'Priya Sharma', 'role' => 'Customer Success Lead', 'initials' => 'PS'],
            ];
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @foreach($team as $member)
                <div class="text-center group">
                    <div class="w-32 h-32 mx-auto rounded-2xl bg-brand-950 text-white flex items-center justify-center text-4xl font-black mb-5 group-hover:bg-accent-900 group-hover:scale-105 transition-all duration-300">
                        {{ $member['initials'] }}
                    </div>
                    <h4 class="font-extrabold text-lg text-ink-900 mb-1">{{ $member['name'] }}</h4>
                    <p class="text-ink-500 text-sm">{{ $member['role'] }}</p>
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
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Ready to get started?</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Join thousands of happy customers who found their perfect car with {{ $company }}.</p>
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
