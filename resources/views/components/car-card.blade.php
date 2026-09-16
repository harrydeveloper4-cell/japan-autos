@props(['car'])

@php
$primaryImage = $car->primaryImage?->image_path;
$primaryImageUrl = $primaryImage ? (str_starts_with($primaryImage, 'http') ? $primaryImage : asset('storage/' . $primaryImage)) : null;

$statusBadge = match($car->status ?? 'available') {
    'available' => ['class' => 'badge-green', 'label' => 'Available', 'icon' => '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>'],
    'sold' => ['class' => 'badge-red', 'label' => 'Sold', 'icon' => ''],
    'pending' => ['class' => 'badge-amber', 'label' => 'Pending', 'icon' => '<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>'],
    default => ['class' => 'badge-ink', 'label' => ucfirst($car->status ?? 'Available'), 'icon' => ''],
};
$statusBadgeHtml = '<span class="badge ' . $statusBadge['class'] . '">' . $statusBadge['icon'] . ' ' . e($statusBadge['label']) . '</span>';

$specs = [
    ['icon' => '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>', 'text' => number_format($car->mileage ?? 0) . ' km'],
    ['icon' => '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.23-5.23m0 0A7.5 7.5 0 105.23 5.23a7.5 7.5 0 0010.5 10.54z"/></svg>', 'text' => $car->fuel_type ?? 'Petrol'],
    ['icon' => '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M1 12h2m18 0h2"/></svg>', 'text' => $car->transmission ?? 'Automatic'],
    ['icon' => '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>', 'text' => $car->color ?? 'White'],
];
@endphp

<article class="card card-hover group relative overflow-hidden animate-fade-in-up">
    <a href="{{ url('/cars/' . ($car->id)) }}" class="block focus:outline-none">
        <div class="relative aspect-[16/10] bg-gradient-to-br from-ink-100 to-ink-200 overflow-hidden">
            @if($primaryImageUrl)
                <img
                    src="{{ $primaryImageUrl }}"
                    alt="{{ e(($car->make ?? '') . ' ' . ($car->model ?? '')) }}"
                    loading="lazy"
                    class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110"
                >
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-20 h-20 text-ink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"></path></svg>
                </div>
            @endif

            <div class="absolute inset-x-3 top-3 flex items-start justify-between gap-2 z-10">
                <div class="flex flex-wrap items-center gap-2">
                    @if($car->featured ?? false)
                        <span class="badge badge-accent shadow-sm">
                            <svg class="w-3 h-3 -ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" clip-rule="evenodd"/></svg>
                            Featured
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    {!! $statusBadgeHtml !!}
                </div>
            </div>

            <div class="absolute inset-x-0 bottom-0 translate-y-full group-hover:translate-y-0 transition-transform duration-300 p-3 bg-gradient-to-t from-ink-950/80 via-ink-950/40 to-transparent">
                <div class="flex gap-2 justify-end">
                    <button type="button" title="Save" onclick="event.preventDefault();" class="w-9 h-9 rounded-full bg-white/90 backdrop-blur text-ink-700 hover:text-accent-600 flex items-center justify-center shadow-lg hover:scale-105 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </button>
                    <button type="button" title="Compare" onclick="event.preventDefault();" class="w-9 h-9 rounded-full bg-white/90 backdrop-blur text-ink-700 hover:text-brand-600 flex items-center justify-center shadow-lg hover:scale-105 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-extrabold text-lg sm:text-xl tracking-tight text-ink-900 line-clamp-1 group-hover:text-brand-700 transition">
                            {{ $car->make }} {{ $car->model }}
                        </h3>
                    </div>
                    <div class="flex items-center gap-2 text-ink-500 text-sm">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                            {{ $car->year ?? now()->year }}
                        </span>
                        @if(isset($car->seller) && $car->seller)
                            <span class="w-1 h-1 rounded-full bg-ink-300"></span>
                            <span class="truncate inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Verified Seller
                            </span>
                        @endif
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-xs text-ink-500 line-through decoration-2 decoration-red-300/60 opacity-70 hidden sm:block" style="font-size:10px;">
                        @php $old = (float)($car->price ?? 0) * 1.05; @endphp
                        ${{ number_format($old, 0) }}
                    </div>
                    <div class="text-2xl font-extrabold tracking-tight gradient-text">
                        ${{ number_format($car->price ?? 0, 0) }}
                    </div>
                </div>
            </div>

            <ul class="grid grid-cols-2 gap-x-3 gap-y-2.5 pt-4 border-t border-ink-100">
                @foreach($specs as $s)
                    <li class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-600 min-w-0">
                        <span class="text-ink-400">{!! $s['icon'] !!}</span>
                        <span class="truncate">{{ $s['text'] }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-5 pt-4 border-t border-ink-100 flex items-center justify-between gap-2">
                @if(isset($car->views))
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        {{ $car->views }} views
                    </div>
                @else
                    <span></span>
                @endif
                <span class="group/btn inline-flex items-center gap-1.5 text-sm font-bold text-brand-700 group-hover:gap-2 group-hover/btn:translate-x-0.5 transition-all">
                    View Details
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </div>
    </a>
</article>