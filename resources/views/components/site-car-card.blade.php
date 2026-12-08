@props(['car'])

@php
$primary = $car->primaryImage?->image_path;
$primaryUrl = $primary ? (str_starts_with($primary, 'http') ? $primary : asset('storage/' . $primary)) : null;

$statusMap = [
    'available' => ['label' => 'Available', 'class' => 'bg-emerald-500'],
    'sold' => ['label' => 'Sold', 'class' => 'bg-ink-500'],
    'pending' => ['label' => 'Reserved', 'class' => 'bg-amber-500'],
];
$status = $statusMap[$car->status ?? 'available'] ?? ['label' => ucfirst($car->status ?? 'Available'), 'class' => 'bg-brand-600'];

$specs = [
    ['icon' => 'fa-gauge-high', 'text' => number_format($car->mileage ?? 0) . ' km'],
    ['icon' => 'fa-gas-pump', 'text' => $car->fuel_type ?? 'Petrol'],
    ['icon' => 'fa-gears', 'text' => $car->transmission ?? 'Automatic'],
    ['icon' => 'fa-palette', 'text' => $car->color ?? '—'],
];
@endphp

<article class="group sbt-card overflow-hidden hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300 flex flex-col">
    <a href="{{ url('/cars/' . $car->id) }}" class="relative block aspect-[16/11] bg-ink-100 overflow-hidden">
        @if($primaryUrl)
            <img src="{{ $primaryUrl }}" alt="{{ $car->make }} {{ $car->model }}" loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-ink-100 to-ink-200">
                <i class="fa-solid fa-car-side text-5xl text-ink-300"></i>
            </div>
        @endif

        <div class="absolute inset-x-3 top-3 flex items-start justify-between gap-2">
            <div class="flex flex-col gap-2">
                @if($car->featured ?? false)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-accent-900 text-white text-[11px] font-black uppercase tracking-wide shadow">
                        <i class="fa-solid fa-star text-[9px]"></i> Featured
                    </span>
                @endif
            </div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md {{ $status['class'] }} text-white text-[11px] font-bold uppercase tracking-wide shadow">
                {{ $status['label'] }}
            </span>
        </div>
    </a>

    <div class="p-4 sm:p-5 flex flex-col flex-1">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h3 class="font-extrabold text-base sm:text-lg text-ink-900 leading-tight truncate group-hover:text-accent-900 transition">
                    {{ $car->make }} {{ $car->model }}
                </h3>
                <p class="text-xs font-semibold text-ink-500 mt-0.5">
                    <i class="fa-regular fa-calendar mr-1"></i>{{ $car->year ?? now()->year }}
                    @if(isset($car->seller) && $car->seller)
                        <span class="mx-1.5 text-ink-300">|</span>
                        <i class="fa-solid fa-circle-check text-emerald-500 mr-0.5"></i>Verified
                    @endif
                </p>
            </div>
            <div class="text-right shrink-0">
                <p class="price-tag text-xl sm:text-2xl leading-none">
                    <span class="text-sm align-top">$</span>{{ number_format($car->price ?? 0, 0) }}
                </p>
                <p class="text-[10px] font-semibold text-ink-400 uppercase tracking-wide mt-1">FOB Price</p>
            </div>
        </div>

        <ul class="grid grid-cols-2 gap-x-3 gap-y-2.5 mt-4 pt-4 border-t border-ink-100">
            @foreach($specs as $s)
                <li class="spec-item">
                    <i class="fa-solid {{ $s['icon'] }} text-ink-300 w-3.5 text-center"></i>
                    <span class="truncate">{{ $s['text'] }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-auto pt-4 flex items-center gap-2">
            <a href="{{ url('/cars/' . $car->id) }}"
               class="flex-1 inline-flex items-center justify-center gap-2 h-10 rounded-xl bg-accent-900 hover:bg-accent-800 text-white text-sm font-bold transition">
                View Details
            </a>
            <button type="button" aria-label="Save car"
                    class="w-10 h-10 rounded-xl border border-ink-200 text-ink-500 hover:text-accent-900 hover:border-accent-300 flex items-center justify-center transition">
                <i class="fa-regular fa-heart"></i>
            </button>
        </div>
    </div>
</article>
