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
            We'd love to <span class="text-accent-400">hear from you</span>
        </h1>
        <p class="mt-5 text-lg text-ink-200 max-w-2xl leading-relaxed">
            Whether you have questions, feedback, or need support — our team is ready to help you.
        </p>
    </div>
</section>

<section class="py-14 lg:py-20 bg-ink-50">
    <div class="site-wrap grid grid-cols-1 lg:grid-cols-5 gap-10 lg:gap-12">

        <!-- Form -->
        <div class="lg:col-span-3">
            <div class="sbt-card p-6 lg:p-10">
                <h2 class="text-2xl lg:text-3xl font-black text-ink-900 mb-3">Send us a message</h2>
                <p class="text-ink-500 mb-8">Fill out the form below and we'll get back to you within 24 hours.</p>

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
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Phone Number</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') ?? (Auth::check() ? (Auth::user()->phone ?? '') : '') }}" placeholder="+1 (555) 000-0000"
                                   class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 placeholder:text-ink-400 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition @error('phone') border-red-300 @enderror">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Subject</label>
                            <select id="subject" name="subject"
                                    class="w-full px-4 py-3.5 rounded-xl border border-ink-200 bg-ink-50 text-ink-900 focus:bg-white focus:border-accent-500 focus:ring-1 focus:ring-accent-500 transition @error('subject') border-red-300 @enderror">
                                <option value="">Select topic</option>
                                <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="buying" {{ old('subject') == 'buying' ? 'selected' : '' }}>Buying a Car</option>
                                <option value="selling" {{ old('subject') == 'selling' ? 'selected' : '' }}>Selling a Car</option>
                                <option value="support" {{ old('subject') == 'support' ? 'selected' : '' }}>Customer Support</option>
                                <option value="feedback" {{ old('subject') == 'feedback' ? 'selected' : '' }}>Feedback</option>
                                <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>Business Partnership</option>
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
@endsection
