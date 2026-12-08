@extends('layouts.app')

@section('title', 'Buyer Dashboard')

@section('content')
<div class="bg-gray-50 py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-6 lg:p-10 text-white shadow-xl mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full bg-white/10 -mr-48 -mt-48 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full bg-white/10 -ml-36 -mb-36 blur-3xl"></div>
            <div class="relative">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center text-3xl font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold mb-1">Welcome back, {{ Auth::user()->name }}! 👋</h1>
                            <p class="text-blue-100 text-lg">Ready to find your perfect car today?</p>
                        </div>
                    </div>
                    <a href="{{ url('/cars') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-white text-blue-600 font-bold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 self-start">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Browse Cars
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6 mt-8 lg:mt-10">
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 lg:p-5 border border-white/20">
                        <div class="text-3xl lg:text-4xl font-bold mb-1">{{ $ordersCount ?? 3 }}</div>
                        <div class="text-sm text-blue-100">Total Orders</div>
                    </div>
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 lg:p-5 border border-white/20">
                        <div class="text-3xl lg:text-4xl font-bold mb-1">{{ $activeOrders ?? 1 }}</div>
                        <div class="text-sm text-blue-100">Active Orders</div>
                    </div>
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 lg:p-5 border border-white/20">
                        <div class="text-3xl lg:text-4xl font-bold mb-1">{{ $completedOrders ?? 2 }}</div>
                        <div class="text-sm text-blue-100">Completed</div>
                    </div>
                    <div class="bg-white/15 backdrop-blur-sm rounded-2xl p-4 lg:p-5 border border-white/20">
                        <div class="text-3xl lg:text-4xl font-bold mb-1">${{ number_format($totalSpent ?? 45000) }}</div>
                        <div class="text-sm text-blue-100">Total Spent</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl lg:text-2xl font-bold text-gray-900 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            My Orders
                        </h2>
                        <select class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-600 focus:ring-2 focus:ring-blue-500 bg-gray-50">
                            <option>All Orders</option>
                            <option>Pending</option>
                            <option>Processing</option>
                            <option>Completed</option>
                        </select>
                    </div>

                    @php
                    $myOrders = $orders ?? [];
                    @endphp

                    <div class="space-y-4">
                        @if((is_countable($myOrders) ? count($myOrders) : 0) > 0)
                            @foreach($myOrders as $order)
                                @php
                                $orderCar = $order->car ?? null;
                                $orderSeller = $order->seller ?? new class { public $name = 'Auto Seller'; public $email = 'seller@example.com'; };
                               
                                @endphp
                                <div class="flex flex-col sm:flex-row gap-4 p-4 lg:p-5 rounded-2xl border border-gray-100 hover:border-gray-200 hover:shadow-md transition-all duration-300 bg-gray-50/50">
                                    <div class="w-full sm:w-40 h-32 rounded-xl overflow-hidden shrink-0 bg-gradient-to-br from-gray-100 to-gray-200">
                                        @if($orderCar && $orderCar->primaryImage)
                                            @php
                                                $imgUrl = str_starts_with($orderCar->primaryImage->image_path, 'http') ? $orderCar->primaryImage->image_path : asset('storage/' . $orderCar->primaryImage->image_path);
                                            @endphp
                                            <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <div class="min-w-0">
                                                <h3 class="font-bold text-lg text-gray-900 truncate">
                                                    {{ $orderCar ? $orderCar->year . ' ' . $orderCar->make . ' ' . $orderCar->model : 'Toyota Camry 2022' }}
                                                </h3>
                                                <p class="text-sm text-gray-500">Sold by <span class="font-medium text-gray-700">{{ $orderSeller->name }}</span></p>
                                            </div>
                                            @php
                                            $status = $order->status ?? 'pending';
                                            $statusClasses = [
                                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'shipped' => 'bg-purple-50 text-purple-700 border-purple-200',
                                                'completed' => 'bg-green-50 text-green-700 border-green-200',
                                                'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                            ];
                                            $statusClass = $statusClasses[$status] ?? $statusClasses['pending'];
                                            @endphp
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusClass }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-5 mt-4 pt-4 border-t border-gray-100">
                                            <div>
                                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Order Price</p>
                                                <p class="font-bold text-gray-900 text-lg">${{ number_format($order->price_at_purchase ?? 25000, 2) }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Offer Price</p>
                                                <p class="font-bold text-gray-900 text-lg">${{ number_format($order->offer ?? 25000, 2) }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Order ID</p>
                                                <p class="font-semibold text-gray-700">#ORD-{{ str_pad($order->id ?? 1, 6, '0', STR_PAD_LEFT) }}</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-2 mt-4">
                                            <a href="{{ url('/cars/' . ($orderCar->id ?? 1)) }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                                View Car
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                            <button class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                                                Contact Seller
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        {{--
                        @else
                            @for($i = 1; $i <= 3; $i++)
                                @php
                                $sampleCars = [
                                    ['year' => 2023, 'make' => 'Honda', 'model' => 'Civic EX', 'price' => 27500, 'seller' => 'Premium Auto Group'],
                                    ['year' => 2022, 'make' => 'Toyota', 'model' => 'Camry SE', 'price' => 28900, 'seller' => 'City Car Dealership'],
                                    ['year' => 2021, 'make' => 'BMW', 'model' => '330i', 'price' => 42500, 'seller' => 'Luxury Motors'],
                                ];
                                $sample = $sampleCars[$i - 1];
                                $statuses = ['completed', 'processing', 'pending'];
                                $status = $statuses[$i - 1];
                                $statusClasses = [
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'processing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'completed' => 'bg-green-50 text-green-700 border-green-200',
                                ];
                                @endphp
                                <div class="flex flex-col sm:flex-row gap-4 p-4 lg:p-5 rounded-2xl border border-gray-100 hover:border-gray-200 hover:shadow-md transition-all duration-300 bg-gray-50/50">
                                    <div class="w-full sm:w-40 h-32 rounded-xl overflow-hidden shrink-0 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                        <svg class="w-14 h-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <div class="min-w-0">
                                                <h3 class="font-bold text-lg text-gray-900 truncate">
                                                    {{ $sample['year'] }} {{ $sample['make'] }} {{ $sample['model'] }}
                                                </h3>
                                                <p class="text-sm text-gray-500">Sold by <span class="font-medium text-gray-700">{{ $sample['seller'] }}</span></p>
                                            </div>
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusClasses[$status] }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-5 mt-4 pt-4 border-t border-gray-100">
                                            <div>
                                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Order Price</p>
                                                <p class="font-bold text-gray-900 text-lg">${{ number_format($sample['price'], 2) }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Order ID</p>
                                                <p class="font-semibold text-gray-700">#ORD-{{ str_pad(1000 + $i, 6, '0', STR_PAD_LEFT) }}</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-2 mt-4">
                                            <a href="{{ url('/cars/' . $i) }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                                View Car
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </a>
                                            <button class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                                                Contact Seller
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        --}}
                        @endif
                    </div>
                </div>
            </div>

            <!-- <div class="space-y-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-7">
                    <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                        Quick Actions
                    </h3>
                    <div class="space-y-3">
                        <a href="{{ url('/cars') }}" class="flex items-center gap-3 p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition group">
                            <div class="w-10 h-10 rounded-lg bg-blue-600 text-white flex items-center justify-center group-hover:scale-110 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900">Search Cars</p>
                                <p class="text-xs text-gray-500">Browse all available listings</p>
                            </div>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition group">
                            <div class="w-10 h-10 rounded-lg bg-gray-600 text-white flex items-center justify-center group-hover:scale-110 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900">My Profile</p>
                                <p class="text-xs text-gray-500">Update account information</p>
                            </div>
                        </a>
                        <a href="{{ url('/favorites') }}" class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 hover:bg-rose-100 transition group">
                            <div class="w-10 h-10 rounded-lg bg-rose-500 text-white flex items-center justify-center group-hover:scale-110 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900">Favorites</p>
                                <p class="text-xs text-gray-500">Cars you've saved</p>
                            </div>
                        </a>
                        <a href="{{ url('/contact') }}" class="flex items-center gap-3 p-4 rounded-xl bg-amber-50 hover:bg-amber-100 transition group">
                            <div class="w-10 h-10 rounded-lg bg-amber-500 text-white flex items-center justify-center group-hover:scale-110 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900">Support</p>
                                <p class="text-xs text-gray-500">Get help from our team</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-lg shadow-green-500/20">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <h3 class="font-bold text-xl mb-2">Verified Buyer</h3>
                    <p class="text-green-100 text-sm leading-relaxed mb-5">
                        Your account has been verified. Enjoy priority customer support and exclusive buyer protection!
                    </p>
                    <div class="flex items-center gap-2 text-sm font-semibold text-white/90">
                        <span>Member since</span>
                        <span>{{ \Illuminate\Support\Carbon::parse(Auth::user()->created_at ?? now())->format('M Y') }}</span>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>
@endsection
