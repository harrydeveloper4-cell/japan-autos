@extends('layouts.site')

@section('title', 'Contact Us')

@section('content')
<!-- Page heading -->
<section class="relative overflow-hidden bg-brand-950 text-white">
    <div class="hero-overlay"></div>
    <div class="relative site-wrap py-14 lg:py-20">
        <nav class="flex items-center gap-2 text-xs font-semibold text-ink-400 mb-5">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-white">Contact Us</span>
        </nav>
        <span class="section-kicker !text-accent-400">Get in Touch</span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.05] max-w-3xl text-white">
            Talk to our <span class="text-accent-400">export team</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Have a question about a vehicle, need a shipping quote, or want help placing your first order? Our team responds to every inquiry, usually within a few hours during business days. Reach out however works best for you.
        </p>
    </div>
</section>

<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap grid grid-cols-1 lg:grid-cols-5 gap-10 lg:gap-12">

        <!-- Form -->
        <div class="lg:col-span-3">
            <div class="sbt-card p-6 lg:p-10">
                <h2 class="text-2xl lg:text-3xl font-black text-ink-900 mb-3">Send us a message</h2>
                <p class="text-ink-500 mb-8">Fill out the form below and our team will get back to you with a detailed response. If you are asking about a specific vehicle, include the stock number or listing link so we can pull up its details right away.</p>

                <form action="{{ url('/contact') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Your Name</label>
                            <input id="name" type="text" name="name" value="{{ old('name') ?? (Auth::check() ? Auth::user()->name : '') }}" placeholder="John Doe"
                                   class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition @error('name') border-red-300 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') ?? (Auth::check() ? Auth::user()->email : '') }}" placeholder="john@example.com"
                                   class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition @error('email') border-red-300 @enderror">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Phone Number <span class="text-ink-400 normal-case font-medium">(with country code)</span></label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') ?? (Auth::check() ? (Auth::user()->phone ?? '') : '') }}" placeholder="+1 (555) 000-0000"
                                   class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition @error('phone') border-red-300 @enderror">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="country" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Country / Region</label>
                            <input id="country" type="text" name="country" value="{{ old('country') }}" placeholder="e.g. Kenya"
                                   class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="subject" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Subject</label>
                            <select id="subject" name="subject"
                                    class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition @error('subject') border-red-300 @enderror">
                                <option value="">Select topic</option>
                                <option value="Vehicle Inquiry" {{ old('subject') == 'Vehicle Inquiry' ? 'selected' : '' }}>Vehicle Inquiry</option>
                                <option value="Shipping Quote" {{ old('subject') == 'Shipping Quote' ? 'selected' : '' }}>Shipping Quote</option>
                                <option value="Auto Parts Inquiry" {{ old('subject') == 'Auto Parts Inquiry' ? 'selected' : '' }}>Auto Parts Inquiry</option>
                                <option value="General Question" {{ old('subject') == 'General Question' ? 'selected' : '' }}>General Question</option>
                                <option value="Business Partnership" {{ old('subject') == 'Business Partnership' ? 'selected' : '' }}>Business Partnership</option>
                                <option value="After Sales Support" {{ old('subject') == 'After Sales Support' ? 'selected' : '' }}>After Sales Support</option>
                            </select>
                            @error('subject')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Your Message</label>
                        <textarea id="message" name="message" rows="7" placeholder="Tell us how we can help you..."
                                  class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition resize-none @error('message') border-red-300 @enderror">{{ old('message') ?? '' }}</textarea>
                        <div class="flex justify-between items-center mt-2">
                            @error('message')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @else
                                <span class="text-xs text-ink-500">Please be detailed so we can help you better.</span>
                            @endif
                            <span class="text-xs text-ink-400">{{ strlen(old('message') ?? '') }}/2000</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <input type="checkbox" id="consent" name="consent" class="mt-1 w-5 h-5 text-accent-900 border-ink-300 rounded focus:ring-accent-500 cursor-pointer">
                        <label for="consent" class="text-sm text-ink-600 cursor-pointer leading-relaxed">
                            I agree to the <a href="#" class="text-accent-900 hover:text-accent-800 font-bold underline underline-offset-2">Privacy Policy</a> and consent to being contacted regarding my inquiry.
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full sm:w-auto px-10 h-14 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact details -->
        <div class="lg:col-span-2 space-y-6 lg:space-y-8">
            <div>
                <span class="section-kicker">Direct Contact</span>
                <h2 class="text-2xl lg:text-3xl font-black text-ink-900">Other ways to reach us</h2>
                <p class="text-ink-500 mt-2">Prefer to talk? Reach us by phone or email — our team responds to every inquiry.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                <div class="sbt-card p-6 hover:shadow-card-hover transition">
                    <div class="flex items-start gap-4">
                        <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 shrink-0">
                            <i class="fa-solid fa-location-dot text-lg"></i>
                        </span>
                        <div>
                            <h4 class="font-extrabold text-ink-900 mb-1">Our Address</h4>
                            <p class="text-ink-500 text-sm leading-relaxed">{{ $config['address'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="sbt-card p-6 hover:shadow-card-hover transition">
                    <div class="flex items-start gap-4">
                        <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 shrink-0">
                            <i class="fa-solid fa-phone text-lg"></i>
                        </span>
                        <div>
                            <h4 class="font-extrabold text-ink-900 mb-1">Call Us</h4>
                            <a href="tel:{{ $config['number'] }}" class="text-ink-600 hover:text-accent-900 transition text-sm font-bold block">{{ $config['number'] }}</a>
                            <a href="tel:{{ $config['support_number'] }}" class="text-ink-500 hover:text-accent-900 transition text-sm block mt-1">{{ $config['support_number'] }} (Support)</a>
                        </div>
                    </div>
                </div>

                <div class="sbt-card p-6 hover:shadow-card-hover transition">
                    <div class="flex items-start gap-4">
                        <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 shrink-0">
                            <i class="fa-solid fa-envelope text-lg"></i>
                        </span>
                        <div class="min-w-0">
                            <h4 class="font-extrabold text-ink-900 mb-1">Email Us</h4>
                            <a href="mailto:{{ $config['email'] }}" class="text-ink-600 hover:text-accent-900 transition text-sm font-bold block truncate">{{ $config['email'] }}</a>
                            <a href="mailto:{{ $config['support_email'] }}" class="text-ink-500 hover:text-accent-900 transition text-sm block mt-1 truncate">{{ $config['support_email'] }} (Support)</a>
                        </div>
                    </div>
                </div>

                <div class="sbt-card p-6 hover:shadow-card-hover transition">
                    <div class="flex items-start gap-4">
                        <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 shrink-0">
                            <i class="fa-solid fa-clock text-lg"></i>
                        </span>
                        <div class="w-full">
                            <h4 class="font-extrabold text-ink-900 mb-2">Business Hours</h4>
                            <ul class="space-y-1.5 text-sm">
                                <li class="flex justify-between gap-4">
                                    <span class="text-ink-500">Monday - Saturday</span>
                                    <span class="font-bold text-ink-900">{{ $config['mon-sat'] }}</span>
                                </li>
                                <li class="flex justify-between gap-4">
                                    <span class="text-ink-500">Sunday</span>
                                    <span class="font-bold text-accent-900">{{ $config['sunday'] }}</span>
                                </li>
                            </ul>
                            <p class="text-xs text-ink-400 mt-3 leading-relaxed">We respond to email and WhatsApp inquiries outside business hours as well. If you send a message on a weekend or holiday, expect a reply on the next business day.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map -->
<section class="pb-16 lg:pb-24 bg-ink-50">
    <div class="site-wrap">
        <div class="mb-8">
            <span class="section-kicker">Our Location in Japan</span>
            <h2 class="text-2xl lg:text-3xl font-black text-ink-900">Our Location in Japan</h2>
            <p class="text-ink-500 mt-2 max-w-2xl">Our office and inspection yard are located in Japan. While most of our buyers work with us remotely through the website, email, and phone, you are welcome to visit by appointment.</p>
        </div>
        <div class="sbt-card overflow-hidden relative">
            @php
                $showroomAddress = $config['showroom_address'] ?? 'Kawabecho Hall, 720 Uedahara, Ueda, Nagano 386-1102, Japan';
                $mapEmbedUrl = "https://maps.google.com/maps?q=" . urlencode($showroomAddress) . "&t=&z=15&ie=UTF8&iwloc=&output=embed";
                $mapSearchUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($showroomAddress);
            @endphp
            <div class="w-full h-80 lg:h-96 relative">
                <iframe
                    src="{{ $mapEmbedUrl }}"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="w-full h-full">
                </iframe>
            </div>

            <div class="absolute bottom-4 left-4 sm:left-6 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl px-6 py-4 border border-ink-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 max-w-xl w-[calc(100%-2rem)]">
                <div class="flex items-center gap-3">
                    <span class="icon-tile w-12 h-12 bg-brand-950 text-accent-400 shrink-0">
                        <i class="fa-solid fa-location-dot text-lg"></i>
                    </span>
                    <div>
                        <h4 class="font-extrabold text-ink-900 text-sm">Come visit our showroom</h4>
                        <p class="text-xs text-ink-500 mt-0.5 line-clamp-1">{{ $showroomAddress }}</p>
                    </div>
                </div>

                <a href="{{ $mapSearchUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 px-4 h-10 bg-accent-900 hover:bg-accent-800 text-white text-xs font-bold rounded-xl transition shadow-sm shrink-0">
                    Open in Google Maps <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Quick links -->
<section class="py-14 lg:py-20 bg-white">
    <div class="site-wrap">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-kicker justify-center">Quick Links</span>
            <h2 class="section-head">Looking for something specific?</h2>
            <p class="text-ink-500 mt-3">Jump straight to the information you need.</p>
        </div>

        @php
            $quickLinks = [
                ['icon' => 'fa-ship', 'title' => 'Get a Shipping Estimate', 'desc' => 'Want to know how much it costs to ship a vehicle to your country? Send us your destination port and the type of vehicle you are looking at, and we will send you an estimate within hours.', 'cta' => 'Request a Shipping Quote', 'url' => url('/shipping')],
                ['icon' => 'fa-car', 'title' => 'Browse Our Inventory', 'desc' => 'Ready to start looking? Our full inventory is searchable by make, model, year, price, and body type. New vehicles are added daily.', 'cta' => 'View All Vehicles', 'url' => url('/cars')],
                ['icon' => 'fa-book-open', 'title' => 'Read Our Buying Guide', 'desc' => 'New to importing from Japan? Our step by step guide walks you through the entire process, from search to delivery at your port.', 'cta' => 'How to Buy', 'url' => url('/how-to-buy')],
                ['icon' => 'fa-gears', 'title' => 'Auto Parts Inquiries', 'desc' => 'We also export used auto parts from Japan. If you are looking for engines, transmissions, body parts, or accessories, send us the part details and the vehicle it fits.', 'cta' => 'Contact Us About Parts', 'url' => url('/contact')],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-6">
            @foreach($quickLinks as $q)
                <div class="group bg-white rounded-2xl border border-ink-200/70 p-6 lg:p-8 hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <span class="icon-tile w-14 h-14 bg-brand-950 text-accent-400 mb-5 group-hover:bg-accent-900 group-hover:text-white transition-colors">
                        <i class="fa-solid {{ $q['icon'] }} text-xl"></i>
                    </span>
                    <h3 class="text-xl font-extrabold text-ink-900 mb-3">{{ $q['title'] }}</h3>
                    <p class="text-ink-500 leading-relaxed mb-5">{{ $q['desc'] }}</p>
                    <a href="{{ $q['url'] }}" class="mt-auto inline-flex items-center gap-2 text-accent-900 font-extrabold uppercase tracking-wide text-sm hover:gap-3 transition-all">
                        {{ $q['cta'] }} <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA banner -->
<section class="pb-16 lg:pb-24 bg-white">
    <div class="site-wrap">
        <div class="cta-band px-6 sm:px-10 lg:px-14 py-10 lg:py-14">
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-left max-w-2xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Your next vehicle is waiting in Japan</h2>
                    <p class="mt-3 text-ink-200 leading-relaxed">Whether it is your first import or your hundredth, our team is here to make the process straightforward. Send us a message and we will take it from there.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                    <a href="#contact-form" onclick="document.getElementById('name')?.focus()" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-paper-plane"></i> Send a Message
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $config['number'] ?? '') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
                    </a>
                    <a href="tel:{{ $config['number'] ?? '' }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-white/10 ring-1 ring-white/25 hover:bg-white/20 text-white font-extrabold uppercase tracking-wide text-sm transition">
                        <i class="fa-solid fa-phone"></i> Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
