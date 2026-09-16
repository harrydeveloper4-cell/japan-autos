@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold mb-6">
            Get in Touch
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            We'd Love to
            <span class="text-blue-300">Hear From You</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            Whether you have questions, feedback, or need support — our team is ready to help you.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10 lg:gap-12">
            <div class="lg:col-span-3">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 lg:p-10">
                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-3">Send us a Message</h2>
                    <p class="text-gray-600 mb-8">
                        Fill out the form below and we'll get back to you within 24 hours.
                    </p>

                    <form action="{{ url('/contact') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="name" :value="__('Your Name')" class="mb-2 text-sm font-semibold text-gray-700" />
                                <input id="name" type="text" name="name" value="{{ old('name') ?? (Auth::check() ? Auth::user()->name : '') }}" placeholder="John Doe" class="w-full px-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('name') border-red-300 ring-1 ring-red-100 @enderror">
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email Address')" class="mb-2 text-sm font-semibold text-gray-700" />
                                <input id="email" type="email" name="email" value="{{ old('email') ?? (Auth::check() ? Auth::user()->email : '') }}" placeholder="john@example.com" class="w-full px-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('email') border-red-300 ring-1 ring-red-100 @enderror">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="phone" :value="__('Phone Number')" class="mb-2 text-sm font-semibold text-gray-700" />
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') ?? (Auth::check() ? (Auth::user()->phone ?? '') : '') }}" placeholder="+1 (555) 000-0000" class="w-full px-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('phone') border-red-300 ring-1 ring-red-100 @enderror">
                                @error('phone')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <x-input-label for="subject" :value="__('Subject')" class="mb-2 text-sm font-semibold text-gray-700" />
                                <select id="subject" name="subject" class="w-full px-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('subject') border-red-300 ring-1 ring-red-100 @enderror">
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
                            <x-input-label for="message" :value="__('Your Message')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <textarea id="message" name="message" rows="7" placeholder="Tell us how we can help you..." class="w-full px-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition resize-none @error('message') border-red-300 ring-1 ring-red-100 @enderror">{{ old('message') ?? '' }}</textarea>
                            <div class="flex justify-between items-center mt-2">
                                @error('message')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @else
                                    <span class="text-xs text-gray-500">Please be detailed so we can help you better.</span>
                                @endif
                                <span class="text-xs text-gray-400">{{ strlen(old('message') ?? '') }}/2000</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <input type="checkbox" id="consent" name="consent" class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                            <label for="consent" class="text-sm text-gray-600 cursor-pointer leading-relaxed">
                                I agree to the <a href="#" class="text-blue-600 hover:text-blue-700 font-medium underline underline-offset-2">Privacy Policy</a> and consent to being contacted regarding my inquiry.
                            </label>
                        </div>

                        <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6 lg:space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Our Address</h4>
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    123 Auto Plaza Boulevard<br>
                                    Business District, Suite 500<br>
                                    New York, NY 10001
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Call Us</h4>
                                <a href="tel:+15551234567" class="text-gray-600 hover:text-blue-600 transition text-sm font-medium block">
                                    +1 (555) 123-4567
                                </a>
                                <a href="tel:+15559876543" class="text-gray-600 hover:text-blue-600 transition text-sm block mt-1">
                                    +1 (555) 987-6543 (Support)
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">Email Us</h4>
                                <a href="mailto:info@marinatrader.com" class="text-gray-600 hover:text-blue-600 transition text-sm font-medium block">
                                    info@marinatrader.com
                                </a>
                                <a href="mailto:support@marinatrader.com" class="text-gray-600 hover:text-blue-600 transition text-sm block mt-1">
                                    support@marinatrader.com
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-2">Business Hours</h4>
                                <ul class="space-y-1.5 text-sm">
                                    <li class="flex justify-between gap-4">
                                        <span class="text-gray-600">Monday - Friday</span>
                                        <span class="font-semibold text-gray-900">9:00 AM - 6:00 PM</span>
                                    </li>
                                    <li class="flex justify-between gap-4">
                                        <span class="text-gray-600">Saturday</span>
                                        <span class="font-semibold text-gray-900">10:00 AM - 4:00 PM</span>
                                    </li>
                                    <li class="flex justify-between gap-4">
                                        <span class="text-gray-600">Sunday</span>
                                        <span class="font-semibold text-gray-900 text-red-600">Closed</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-6 lg:p-7 text-white shadow-xl shadow-blue-500/20">
                    <h4 class="font-bold text-lg mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Need Immediate Help?
                    </h4>
                    <p class="text-blue-100 text-sm leading-relaxed mb-5">
                        Our Live Chat agents are online right now. Get instant answers to your questions!
                    </p>
                    <button class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-white text-blue-600 font-bold rounded-xl hover:bg-gray-50 transition shadow-md">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        Start Live Chat
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-16 lg:pb-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden shadow-sm">
            <div class="w-full h-72 lg:h-80 bg-gradient-to-br from-blue-100 to-indigo-100 relative">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-white/80 backdrop-blur-sm flex items-center justify-center mb-4 shadow-lg">
                            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-xl text-gray-800 mb-1">Come Visit Our Showroom</h3>
                        <p class="text-gray-600">123 Auto Plaza Boulevard, Business District</p>
                    </div>
                </div>
                <div class="absolute bottom-4 left-4 sm:left-6 bg-white rounded-xl shadow-lg px-5 py-3 border border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Get Directions</p>
                            <p class="text-sm font-semibold text-blue-600">Open in Google Maps →</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
