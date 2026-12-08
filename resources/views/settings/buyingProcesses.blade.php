@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Manage Buying Processes</h1>

    <div class="flex justify-end mb-4">
        <button id="createBuyingProcessBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm">Create New Buying Process Step</button>
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="buyingProcessesTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Icon / Title</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Message & Tips</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($buyingProcesses as $buyingProcess)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $buyingProcess->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-800">
                            <div class="font-bold flex items-center gap-2">
                                <i class="{{ $buyingProcess->icon }} text-indigo-600"></i>
                                {{ $buyingProcess->title }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xs truncate">
                            <div>{{ Str::limit($buyingProcess->message, 50) }}</div>
                            <div class="text-xs text-slate-400">Tips: {{ $buyingProcess->tips ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="editBuyingProcessBtn text-indigo-600 hover:text-indigo-900 mr-3 font-semibold" data-id="{{ $buyingProcess->id }}">Edit</button>
                            <button class="deleteBuyingProcessBtn text-red-600 hover:text-red-900 font-semibold" data-id="{{ $buyingProcess->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Create/Edit Buying Process Modal (Dark Theme Matching) --}}
<div id="buyingProcessModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative mx-auto p-6 border border-zinc-800 w-full max-w-md shadow-2xl rounded-2xl bg-zinc-900 text-white">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-800 mb-4">
            <h3 class="text-lg font-bold text-white" id="modalTitle">Create Buying Process Step</h3>
            <button id="closeModalIcon" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        
        <form id="buyingProcessForm" class="space-y-4">
            <input type="hidden" id="buyingProcessId" name="id">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="buyingProcessTitle" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Title:</label>
                    <input type="text" id="buyingProcessTitle" name="title" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label for="buyingProcessIcon" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Icon Class:</label>
                    <input type="text" id="buyingProcessIcon" name="icon" required placeholder="fas fa-car" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div>
                <label for="buyingProcessMessage" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Message:</label>
                <textarea id="buyingProcessMessage" name="message" rows="3" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500"></textarea>
            </div>

            <div>
                <label for="buyingProcessTips" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Tips (Optional):</label>
                <input type="text" id="buyingProcessTips" name="tips" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800 mt-6">
                <button id="cancelBuyingProcessBtn" type="button" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-slate-300 text-sm font-semibold rounded-lg transition">Cancel</button>
                <button id="saveBuyingProcessBtn" type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Save Step</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let table = $('#buyingProcessesTable').DataTable();

        const buyingProcessModal = document.getElementById('buyingProcessModal');
        const createBuyingProcessBtn = document.getElementById('createBuyingProcessBtn');
        const cancelBuyingProcessBtn = document.getElementById('cancelBuyingProcessBtn');
        const closeModalIcon = document.getElementById('closeModalIcon');
        const buyingProcessForm = document.getElementById('buyingProcessForm');
        const modalTitle = document.getElementById('modalTitle');
        const buyingProcessId = document.getElementById('buyingProcessId');
        const buyingProcessTitle = document.getElementById('buyingProcessTitle');
        const buyingProcessIcon = document.getElementById('buyingProcessIcon');
        const buyingProcessMessage = document.getElementById('buyingProcessMessage');
        const buyingProcessTips = document.getElementById('buyingProcessTips');

        function resetForm() {
            buyingProcessForm.reset();
            buyingProcessId.value = '';
            modalTitle.textContent = 'Create Buying Process Step';
        }

        createBuyingProcessBtn.addEventListener('click', () => {
            resetForm();
            buyingProcessModal.classList.remove('hidden');
        });

        cancelBuyingProcessBtn.addEventListener('click', () => {
            buyingProcessModal.classList.add('hidden');
        });

        closeModalIcon.addEventListener('click', () => {
            buyingProcessModal.classList.add('hidden');
        });

        window.addEventListener('click', (event) => {
            if (event.target === buyingProcessModal) {
                buyingProcessModal.classList.add('hidden');
            }
        });

        // Edit button click handler
        $(document).on('click', '.editBuyingProcessBtn', function() {
            const id = $(this).data('id');
            $.ajax({
                url: "{{ url('/admin/buying-processes') }}/" + id + "/edit",
                method: 'GET',
                success: function(data) {
                    modalTitle.textContent = 'Edit Buying Process Step';
                    buyingProcessId.value = data.id;
                    buyingProcessTitle.value = data.title || '';
                    buyingProcessIcon.value = data.icon || '';
                    buyingProcessMessage.value = data.message || '';
                    buyingProcessTips.value = data.tips || '';
                    buyingProcessModal.classList.remove('hidden');
                },
                error: function(xhr) {
                    alert('Error fetching buying process data: ' + xhr.responseText);
                }
            });
        });

        // Delete button click handler
        $(document).on('click', '.deleteBuyingProcessBtn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this buying process step?')) {
                $.ajax({
                    url: "{{ url('/admin/buying-processes') }}/" + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert(response.success);
                        table.row($('#buyingProcessesTable button[data-id="' + id + '"]').parents('tr')).remove().draw();
                    },
                    error: function(xhr) {
                        alert('Error deleting buying process: ' + xhr.responseText);
                    }
                });
            }
        });

        // Form submission handler
        buyingProcessForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const id = buyingProcessId.value;
            const title = buyingProcessTitle.value;
            const icon = buyingProcessIcon.value;
            const message = buyingProcessMessage.value;
            const tips = buyingProcessTips.value;

            const url = id ? "{{ url('/admin/buying-processes') }}/" + id : "{{ route('admin.buyingProcesses.store') }}";
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: {
                    title: title,
                    icon: icon,
                    message: message,
                    tips: tips,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.success);
                    buyingProcessModal.classList.add('hidden');
                    location.reload();
                },
                error: function(xhr) {
                    let errorMsg = 'Validation error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        errorMsg = '';
                        for (let key in errors) {
                            errorMsg += errors[key][0] + '\n';
                        }
                    }
                    alert('Error: ' + errorMsg);
                }
            });
        });
    });
</script>
@endpush