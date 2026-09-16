@extends('layouts.app')

@section('title', 'Seller Dashboard')

@section('content')
<div class="bg-gray-50 py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-amber-500 via-orange-500 to-rose-500 rounded-3xl p-6 lg:p-10 text-white shadow-xl mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white/10 -mr-48 -mt-48 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full bg-white/10 -ml-36 -mb-36 blur-3xl"></div>
            <div class="relative">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-3xl font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold mb-1">Hey {{ Auth::user()->name }}! 🚗</h1>
                            <p class="text-orange-100 text-lg">Ready to sell some cars today?</p>
                        </div>
                    </div>
                    <a href="{{ url('/cars/create') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-white text-orange-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 self-start">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        List New Car
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mt-8 lg:mt-10">
                    @php
                    $stats = [
                        ['label' => 'Total Listings', 'value' => $totalListings ?? 8, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2', 'color' => 'bg-white/20'],
                        ['label' => 'Active Listings', 'value' => $activeListings ?? 5, 'icon' => 'M5 13l4 4L19 7', 'color' => 'bg-white/20'],
                        ['label' => 'Total Views', 'value' => number_format($totalViews ?? 3420), 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z', 'color' => 'bg-white/20'],
                        ['label' => 'Total Inquiries', 'value' => $totalInquiries ?? 27, 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'color' => 'bg-white/20'],
                    ];
                    @endphp
                    @foreach($stats as $stat)
                        <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 lg:p-5 border border-white/20">
                            <div class="w-10 h-10 rounded-xl {{ $stat['color'] }} flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"></path></svg>
                            </div>
                            <div class="text-3xl lg:text-4xl font-bold mb-1">{{ $stat['value'] }}</div>
                            <div class="text-sm text-orange-100">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                            </svg>
                        </div>
                        My Listings
                    </h2>
                    <a href="{{ url('/cars/create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white font-semibold rounded-xl transition text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Add New
                    </a>
                </div>

                @php
                $myListings = $listings ?? [];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 lg:gap-6">
                    @if((is_countable($myListings) ? count($myListings) : 0) > 0)
                        @foreach($myListings as $car)
                            <x-car-card :car="$car" />
                        @endforeach
                    @else
                        @for($i = 1; $i <= 6; $i++)
                            @php
                            $sample = [
                                ['make' => 'Toyota', 'model' => 'Camry XSE', 'year' => 2023, 'price' => 32500, 'mileage' => 15000, 'fuel' => 'Hybrid', 'trans' => 'CVT', 'color' => 'Red', 'views' => 542, 'featured' => true, 'status' => 'available'],
                                ['make' => 'Honda', 'model' => 'CR-V Touring', 'year' => 2022, 'price' => 38900, 'mileage' => 28000, 'fuel' => 'Petrol', 'trans' => 'Automatic', 'color' => 'White', 'views' => 418, 'featured' => false, 'status' => 'available'],
                                ['make' => 'BMW', 'model' => 'X5 xDrive40i', 'year' => 2021, 'price' => 62000, 'mileage' => 42000, 'fuel' => 'Petrol', 'trans' => 'Automatic', 'color' => 'Black', 'views' => 673, 'featured' => true, 'status' => 'reserved'],
                                ['make' => 'Mercedes', 'model' => 'C300', 'year' => 2020, 'price' => 41500, 'mileage' => 55000, 'fuel' => 'Petrol', 'trans' => 'Automatic', 'color' => 'Silver', 'views' => 389, 'featured' => false, 'status' => 'available'],
                                ['make' => 'Ford', 'model' => 'F-150 Lariat', 'year' => 2022, 'price' => 54000, 'mileage' => 33000, 'fuel' => 'Petrol', 'trans' => 'Automatic', 'color' => 'Blue', 'views' => 591, 'featured' => true, 'status' => 'sold'],
                                ['make' => 'Tesla', 'model' => 'Model 3', 'year' => 2023, 'price' => 45000, 'mileage' => 8000, 'fuel' => 'Electric', 'trans' => 'Automatic', 'color' => 'White', 'views' => 812, 'featured' => true, 'status' => 'available'],
                            ][$i - 1];
                            $carSample = (object)$sample;
                            @endphp
                            <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 group overflow-hidden">
                                <div class="relative aspect-[4/3] bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden flex items-center justify-center">
                                    <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                                    </svg>
                                    @if($sample['featured'])
                                        <div class="absolute top-3 left-3">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500 text-white shadow-sm">⭐ Featured</span>
                                        </div>
                                    @endif
                                    @if($sample['status'] === 'available')
                                        <span class="absolute top-3 right-3 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-500 text-white">Available</span>
                                    @elseif($sample['status'] === 'sold')
                                        <span class="absolute top-3 right-3 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-500 text-white">Sold</span>
                                    @else
                                        <span class="absolute top-3 right-3 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500 text-white">{{ ucfirst($sample['status']) }}</span>
                                    @endif
                                </div>
                                <div class="p-5">
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <div>
                                            <h3 class="font-bold text-lg text-gray-900">{{ $sample['make'] }} {{ $sample['model'] }}</h3>
                                            <p class="text-sm text-gray-500">{{ $sample['year'] }}</p>
                                        </div>
                                        <p class="text-xl font-bold text-orange-600">${{ number_format($sample['price']) }}</p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-gray-100 text-sm text-gray-600">
                                        <div>{{ number_format($sample['mileage']) }} km</div>
                                        <div>{{ $sample['fuel'] }}</div>
                                        <div>{{ $sample['trans'] }}</div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            {{ $sample['views'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl lg:text-2xl font-bold text-gray-900 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        Received Inquiries
                    </h2>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-purple-50 text-purple-700">
                        {{ $newInquiries ?? 5 }} new
                    </span>
                </div>

                @php
                $inquiries = $inquiries ?? [];
                @endphp

                <div class="space-y-4">
                    @if((is_countable($inquiries) ? count($inquiries) : 0) > 0)
                        @foreach($inquiries as $inq)
                            <div class="border border-gray-100 rounded-2xl p-5 hover:border-purple-200 hover:bg-purple-50/30 transition cursor-pointer">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center text-white font-bold shrink-0">
                                        {{ strtoupper(substr($inq->buyer->name ?? 'B', 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-3 mb-2">
                                            <h4 class="font-semibold text-gray-900">{{ $inq->buyer->name ?? 'Interested Buyer' }}</h4>
                                            <span class="text-xs text-gray-400 shrink-0">2h ago</span>
                                        </div>
                                        <p class="text-sm text-gray-500 mb-2">Regarding: {{ $inq->car->make ?? 'Car' }} {{ $inq->car->model ?? 'Model' }}</p>
                                        <p class="text-sm text-gray-700 line-clamp-2">Hello, I'm very interested in this vehicle. Is it still available? Can I schedule a test drive this weekend? Also, is the price negotiable? Thanks!</p>
                                        <div class="flex gap-2 mt-4">
                                            <button class="px-4 py-2 text-sm font-semibold bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition">Reply</button>
                                            <button class="px-4 py-2 text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @for($i = 1; $i <= 4; $i++)
                            @php
                            $buyers = ['Sarah Johnson', 'Michael Chen', 'Emma Williams', 'David Park'];
                            $carsAbout = ['2023 Toyota Camry', '2022 Honda CR-V', '2021 BMW X5', '2023 Tesla Model 3'];
                            $messages = [
                                'Hi, is this car still available? I would like to come see it tomorrow. Also, is financing available? Thanks!',
                                'Very interested in this vehicle! Can you share more photos of the interior and recent service records? What is the lowest price you can do?',
                                'Hello! I have a few questions about this car. Has it been in any accidents? What is the remaining warranty coverage? I can pay cash.',
                                'Hey there! I love this car. Can we schedule a test drive for Saturday afternoon? Also, would you consider a trade-in? I have a 2019 Honda Accord.'
                            ];
                            @endphp
                            <div class="border border-gray-100 rounded-2xl p-5 hover:border-purple-200 hover:bg-purple-50/30 transition cursor-pointer">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center text-white font-bold shrink-0">
                                        {{ strtoupper(substr($buyers[$i - 1], 0, 1)) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-3 mb-2">
                                            <h4 class="font-semibold text-gray-900">{{ $buyers[$i - 1] }}</h4>
                                            <span class="text-xs text-gray-400 shrink-0">{{ $i * 2 }}h ago</span>
                                        </div>
                                        <p class="text-sm text-gray-500 mb-2">Regarding: {{ $carsAbout[$i - 1] }}</p>
                                        <p class="text-sm text-gray-700 line-clamp-2">{{ $messages[$i - 1] }}</p>
                                        <div class="flex gap-2 mt-4">
                                            <button class="px-4 py-2 text-sm font-semibold bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition">Reply</button>
                                            <button class="px-4 py-2 text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">View</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    @endif
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-7">
                    <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        Seller Benefits
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">No Listing Fees</p>
                                <p class="text-xs text-gray-500">List unlimited cars for free</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">Verified Buyers</p>
                                <p class="text-xs text-gray-500">Only serious inquiries reach you</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">Secure Payments</p>
                                <p class="text-xs text-gray-500">Protected transactions</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">Priority Support</p>
                                <p class="text-xs text-gray-500">Dedicated seller helpdesk</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl p-6 text-white shadow-lg shadow-blue-500/20">
                    <h3 class="font-bold text-xl mb-3">💡 Pro Seller Tip</h3>
                    <p class="text-blue-100 text-sm leading-relaxed mb-5">
                        Listings with <strong>high-quality photos</strong> and <strong>detailed descriptions</strong> sell up to <strong>3x faster</strong>. Add at least 8 photos from different angles!
                    </p>
                    <a href="{{ url('/cars/create') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-white text-blue-600 font-bold rounded-xl hover:bg-gray-50 transition w-full justify-center">
                        Optimize My Listings
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-7">
                    <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        Seller Rating
                    </h3>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="text-5xl font-bold text-gray-900">4.9</div>
                        <div>
                            <div class="flex items-center gap-0.5 mb-1">
                                @for($s = 1; $s <= 5; $s++)
                                    <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                @endfor
                            </div>
                            <p class="text-sm text-gray-500">{{ $sellerReviews ?? 42 }} reviews</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-16 text-gray-500">5 stars</span>
                            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-400 rounded-full" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-16 text-gray-500">4 stars</span>
                            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-400 rounded-full" style="width: 4%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-16 text-gray-500">3 stars</span>
                            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-400 rounded-full" style="width: 1%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
