@extends('layouts.site')

@section('title', ($car->make ?? 'Car') . ' ' . ($car->model ?? 'Details'))

@section('content')
@php
    $images = $car->images ?? collect();
    $primary = $car->primaryImage->image_path ?? null;
    $primaryUrl = $primary ? (str_starts_with($primary, 'http') ? $primary : asset('storage/' . $primary)) : null;

    $statusMap = [
        'available' => ['label' => 'Available', 'class' => 'bg-emerald-500'],
        'sold' => ['label' => 'Sold', 'class' => 'bg-ink-500'],
        'pending' => ['label' => 'Reserved', 'class' => 'bg-amber-500'],
    ];
    $status = $statusMap[$car->status ?? 'available'] ?? ['label' => ucfirst($car->status ?? 'Available'), 'class' => 'bg-brand-600'];

    $specItems = [
        ['label' => 'Year', 'value' => $car->year ?? 'N/A', 'icon' => 'fa-calendar'],
        ['label' => 'Mileage', 'value' => number_format($car->mileage ?? 0) . ' km', 'icon' => 'fa-gauge-high'],
        ['label' => 'Fuel Type', 'value' => $car->fuel_type ?? 'N/A', 'icon' => 'fa-gas-pump'],
        ['label' => 'Transmission', 'value' => $car->transmission ?? 'N/A', 'icon' => 'fa-gears'],
        ['label' => 'Color', 'value' => $car->color ?? 'N/A', 'icon' => 'fa-palette'],
        ['label' => 'Make', 'value' => $car->make ?? 'N/A', 'icon' => 'fa-car-side'],
    ];
@endphp

<div x-data="{ openInquiryModal: false }">

    <!-- Breadcrumb -->
    <section class="bg-brand-950 text-white">
        <div class="site-wrap py-6 lg:py-8">
            <nav class="flex items-center gap-2 text-xs font-semibold text-ink-400">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <a href="{{ route('cars.index') }}" class="hover:text-white transition">Inventory</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <span class="text-white truncate">{{ $car->make ?? 'Make' }} {{ $car->model ?? 'Model' }}</span>
            </nav>
        </div>
    </section>

    <section class="py-8 lg:py-12 bg-ink-50">
        <div class="site-wrap grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-6">
                <!-- Gallery -->
                <div class="sbt-card overflow-hidden">
                    <div class="aspect-[16/10] bg-ink-100 overflow-hidden relative">
                        @if($primaryUrl)
                            <img id="mainImage" src="{{ $primaryUrl }}" alt="{{ $car->make }} {{ $car->model }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-ink-100 to-ink-200">
                                <i class="fa-solid fa-car-side text-7xl text-ink-300"></i>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                            @if($car->featured ?? false)
                                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-accent-900 text-white text-xs font-black uppercase tracking-wide shadow">
                                    <i class="fa-solid fa-star text-[10px]"></i> Featured
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md {{ $status['class'] }} text-white text-xs font-bold uppercase tracking-wide shadow">
                                {{ $status['label'] }}
                            </span>
                        </div>
                    </div>

                    @if($images && count($images) > 0)
                    <div class="p-4 border-t border-ink-100">
                        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3">
                            @foreach($images as $index => $image)
                                @php $imgUrl = str_starts_with($image->image_path, 'http') ? $image->image_path : asset('storage/' . $image->image_path); @endphp
                                <button type="button" onclick="document.getElementById('mainImage').src = '{{ $imgUrl }}'"
                                        class="aspect-square rounded-lg overflow-hidden border-2 border-ink-200 hover:border-accent-500 focus:border-accent-500 transition bg-ink-50 focus:outline-none">
                                    <img src="{{ $imgUrl }}" alt="Image {{ $index + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Title + price -->
                <div class="sbt-card p-6 lg:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-6 border-b border-ink-100">
                        <div class="min-w-0">
                            <h1 class="text-2xl sm:text-3xl font-black text-ink-900 leading-tight">
                                {{ $car->year ?? 2023 }} {{ $car->make ?? 'Make' }} {{ $car->model ?? 'Model' }}
                            </h1>
                            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium text-ink-500 mt-3">
                                <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-eye text-ink-400"></i> {{ number_format($car->views ?? 0) }} views</span>
                                <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-clock text-ink-400"></i> Listed recently</span>
                                <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-ink-400"></i> Ready for export</span>
                            </div>
                        </div>
                        <div class="text-left sm:text-right shrink-0">
                            <p class="price-tag text-4xl leading-none"><span class="text-xl align-top">$</span>{{ number_format($car->price ?? 0, 0) }}</p>
                            <p class="text-xs font-bold uppercase tracking-wide text-ink-400 mt-2">FOB Price · or best offer</p>
                        </div>
                    </div>

                    <!-- Specs -->
                    <h2 class="text-lg font-black text-ink-900 mt-6 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-accent-900"></i> Vehicle Specifications
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 mb-8">
                        @foreach($specItems as $spec)
                            <div class="bg-ink-50 border border-ink-100 rounded-xl p-4 flex items-center gap-4">
                                <span class="icon-tile w-11 h-11 bg-white ring-1 ring-ink-200 text-accent-900">
                                    <i class="fa-solid {{ $spec['icon'] }}"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-ink-400">{{ $spec['label'] }}</p>
                                    <p class="font-extrabold text-ink-900 truncate">{{ $spec['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Description -->
                    <h2 class="text-lg font-black text-ink-900 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-align-left text-accent-900"></i> Description
                    </h2>
                    <p class="text-ink-600 leading-relaxed whitespace-pre-line">
                        {{ $car->description ?? 'This is a beautiful car in excellent condition. Well maintained with regular servicing up to date. Features include modern infotainment system, comfortable seats, advanced safety features, and great fuel efficiency. Perfect for both city driving and long trips. Contact the seller for more details or to schedule a test drive.' }}
                    </p>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <div class="sbt-card p-6 lg:sticky lg:top-32">
                    @php
                    $seller = $car->seller ?? new class { public $name = 'John Seller'; public $email = 'seller@example.com'; public $phone = '+1 (555) 123-4567'; public function isSeller() { return true; } };
                    @endphp
                    <h3 class="font-black text-lg text-ink-900 mb-5">Seller Information</h3>
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-ink-100">
                        <div class="w-14 h-14 rounded-xl bg-brand-950 text-white flex items-center justify-center font-black text-xl shrink-0">
                            {{ strtoupper(substr($seller->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-extrabold text-ink-900 truncate">{{ $seller->name }}</p>
                            @if($seller->isSeller())
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20 mt-1.5">
                                    <i class="fa-solid fa-circle-check text-[10px]"></i> Verified Seller
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-4 mb-6">
                        <a href="mailto:{{ $seller->email }}" class="flex items-center gap-3 text-sm font-medium text-ink-700 hover:text-accent-900 transition">
                            <span class="icon-tile w-10 h-10 bg-ink-100 text-ink-500"><i class="fa-solid fa-envelope"></i></span>
                            <span class="truncate">{{ $seller->email }}</span>
                        </a>
                        <a href="tel:{{ $seller->phone }}" class="flex items-center gap-3 text-sm font-medium text-ink-700 hover:text-accent-900 transition">
                            <span class="icon-tile w-10 h-10 bg-ink-100 text-ink-500"><i class="fa-solid fa-phone"></i></span>
                            <span>{{ $seller->phone }}</span>
                        </a>
                    </div>

                    <!-- Main inquiry form -->
                    <form id="inquiryForm" method="POST" action="{{ route('buyer.orders.store') }}" class="w-full">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id ?? 1 }}">
                        <input type="hidden" name="seller_id" value="{{ $car->user_id ?? 1 }}">
                        <input type="hidden" name="price_at_purchase" value="{{ $car->price ?? 0 }}">

                        {{-- Hidden inputs filled from the modal --}}
                        <input type="hidden" name="number" id="modal_number">
                        <input type="hidden" name="offer" id="modal_offer">
                        <input type="hidden" name="message" id="modal_message">

                        <button type="button" @click="openInquiryModal = true"
                                class="w-full h-14 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-extrabold uppercase tracking-wide text-sm transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> Send Inquiry
                        </button>
                    </form>
                </div>

                <div class="cta-band p-6">
                    <div class="relative flex items-start gap-4">
                        <span class="icon-tile w-12 h-12 bg-white/10 ring-1 ring-white/20 text-accent-400 shrink-0">
                            <i class="fa-solid fa-shield-halved text-lg"></i>
                        </span>
                        <div>
                            <h4 class="font-black text-white mb-1">Secure Transaction</h4>
                            <p class="text-sm text-ink-200 leading-relaxed">
                                Your purchase is protected by our secure payment system and buyer guarantee program.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Inquiry modal -->
    <div x-show="openInquiryModal" x-cloak class="fixed inset-0 z-[80] overflow-y-auto bg-brand-950/70 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative" @click.away="openInquiryModal = false">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-black text-ink-900">Send Car Inquiry</h3>
                <button type="button" @click="openInquiryModal = false" class="w-9 h-9 rounded-lg hover:bg-ink-100 text-ink-500 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Phone Number</label>
                    <input type="text" id="popup_number" placeholder="+1 (555) 000-0000"
                           class="w-full rounded-xl border border-ink-200 px-4 py-2.5 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Offer Amount ($)</label>
                    <input type="number" id="popup_offer" value="{{ $car->price ?? 0 }}"
                           class="w-full rounded-xl border border-ink-200 px-4 py-2.5 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wide text-ink-700 mb-2">Message</label>
                    <textarea id="popup_message" rows="4" placeholder="I am interested in this car..."
                              class="w-full rounded-xl border border-ink-200 px-4 py-2.5 text-sm text-ink-900 focus:border-accent-500 focus:ring-1 focus:ring-accent-500"></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="openInquiryModal = false"
                            class="flex-1 h-12 rounded-xl border border-ink-200 text-ink-700 font-bold hover:bg-ink-50 transition">Cancel</button>
                    <button type="button" onclick="submitInquiryForm()"
                            class="flex-1 h-12 rounded-xl bg-accent-900 hover:bg-accent-800 text-white font-bold transition shadow-md">Submit Inquiry</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function submitInquiryForm() {
    // Copy the popup fields into the main form's hidden inputs, then submit.
    document.getElementById('modal_number').value = document.getElementById('popup_number').value;
    document.getElementById('modal_offer').value = document.getElementById('popup_offer').value;
    document.getElementById('modal_message').value = document.getElementById('popup_message').value;

    document.getElementById('inquiryForm').submit();
}
</script>
@endsection
