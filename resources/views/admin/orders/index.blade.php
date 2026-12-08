@extends('layouts.admin-app')

@section('content')
<div class="space-y-6" x-data="{ showModal: false, showApproveModal: false, activeOrder: {}, selectedImage: null, approvalFormAction: '', finalAmount: '' }">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Orders Management</h1>
            <p class="text-sm text-slate-500 mt-1">Manage and review vehicle purchase orders and inquiries.</p>
        </div>
    </div>

    <!-- Success Message Alert -->
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <!-- Orders Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table id="adminOrdersTable" class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S#NO</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Car Details</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Buyer</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Purchase Price</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Offer Price</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <!-- Order ID -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900"> {{ $loop->iteration }}</div>
                            </td>
                            <!-- Car Details -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 h-12 w-16 bg-slate-100 rounded-lg overflow-hidden border border-slate-200">
                                        @if($order->car && $order->car->primaryImage)
                                            <img src="{{ asset('storage/' . $order->car->primaryImage->image_path) }}" 
                                                 onerror="this.src='{{ $order->car->primaryImage->image_path }}'" 
                                                 alt="{{ $order->car->make ?? 'Car' }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-slate-400 text-xs">No Img</div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">
                                            {{ $order->car->make ?? 'Unknown' }} {{ $order->car->model ?? '' }}
                                        </div>
                                        <div class="text-xs text-slate-500">Order ID: #{{ $order->id }} | Car ID: #{{ $order->car_id }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Buyer Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900">{{ $order->buyer->name ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-500">{{ $order->buyer->email ?? '' }}</div>
                            </td>

                            <!-- Price & Date -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-slate-900">PKR {{ number_format($order->price_at_purchase, 2) }}</div>
                                <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-slate-900">PKR {{ number_format($order->offer, 2) }}</div>
                                <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y') }}</div>
                            </td>

                            <!-- Status Badge & Update Form -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between" x-data="{ selectedStatus: '{{ $order->status }}' }">
                                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="flex items-center gap-2"
                                          @submit.prevent="
                                              if (selectedStatus === 'approved') {
                                                  approvalFormAction = '{{ route('admin.orders.update-status', $order->id) }}';
                                                  finalAmount = '{{ $order->price_at_purchase }}';
                                                  showApproveModal = true;
                                              } else {
                                                  $el.submit();
                                              }
                                          ">
                                        @csrf
                                        @method('PATCH')
                                        
                                        <select name="status" x-model="selectedStatus" class="text-sm border border-slate-300 rounded-lg pl-3 pr-8 py-1.5 bg-white focus:ring-2 focus:ring-indigo-500 outline-none w-36">
                                            <option value="pending" disabled>Pending</option>
                                            <option value="approved">Approved</option>
                                            <option value="rejected">Rejected</option>
                                        </select>

                                        <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                                            Update Status
                                        </button>
                                    </form>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1.5">
                                <button type="button" 
                                    @click="
                                        activeOrder = {{ json_encode($order->load(['car.primaryImage', 'buyer', 'seller'])) }}; 
                                        selectedImage = (activeOrder.car && activeOrder.car.primaryImage) ? activeOrder.car.primaryImage.image_path : null;
                                        showModal = true;
                                    " 
                                    class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">
                                    View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                No orders found.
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
                <h3 class="text-lg font-bold">Order Details (#<span x-text="activeOrder.id"></span>)</h3>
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
                        <div><strong class="text-slate-900">Car:</strong> <span x-text="activeOrder.car ? activeOrder.car.make + ' ' + activeOrder.car.model : 'N/A'"></span></div>
                        <div><strong class="text-slate-900">Purchase Price:</strong> PKR <span x-text="activeOrder.price_at_purchase ? Number(activeOrder.price_at_purchase).toLocaleString() : '0'"></span></div>
                        <div><strong class="text-slate-900">Status:</strong> <span class="uppercase font-semibold text-xs px-2 py-0.5 rounded bg-slate-100" x-text="activeOrder.status"></span></div>
                        <div><strong class="text-slate-900">Date:</strong> <span x-text="activeOrder.created_at"></span></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Buyer Information</h4>
                        <div class="text-sm text-slate-800 space-y-1">
                            <div><strong class="text-slate-900">Name:</strong> <span x-text="activeOrder.buyer ? activeOrder.buyer.name : 'N/A'"></span></div>
                            <div><strong class="text-slate-900">Email:</strong> <span x-text="activeOrder.buyer ? activeOrder.buyer.email : 'N/A'"></span></div>
                            <div><strong class="text-slate-900">Phone:</strong> <span x-text="activeOrder.buyer ? activeOrder.buyer.phone : 'N/A'"></span></div>
                        </div>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Seller Information</h4>
                        <div class="text-sm text-slate-800 space-y-1">
                            <div><strong class="text-slate-900">Name:</strong> <span x-text="activeOrder.seller ? activeOrder.seller.name : 'N/A'"></span></div>
                            <div><strong class="text-slate-900">Email:</strong> <span x-text="activeOrder.seller ? activeOrder.seller.email : 'N/A'"></span></div>
                            <div><strong class="text-slate-900">Phone:</strong> <span x-text="activeOrder.seller ? activeOrder.seller.phone : 'N/A'"></span></div>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Buyer Message</h4>
                    <p class="text-sm text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200" x-text="activeOrder.message || 'No message provided.'"></p>
                </div>
            </div>

            <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button @click="showModal = false" class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-900 transition">Close</button>
            </div>
        </div>
    </div>

    <!-- Final Amount Prompt Modal for Approval -->
    <div x-show="showApproveModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;">
        <div @click.away="showApproveModal = false" class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100">
            <div class="px-6 py-4 bg-indigo-600 text-white flex items-center justify-between">
                <h3 class="text-lg font-bold">Approve Order & Set Final Amount</h3>
                <button @click="showApproveModal = false" class="text-indigo-200 hover:text-white text-xl font-bold">&times;</button>
            </div>

            <form :action="approvalFormAction" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="approved">

                <div class="p-6 space-y-4">
                    <p class="text-sm text-slate-600">Please enter the final agreed purchase amount for this vehicle before marking it as approved and sold.</p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Final Amount (PKR)</label>
                        <input type="number" step="0.01" name="final_amount" x-model="finalAmount" required class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" @click="showApproveModal = false" class="px-4 py-2 bg-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-300 transition">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Confirm Approval</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<!-- DataTables Tailwind CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.tailwindcss.min.css">
<style>
    .dataTables_wrapper .dataTables_filter { margin-bottom: 1rem; }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #cbd5e1;
        border-radius: 0.5rem;
        padding: 0.5rem 0.85rem;
        background-color: #ffffff;
        font-size: 0.875rem;
        color: #1e293b;
        outline: none;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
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
        $('#adminOrdersTable').DataTable({
            responsive: true,
            language: {
                search: "Search:",
                searchPlaceholder: "Search orders...",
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