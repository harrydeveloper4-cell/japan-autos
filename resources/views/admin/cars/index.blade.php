@extends('layouts.admin-app')

@section('content')
<div class="space-y-6" x-data="{ showModal: false, activeCar: {}, selectedImage: null }">
    <!-- Page Header & Create Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Cars Management</h1>
            <p class="text-sm text-slate-500 mt-1">Manage and monitor all vehicle listings submitted on the platform.</p>
        </div>
        <div>
            <a href="{{ route('admin.cars.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-indigo-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Car
            </a>
        </div>
    </div>

    <!-- Success Message Alert -->
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Cars Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table id="adminCarsTable" class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S#NO</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Car Details</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Seller</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Price & Year</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Specs</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($car as $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 h-12 w-16 bg-slate-100 rounded-lg overflow-hidden border border-slate-200">
                                        @if($item->primaryImage)
                                            <img src="{{ asset('storage/' . $item->primaryImage->image_path) }}" 
                                                 onerror="this.src='{{ $item->primaryImage->image_path }}'" 
                                                 alt="{{ $item->make }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-slate-400 text-xs">No Img</div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">{{ $item->make }} {{ $item->model }}</div>
                                        <div class="text-xs text-slate-500">ID: #{{ $item->id }} | Views: {{ $item->views }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900">{{ $item->seller->name ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-500">{{ $item->seller->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-slate-900">PKR {{ number_format($item->price, 2) }}</div>
                                <div class="text-xs text-slate-500">Year: {{ $item->year }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <div>{{ number_format($item->mileage) }} km</div>
                                <div class="text-xs text-slate-500">{{ $item->fuel_type }} • {{ $item->transmission }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->status == 'available')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Available</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">{{ ucfirst($item->status) }}</span>
                                @endif
                                @if($item->featured)
                                    <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700">Featured</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1.5">
                                <button type="button" 
                                    @click="
                                        activeCar = {{ json_encode($item->load(['images', 'primaryImage', 'seller'])) }}; 
                                        selectedImage = activeCar.primaryImage ? activeCar.primaryImage.image_path : (activeCar.images && activeCar.images.length > 0 ? activeCar.images[0].image_path : null);
                                        showModal = true;
                                    " 
                                    class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
                                    View
                                </button>

                                <a href="{{ route('admin.cars.edit', $item->id) }}" class="text-amber-600 hover:text-amber-900 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition inline-block">
                                    Edit
                                </a>

                                <form action="{{ route('admin.cars.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this car listing?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                No car listings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Complete Detail Popup Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div @click.away="showModal = false" class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden border border-slate-100 transform transition-all">
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <h3 class="text-lg font-bold" x-text="activeCar.make + ' ' + activeCar.model + ' (' + activeCar.year + ')'"></h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-100 rounded-xl overflow-hidden h-48 border border-slate-200 flex items-center justify-center">
                        <template x-if="selectedImage">
                            <img :src="selectedImage.startsWith('http') ? selectedImage : '/storage/' + selectedImage" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!selectedImage">
                            <span class="text-slate-400 text-sm">No Image Available</span>
                        </template>
                    </div>
                    <div class="space-y-2 text-sm text-slate-700">
                        <div><strong class="text-slate-900">Price:</strong> PKR <span x-text="Number(activeCar.price).toLocaleString()"></span></div>
                        <div><strong class="text-slate-900">Mileage:</strong> <span x-text="Number(activeCar.mileage).toLocaleString()"></span> km</div>
                        <div><strong class="text-slate-900">Fuel Type:</strong> <span x-text="activeCar.fuel_type"></span></div>
                        <div><strong class="text-slate-900">Transmission:</strong> <span x-text="activeCar.transmission"></span></div>
                        <div><strong class="text-slate-900">Color:</strong> <span x-text="activeCar.color || 'N/A'"></span></div>
                        <div><strong class="text-slate-900">Status:</strong> <span class="uppercase font-semibold text-xs px-2 py-0.5 rounded bg-slate-100" x-text="activeCar.status"></span></div>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Car Image Gallery</h4>
                    <template x-if="activeCar.images && activeCar.images.length > 0">
                        <div class="grid grid-cols-4 sm:grid-cols-5 gap-2">
                            <template x-for="img in activeCar.images" :key="img.id">
                                <div @click="selectedImage = img.image_path" 
                                     class="aspect-square rounded-lg overflow-hidden border-2 cursor-pointer bg-slate-100 transition"
                                     :class="selectedImage === img.image_path ? 'border-indigo-600 ring-2 ring-indigo-200' : 'border-slate-200 hover:border-slate-300'">
                                    <img :src="img.image_path.startsWith('http') ? img.image_path : '/storage/' + img.image_path" class="w-full h-full object-cover hover:scale-105 transition duration-200">
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!activeCar.images || activeCar.images.length === 0">
                        <p class="text-xs text-slate-500 italic bg-slate-50 p-3 rounded-lg border border-slate-200">No additional images uploaded.</p>
                    </template>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Seller Information</h4>
                    <div class="text-sm text-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div><strong class="text-slate-900">Name:</strong> <span x-text="activeCar.seller ? activeCar.seller.name : 'N/A'"></span></div>
                        <div><strong class="text-slate-900">Email:</strong> <span x-text="activeCar.seller ? activeCar.seller.email : 'N/A'"></span></div>
                        <div><strong class="text-slate-900">Phone:</strong> <span x-text="activeCar.seller ? activeCar.seller.phone : 'N/A'"></span></div>
                        <div><strong class="text-slate-900">Address:</strong> <span x-text="activeCar.seller ? activeCar.seller.address : 'N/A'"></span></div>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Description</h4>
                    <p class="text-sm text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200" x-text="activeCar.description || 'No description provided.'"></p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button @click="showModal = false" class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-900 transition">Close</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<!-- DataTables Tailwind CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.tailwindcss.min.css">
<style>
    /* Custom Modern Styling for DataTables Search, Length, and Pagination controls */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 1rem;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.5rem 0.85rem;
        background-color: #ffffff;
        font-size: 0.875rem;
        color: #1e293b;
        outline: none;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease-in-out;
        margin-left: 0.5rem;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.4rem 2.2rem 0.4rem 0.75rem;
        background-color: #ffffff;
        font-size: 0.875rem;
        color: #1e293b;
        outline: none;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    .dataTables_wrapper .dataTables_info {
        font-size: 0.875rem;
        color: #64748b;
        padding-top: 1rem;
    }
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 0.75rem;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #334155 !important;
        border-radius: 0.5rem !important;
        padding: 0.4rem 0.8rem !important;
        margin: 0 2px !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        transition: all 0.15s ease-in-out;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f1f5f9 !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: #ffffff !important;
        box-shadow: 0 1px 3px 0 rgba(79, 70, 229, 0.3);
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #cbd5e1 !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
    }
</style>
@endpush

@push('scripts')
<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.tailwindcss.min.js"></script>
<script>
    $(document).ready(function() {
        $('#adminCarsTable').DataTable({
            responsive: true,
            language: {
                search: "Search:",
                searchPlaceholder: "Search cars...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    previous: "Previous",
                    next: "Next"
                }
            },
            dom: '<"flex flex-col sm:flex-row justify-between items-center mb-4 gap-4"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4 gap-4"ip>'
        });
    });
</script>
@endpush
@endsection