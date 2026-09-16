@extends('layouts.app')

@section('title', 'Find Cars')

@section('content')
<div x-data="{ showFilters: false }">
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Browse All Cars</h1>
                    <p class="text-gray-600">
                        {{ $cars->total() ?? count($cars ?? []) }} vehicles found
                        @if(request()->hasAny(['make', 'model', 'price_range']))
                            <span class="text-blue-600 font-medium">(Filtered)</span>
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button @click="showFilters = !showFilters" class="lg:hidden inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filters
                    </button>
                    <div class="relative">
                        <select name="sort" class="pl-4 pr-10 py-2.5 bg-white border border-gray-300 rounded-lg font-medium text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none cursor-pointer">
                            <option value="featured">Sort: Featured</option>
                            <option value="price_low">Price: Low to High</option>
                            <option value="price_high">Price: High to Low</option>
                            <option value="year_new">Year: Newest First</option>
                            <option value="year_old">Year: Oldest First</option>
                            <option value="mileage_low">Mileage: Low to High</option>
                        </select>
                        <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex gap-8">
            <aside :class="showFilters ? 'fixed inset-0 z-40 bg-black/50 lg:bg-transparent lg:static' : 'hidden lg:block'" @click.self="showFilters = false">
                <div :class="showFilters ? 'w-80 max-w-full h-full overflow-y-auto bg-white lg:bg-transparent lg:w-72 xl:w-80 lg:shrink-0' : 'lg:w-72 xl:w-80 lg:shrink-0'" class="lg:sticky lg:top-24 h-fit">
                    <div class="p-6 lg:p-0">
                        <div class="flex items-center justify-between mb-6 lg:hidden">
                            <h2 class="text-xl font-bold text-gray-900">Filters</h2>
                            <button @click="showFilters = false" class="p-2 hover:bg-gray-100 rounded-lg transition">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <form action="{{ url('/cars') }}" method="GET" class="space-y-6 lg:space-y-8">
                            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    Car Makes
                                </h3>
                                <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
                                    @php
                                    $makes = ['Toyota', 'Honda', 'Ford', 'BMW', 'Mercedes', 'Audi', 'Nissan', 'Hyundai', 'Kia', 'Mazda', 'Volkswagen', 'Tesla'];
                                    $selectedMakes = request()->input('makes', []);
                                    if(!is_array($selectedMakes)) $selectedMakes = [];
                                    @endphp
                                    @foreach($makes as $make)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="makes[]" value="{{ $make }}" {{ in_array($make, $selectedMakes) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                                            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition">{{ $make }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Price Range
                                </h3>
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 mb-1">Min Price</label>
                                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 mb-1">Max Price</label>
                                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Any" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    @php
                                    $priceRanges = [
                                        ['0-10000', 'Under $10k'],
                                        ['10000-25000', '$10k-$25k'],
                                        ['25000-50000', '$25k-$50k'],
                                        ['50000-100000', '$50k-$100k'],
                                    ];
                                    @endphp
                                    @foreach($priceRanges as $range)
                                        <label class="text-xs px-3 py-2 border border-gray-200 rounded-lg text-center cursor-pointer hover:border-blue-400 hover:text-blue-600 transition {{ request('price_range') == $range[0] ? 'bg-blue-50 border-blue-500 text-blue-600 font-medium' : 'text-gray-600' }}">
                                            <input type="radio" name="price_range" value="{{ $range[0] }}" class="sr-only" {{ request('price_range') == $range[0] ? 'checked' : '' }}>
                                            {{ $range[1] }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Year
                                </h3>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
                                        <select name="year_from" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                            <option value="">Any</option>
                                            @for($y = 2024; $y >= 2000; $y--)
                                                <option value="{{ $y }}" {{ request('year_from') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
                                        <select name="year_to" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                            <option value="">Any</option>
                                            @for($y = 2024; $y >= 2000; $y--)
                                                <option value="{{ $y }}" {{ request('year_to') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    Mileage (km)
                                </h3>
                                <div class="space-y-3">
                                    @php
                                    $mileageOptions = [
                                        ['0-50000', '0 - 50,000 km'],
                                        ['50000-100000', '50k - 100k km'],
                                        ['100000-150000', '100k - 150k km'],
                                        ['150000-200000', '150k - 200k km'],
                                        ['200000+', '200k+ km'],
                                    ];
                                    @endphp
                                    @foreach($mileageOptions as $mileage)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="radio" name="mileage" value="{{ $mileage[0] }}" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer" {{ request('mileage') == $mileage[0] ? 'checked' : '' }}>
                                            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition">{{ $mileage[1] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                    </svg>
                                    Fuel Type
                                </h3>
                                <div class="space-y-3">
                                    @php
                                    $fuelTypes = ['Petrol', 'Diesel', 'Electric', 'Hybrid', 'CNG'];
                                    @endphp
                                    @foreach($fuelTypes as $fuel)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="fuel_types[]" value="{{ $fuel }}" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer" {{ is_array(request('fuel_types')) && in_array($fuel, request('fuel_types')) ? 'checked' : '' }}>
                                            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition">{{ $fuel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Transmission
                                </h3>
                                <div class="space-y-3">
                                    @php
                                    $transmissions = ['Automatic', 'Manual', 'CVT', 'Semi-Automatic'];
                                    @endphp
                                    @foreach($transmissions as $trans)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="transmissions[]" value="{{ $trans }}" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer" {{ is_array(request('transmissions')) && in_array($trans, request('transmissions')) ? 'checked' : '' }}>
                                            <span class="text-sm text-gray-700 group-hover:text-gray-900 transition">{{ $trans }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex gap-3 pt-2">
                                <button type="submit" class="flex-1 px-5 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-md shadow-blue-600/20">
                                    Apply Filters
                                </button>
                                <a href="{{ url('/cars') }}" type="button" class="px-5 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition">
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="flex-1 min-w-0">
                @php
                $carList = $cars ?? [];
                @endphp

                @if((is_countable($carList) ? count($carList) : 0) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($carList as $car)
                            <x-car-card :car="$car" />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        @if(method_exists($carList, 'links'))
                            {{ $carList->links() }}
                        @else
                            <nav class="flex items-center justify-between border-t border-gray-200 pt-6">
                                <div class="flex flex-1 flex justify-between sm:hidden">
                                    <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Previous</a>
                                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Next</a>
                                </div>
                                <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm text-gray-700">
                                            Showing <span class="font-medium">1</span> to <span class="font-medium">{{ is_countable($carList) ? count($carList) : 0 }}</span> results
                                        </p>
                                    </div>
                                    <div>
                                        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                            <a href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" /></svg>
                                            </a>
                                            <a href="#" aria-current="page" class="relative z-10 inline-flex items-center bg-blue-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">1</a>
                                            <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">2</a>
                                            <a href="#" class="relative hidden items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 md:inline-flex">3</a>
                                            <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" /></svg>
                                            </a>
                                        </nav>
                                    </div>
                                </div>
                            </nav>
                        @endif
                    </div>
                @else
                    <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
                        <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No cars found</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">
                            We couldn't find any cars matching your criteria. Try adjusting your filters or browse our complete collection.
                        </p>
                        <a href="{{ url('/cars') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                            Clear All Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
