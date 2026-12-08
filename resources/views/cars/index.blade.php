@extends('layouts.site')

@section('title', 'Inventory')

@section('content')
@php
    $makeList = (isset($makes) && count($makes)) ? $makes : collect([]);
    $fuelList = $fuelTypes ?? ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG', 'LPG'];
    $transList = $transmissions ?? ['Automatic', 'Manual', 'CVT', 'Semi-Automatic'];
    $selectedMakes = (array) request()->input('makes', []);
    $selectedFuels = (array) request()->input('fuel_types', []);
    $selectedTrans = (array) request()->input('transmissions', []);
    $hasFilters = request()->hasAny(['makes', 'make', 'model', 'price_range', 'min_price', 'max_price', 'year_from', 'year_to', 'mileage', 'fuel_types', 'transmissions']);
    $total = method_exists($cars ?? null, 'total') ? $cars->total() : (is_countable($cars ?? null) ? count($cars) : 0);
@endphp

<div x-data="{ showFilters: false }">

    <!-- Breadcrumb + heading -->
    <section class="bg-brand-950 text-white">
        <div class="site-wrap py-8 lg:py-10">
            <nav class="flex items-center gap-2 text-xs font-semibold text-ink-400 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <span class="text-white">Inventory</span>
            </nav>
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Browse all cars</h1>
                    <p class="text-ink-300 mt-2">
                        <span class="font-bold text-white">{{ number_format($total) }}</span> vehicles available
                        @if($hasFilters)
                            <span class="text-accent-400 font-semibold">· filtered results</span>
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button @click="showFilters = true"
                            class="lg:hidden inline-flex items-center gap-2 h-11 px-4 rounded-xl bg-white/10 ring-1 ring-white/20 text-white font-bold text-sm">
                        <i class="fa-solid fa-sliders"></i> Filters
                    </button>
                    <form method="GET" action="{{ url('/cars') }}" class="relative">
                        @foreach(request()->except(['sort', 'page']) as $key => $val)
                            @if(is_array($val))
                                @foreach($val as $item)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach
                        <select name="sort" onchange="this.form.submit()"
                                class="h-11 pl-4 pr-10 rounded-xl bg-white/10 ring-1 ring-white/20 text-white font-bold text-sm appearance-none cursor-pointer focus:ring-2 focus:ring-accent-500">
                            <option value="newest"    class="text-ink-900" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Sort: Newest</option>
                            <option value="featured"  class="text-ink-900" {{ request('sort') == 'featured' ? 'selected' : '' }}>Sort: Featured</option>
                            <option value="price_low" class="text-ink-900" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low → High</option>
                            <option value="price_high" class="text-ink-900" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High → Low</option>
                            <option value="year_new"  class="text-ink-900" {{ request('sort') == 'year_new' ? 'selected' : '' }}>Year: Newest</option>
                            <option value="mileage_low" class="text-ink-900" {{ request('sort') == 'mileage_low' ? 'selected' : '' }}>Mileage: Low → High</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-white/70 text-xs pointer-events-none"></i>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-14 bg-ink-50">
        <div class="site-wrap flex gap-8">

            <!-- Filters -->
            <aside :class="showFilters ? 'fixed inset-0 z-[70] bg-brand-950/60 lg:bg-transparent lg:static lg:z-auto' : 'hidden lg:block'"
                   @click.self="showFilters = false">
                <div :class="showFilters ? 'w-80 max-w-[86%] h-full overflow-y-auto bg-ink-50 lg:bg-transparent lg:w-72 xl:w-80 lg:shrink-0' : 'lg:w-72 xl:w-80 lg:shrink-0'"
                     class="lg:sticky lg:top-32 h-fit">
                    <div class="p-4 lg:p-0">
                        <div class="flex items-center justify-between mb-4 lg:hidden">
                            <h2 class="text-lg font-black text-ink-900">Filters</h2>
                            <button @click="showFilters = false" class="w-9 h-9 rounded-lg hover:bg-ink-100 text-ink-500"><i class="fa-solid fa-xmark"></i></button>
                        </div>

                        <form action="{{ url('/cars') }}" method="GET" class="space-y-4 lg:space-y-5">
                            @if(request('sort'))
                                <input type="hidden" name="sort" value="{{ request('sort') }}">
                            @endif

                            <div class="sbt-card p-5">
                                <h3 class="font-extrabold text-ink-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-solid fa-car text-accent-900"></i> Make
                                </h3>
                                <div class="space-y-2.5 max-h-60 overflow-y-auto scrollbar-thin pr-1">
                                    @foreach($makeList as $mk)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="makes[]" value="{{ $mk }}" {{ in_array($mk, $selectedMakes) ? 'checked' : '' }}
                                                   class="w-4 h-4 rounded text-accent-900 border-ink-300 focus:ring-accent-500 cursor-pointer">
                                            <span class="text-sm text-ink-600 group-hover:text-accent-900 transition">{{ $mk }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="sbt-card p-5">
                                <h3 class="font-extrabold text-ink-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-solid fa-tag text-accent-900"></i> Price Range (USD)
                                </h3>
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min"
                                           class="w-full px-3 py-2 rounded-lg border border-ink-200 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500">
                                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max"
                                           class="w-full px-3 py-2 rounded-lg border border-ink-200 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach([['0-10000', 'Under $10k'], ['10000-25000', '$10k – $25k'], ['25000-50000', '$25k – $50k'], ['50000-100000', '$50k – $100k'], ['100000+', '$100k+']] as $range)
                                        <label class="text-xs px-2 py-2 rounded-lg border text-center cursor-pointer transition {{ request('price_range') == $range[0] ? 'bg-accent-900 border-accent-900 text-white font-bold' : 'border-ink-200 text-ink-600 hover:border-accent-400 hover:text-accent-900' }}">
                                            <input type="radio" name="price_range" value="{{ $range[0] }}" class="sr-only" {{ request('price_range') == $range[0] ? 'checked' : '' }}>
                                            {{ $range[1] }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="sbt-card p-5">
                                <h3 class="font-extrabold text-ink-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-regular fa-calendar text-accent-900"></i> Year
                                </h3>
                                <div class="grid grid-cols-2 gap-3">
                                    <select name="year_from" class="w-full px-3 py-2 rounded-lg border border-ink-200 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500">
                                        <option value="">From</option>
                                        @for($y = date('Y') + 1; $y >= 2000; $y--)
                                            <option value="{{ $y }}" {{ request('year_from') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                    <select name="year_to" class="w-full px-3 py-2 rounded-lg border border-ink-200 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500">
                                        <option value="">To</option>
                                        @for($y = date('Y') + 1; $y >= 2000; $y--)
                                            <option value="{{ $y }}" {{ request('year_to') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <div class="sbt-card p-5">
                                <h3 class="font-extrabold text-ink-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-solid fa-gauge-high text-accent-900"></i> Mileage
                                </h3>
                                <div class="space-y-2.5">
                                    @foreach([['0-50000', '0 – 50,000 km'], ['50000-100000', '50k – 100k km'], ['100000-150000', '100k – 150k km'], ['150000-200000', '150k – 200k km'], ['200000+', '200k+ km']] as $m)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="radio" name="mileage" value="{{ $m[0] }}" {{ request('mileage') == $m[0] ? 'checked' : '' }}
                                                   class="w-4 h-4 text-accent-900 border-ink-300 focus:ring-accent-500 cursor-pointer">
                                            <span class="text-sm text-ink-600 group-hover:text-accent-900 transition">{{ $m[1] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="sbt-card p-5">
                                <h3 class="font-extrabold text-ink-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-solid fa-gas-pump text-accent-900"></i> Fuel Type
                                </h3>
                                <div class="space-y-2.5">
                                    @foreach($fuelList as $fuel)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="fuel_types[]" value="{{ $fuel }}" {{ in_array($fuel, $selectedFuels) ? 'checked' : '' }}
                                                   class="w-4 h-4 rounded text-accent-900 border-ink-300 focus:ring-accent-500 cursor-pointer">
                                            <span class="text-sm text-ink-600 group-hover:text-accent-900 transition">{{ $fuel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="sbt-card p-5">
                                <h3 class="font-extrabold text-ink-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wide">
                                    <i class="fa-solid fa-gears text-accent-900"></i> Transmission
                                </h3>
                                <div class="space-y-2.5">
                                    @foreach($transList as $trans)
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="transmissions[]" value="{{ $trans }}" {{ in_array($trans, $selectedTrans) ? 'checked' : '' }}
                                                   class="w-4 h-4 rounded text-accent-900 border-ink-300 focus:ring-accent-500 cursor-pointer">
                                            <span class="text-sm text-ink-600 group-hover:text-accent-900 transition">{{ $trans }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex gap-3 sticky bottom-0 bg-ink-50/95 backdrop-blur py-3 lg:static lg:bg-transparent lg:backdrop-blur-none">
                                <button type="submit" class="flex-1 h-12 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition">
                                    Apply Filters
                                </button>
                                <a href="{{ url('/cars') }}" class="h-12 px-5 inline-flex items-center rounded-xl bg-white border border-ink-200 text-ink-700 font-bold text-sm hover:bg-ink-50 transition">
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Results -->
            <div class="flex-1 min-w-0">
                @php $carList = $cars ?? []; @endphp

                @if((is_countable($carList) ? count($carList) : 0) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 lg:gap-6">
                        @foreach($carList as $car)
                            <x-site-car-card :car="$car" />
                        @endforeach
                    </div>

                    @if(method_exists($carList, 'links'))
                        <div class="mt-10">
                            {{ $carList->links() }}
                        </div>
                    @endif
                @else
                    <div class="sbt-card p-14 text-center">
                        <span class="icon-tile w-20 h-20 mx-auto mb-6 bg-ink-100 text-ink-400">
                            <i class="fa-solid fa-car-burst text-3xl"></i>
                        </span>
                        <h3 class="text-xl font-black text-ink-900 mb-2">No cars found</h3>
                        <p class="text-ink-500 mb-6 max-w-md mx-auto">
                            We couldn't find any cars matching your criteria. Try adjusting your filters or browse our full collection.
                        </p>
                        <a href="{{ url('/cars') }}" class="inline-flex items-center gap-2 h-12 px-6 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-bold transition">
                            <i class="fa-solid fa-rotate-left"></i> Clear all filters
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
