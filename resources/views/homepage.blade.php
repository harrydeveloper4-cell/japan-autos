@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="text-center max-w-4xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-medium mb-6">
                <span class="flex h-2 w-2 rounded-full bg-green-400 animate-pulse"></span>
                Trusted by 10,000+ Happy Customers
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                Find Your Dream Car
                <span class="text-blue-300">Today</span>
            </h1>
            <p class="text-lg sm:text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
                Browse thousands of quality vehicles from trusted sellers. Transparent pricing, easy financing, and a seamless buying experience.
            </p>
        </div>

        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-8">
                <form action="{{ url('/cars') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Make</label>
                        <select name="make" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition">
                            <option value="">All Makes</option>
                            <option value="Toyota">Toyota</option>
                            <option value="Honda">Honda</option>
                            <option value="Ford">Ford</option>
                            <option value="BMW">BMW</option>
                            <option value="Mercedes">Mercedes</option>
                            <option value="Audi">Audi</option>
                            <option value="Nissan">Nissan</option>
                            <option value="Hyundai">Hyundai</option>
                            <option value="Kia">Kia</option>
                            <option value="Mazda">Mazda</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Model</label>
                        <select name="model" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition">
                            <option value="">All Models</option>
                            <option value="Camry">Camry</option>
                            <option value="Corolla">Corolla</option>
                            <option value="Civic">Civic</option>
                            <option value="Accord">Accord</option>
                            <option value="Mustang">Mustang</option>
                            <option value="F-150">F-150</option>
                            <option value="3 Series">3 Series</option>
                            <option value="C-Class">C-Class</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Price Range</label>
                        <select name="price_range" class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition">
                            <option value="">Any Price</option>
                            <option value="0-10000">Under $10,000</option>
                            <option value="10000-25000">$10,000 - $25,000</option>
                            <option value="25000-50000">$25,000 - $50,000</option>
                            <option value="50000-100000">$50,000 - $100,000</option>
                            <option value="100000+">$100,000+</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg shadow-blue-600/30 hover:shadow-blue-600/40 transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search Cars
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto text-center">
            <div>
                <div class="text-3xl sm:text-4xl font-bold text-white mb-1">10K+</div>
                <div class="text-sm text-blue-200">Listings Available</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-bold text-white mb-1">500+</div>
                <div class="text-sm text-blue-200">Verified Sellers</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-bold text-white mb-1">98%</div>
                <div class="text-sm text-blue-200">Satisfaction Rate</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-bold text-white mb-1">24/7</div>
                <div class="text-sm text-blue-200">Customer Support</div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-12">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-3">
                    Handpicked Selection
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">
                    Featured Cars
                </h2>
                <p class="text-gray-600 mt-2 max-w-xl">
                    Discover our carefully selected premium vehicles with the best value for money.
                </p>
            </div>
            <a href="{{ url('/cars') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-semibold group">
                View All Cars
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @php
            $featuredCars = $featuredCars ?? collect();
            @endphp

            @if($featuredCars && count($featuredCars) > 0)
                @foreach($featuredCars->take(6) as $car)
                    <x-car-card :car="$car" />
                @endforeach
            @else
                @for($i = 1; $i <= 6; $i++)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="relative aspect-[4/3] bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                            </svg>
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">Sample Car {{ $i }}</h3>
                                    <p class="text-sm text-gray-500">{{ 2018 + $i }}</p>
                                </div>
                                <div class="text-xl font-bold text-blue-600">${{ number_format(15000 + ($i * 7500)) }}</div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600">
                                <div>{{ number_format(20000 + ($i * 10000)) }} km</div>
                                <div>Petrol</div>
                                <div>Automatic</div>
                                <div>White</div>
                            </div>
                        </div>
                    </div>
                @endfor
            @endif
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-3">
                Why Choose Us
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                The Smartest Way to Buy & Sell Cars
            </h2>
            <p class="text-gray-600 text-lg">
                We make car trading simple, secure, and transparent — so you can drive with confidence.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-6 shadow-lg shadow-blue-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Verified Quality</h3>
                <p class="text-gray-600 leading-relaxed">
                    Every car undergoes a rigorous 150-point inspection by certified mechanics before listing.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center mb-6 shadow-lg shadow-green-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Transparent Pricing</h3>
                <p class="text-gray-600 leading-relaxed">
                    No hidden fees, no surprise costs. See exactly what you pay — honest pricing guaranteed.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center mb-6 shadow-lg shadow-purple-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Fast & Easy</h3>
                <p class="text-gray-600 leading-relaxed">
                    From browsing to buying in minutes. Our streamlined process gets you behind the wheel faster.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mb-6 shadow-lg shadow-amber-500/30">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">24/7 Support</h3>
                <p class="text-gray-600 leading-relaxed">
                    Our dedicated support team is always available to help you with any questions.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-sm font-semibold mb-3">
                Trusted Brands
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Popular Car Brands
            </h2>
            <p class="text-gray-600 text-lg">
                We carry vehicles from the most reputable manufacturers worldwide.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            @php
            $brands = [
                ['name' => 'Toyota', 'color' => 'from-red-500 to-red-600'],
                ['name' => 'Honda', 'color' => 'from-blue-500 to-blue-600'],
                ['name' => 'Ford', 'color' => 'from-blue-600 to-blue-800'],
                ['name' => 'BMW', 'color' => 'from-sky-500 to-sky-700'],
                ['name' => 'Mercedes', 'color' => 'from-gray-700 to-gray-900'],
                ['name' => 'Audi', 'color' => 'from-slate-600 to-slate-800'],
                ['name' => 'Nissan', 'color' => 'from-orange-500 to-orange-700'],
                ['name' => 'Hyundai', 'color' => 'from-blue-400 to-blue-600'],
                ['name' => 'Kia', 'color' => 'from-red-600 to-red-800'],
                ['name' => 'Mazda', 'color' => 'from-blue-700 to-indigo-800'],
                ['name' => 'Volkswagen', 'color' => 'from-sky-600 to-blue-800'],
                ['name' => 'Tesla', 'color' => 'from-red-500 to-rose-700'],
            ];
            @endphp

            @foreach($brands as $brand)
                <a href="{{ url('/cars?make=' . urlencode($brand['name'])) }}" class="group bg-gray-50 hover:bg-white border border-gray-100 hover:border-gray-200 rounded-2xl p-6 flex flex-col items-center justify-center transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br {{ $brand['color'] }} flex items-center justify-center mb-4 shadow-md group-hover:scale-110 transition-transform duration-300">
                        <span class="text-white font-bold text-xl">
                            {{ substr($brand['name'], 0, 1) }}
                        </span>
                    </div>
                    <span class="font-semibold text-gray-800 group-hover:text-blue-600 transition">{{ $brand['name'] }}</span>
                </a>
            @endforeach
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
            Ready to List Your Car?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
            Get the best value for your vehicle. List your car in minutes and reach thousands of potential buyers today.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/cars/create') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                Sell Your Car Now
            </a>
            <a href="{{ url('/how-to-buy') }}" class="inline-flex items-center justify-center px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all duration-300">
                Learn More
            </a>
        </div>
    </div>
</section>
@endsection
