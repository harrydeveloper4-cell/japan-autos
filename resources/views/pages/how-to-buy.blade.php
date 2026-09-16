@extends('layouts.app')

@section('title', 'How to Buy')

@section('content')
<section class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold mb-6">
            Buying Process
        </span>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            How to Buy a Car
            <span class="text-blue-300">the Easy Way</span>
        </h1>
        <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
            Finding and buying your dream car is just 4 simple steps away. We've streamlined everything to make it fast, safe, and stress-free.
        </p>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative">
            <div class="hidden lg:block absolute top-24 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 z-0"></div>

            @php
            $steps = [
                [
                    'number' => 1,
                    'title' => 'Browse & Discover',
                    'desc' => 'Explore our vast inventory of thousands of quality vehicles. Use powerful filters to narrow down by make, model, price, year, mileage, features, and more. Save your favorites to compare later.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>',
                    'color' => 'from-blue-500 to-blue-600',
                    'shadow' => 'shadow-blue-500/30',
                    'bg' => 'bg-blue-50',
                    'text' => 'text-blue-600',
                    'border' => 'border-blue-100',
                    'tips' => ['Use advanced filters', 'Save favorite cars', 'Compare side-by-side']
                ],
                [
                    'number' => 2,
                    'title' => 'Connect with Seller',
                    'desc' => 'Once you find a car you love, contact the seller directly through our secure messaging system. Ask questions, request more photos, or schedule a viewing and test drive at a convenient time.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>',
                    'color' => 'from-indigo-500 to-indigo-600',
                    'shadow' => 'shadow-indigo-500/30',
                    'bg' => 'bg-indigo-50',
                    'text' => 'text-indigo-600',
                    'border' => 'border-indigo-100',
                    'tips' => ['Ask detailed questions', 'Request more photos', 'Schedule test drive']
                ],
                [
                    'number' => 3,
                    'title' => 'Inspect & Verify',
                    'desc' => 'Every car comes with a detailed inspection report. We recommend getting an independent mechanical inspection for complete peace of mind. Verify service history, ownership documents, and vehicle condition.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>',
                    'color' => 'from-emerald-500 to-emerald-600',
                    'shadow' => 'shadow-emerald-500/30',
                    'bg' => 'bg-emerald-50',
                    'text' => 'text-emerald-600',
                    'border' => 'border-emerald-100',
                    'tips' => ['Review inspection report', 'Check service records', 'Verify documentation']
                ],
                [
                    'number' => 4,
                    'title' => 'Secure Purchase',
                    'desc' => 'Complete your purchase confidently with our secure payment system. Funds are held in escrow until you confirm delivery. We handle all paperwork, title transfer, and registration support for a seamless handover.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>',
                    'color' => 'from-purple-500 to-purple-600',
                    'shadow' => 'shadow-purple-500/30',
                    'bg' => 'bg-purple-50',
                    'text' => 'text-purple-600',
                    'border' => 'border-purple-100',
                    'tips' => ['Escrow payment protection', 'Paperwork assistance', 'Post-purchase support']
                ],
            ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                @foreach($steps as $step)
                    <div class="relative z-10">
                        <div class="bg-white rounded-3xl border border-gray-100 p-6 lg:p-8 shadow-sm hover:shadow-xl transition-all duration-300">
                            <div class="flex items-start gap-5 mb-6">
                                <div class="w-16 h-16 shrink-0 rounded-2xl bg-gradient-to-br {{ $step['color'] }} flex items-center justify-center shadow-xl {{ $step['shadow'] }} relative">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        {!! $step['icon'] !!}
                                    </svg>
                                    <span class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-white text-gray-900 font-bold text-sm flex items-center justify-center shadow-md border-2 border-gray-100">
                                        {{ $step['number'] }}
                                    </span>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 pt-2">Step {{ $step['number'] }}: {{ $step['title'] }}</h3>
                            </div>

                            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                                {{ $step['desc'] }}
                            </p>

                            <div class="{{ $step['bg'] }} rounded-2xl p-5 border {{ $step['border'] }}">
                                <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 {{ $step['text'] }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z"></path>
                                    </svg>
                                    Quick Tips
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($step['tips'] as $tip)
                                        <li class="flex items-center gap-3 text-gray-700">
                                            <svg class="w-5 h-5 {{ $step['text'] }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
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
    </div>
</section>

<section class="py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-4">
                Why Choose Marina Trader
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Built for Your Peace of Mind
            </h2>
            <p class="text-lg text-gray-600">
                Every purchase comes with exclusive protections and benefits.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mb-6 shadow-lg shadow-green-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Buyer Protection</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Funds held securely in escrow until you confirm satisfaction with the vehicle delivery and condition.
                </p>
                <div class="flex items-center gap-2 text-sm font-semibold text-green-600">
                    <span>Up to $100,000 coverage</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-6 shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Guaranteed</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Every vehicle undergoes a rigorous 150-point inspection by certified mechanics before listing.
                </p>
                <div class="flex items-center gap-2 text-sm font-semibold text-blue-600">
                    <span>150-point certified inspection</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center mb-6 shadow-lg shadow-purple-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">24/7 Support</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Our dedicated customer success team is available around the clock to help with any questions.
                </p>
                <div class="flex items-center gap-2 text-sm font-semibold text-purple-600">
                    <span>Always here to help</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-20 bg-gradient-to-br from-blue-600 to-indigo-700 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white -mr-32 -mt-32 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 rounded-full bg-white -ml-32 -mb-32 blur-3xl"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6">
            Find Your Dream Car Today
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
            Start browsing thousands of quality vehicles now. Your perfect car is just a few clicks away.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/cars') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                Start Browsing
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
            <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all duration-300">
                Have Questions?
            </a>
        </div>
    </div>
</section>
@endsection
