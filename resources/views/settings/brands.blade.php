@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Brands</h1>

    <div class="flex justify-end mb-4">
        <button id="createBrandBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm">Create New Brand</button>
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="brandsTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Color</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($brands as $brand)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $brand->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-800">{{ $brand->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800" style="border-left: 4px solid {{ $brand->color ?? '#cbd5e1' }};">
                                {{ $brand->color ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="editBrandBtn text-indigo-600 hover:text-indigo-900 mr-3 font-semibold" data-id="{{ $brand->id }}">Edit</button>
                            <button class="deleteBrandBtn text-red-600 hover:text-red-900 font-semibold" data-id="{{ $brand->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Create/Edit Brand Modal (Dark Theme Matching) --}}
<div id="brandModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative mx-auto p-6 border border-zinc-800 w-full max-w-md shadow-2xl rounded-2xl bg-zinc-900 text-white">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-800 mb-4">
            <h3 class="text-lg font-bold text-white" id="modalTitle">Create Brand</h3>
            <button id="closeModalIcon" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        
        <form id="brandForm" class="space-y-4">
            <input type="hidden" id="brandId" name="id">
            
            <div>
                <label for="brandName" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Brand Name:</label>
                <input type="text" id="brandName" name="name" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <label for="brandColor" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Brand Color:</label>
                <div class="flex items-center gap-3">
                    <input type="color" id="brandColor" name="color" value="#4f46e5" class="h-10 w-14 bg-zinc-800 border border-zinc-700 rounded-lg cursor-pointer p-1">
                    <input type="text" id="brandColorText" readonly class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-slate-300 text-sm">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800 mt-6">
                <button id="cancelBrandBtn" type="button" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-slate-300 text-sm font-semibold rounded-lg transition">Cancel</button>
                <button id="saveBrandBtn" type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Save Brand</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let table = $('#brandsTable').DataTable();

        const brandModal = document.getElementById('brandModal');
        const createBrandBtn = document.getElementById('createBrandBtn');
        const cancelBrandBtn = document.getElementById('cancelBrandBtn');
        const closeModalIcon = document.getElementById('closeModalIcon');
        const brandForm = document.getElementById('brandForm');
        const modalTitle = document.getElementById('modalTitle');
        const brandId = document.getElementById('brandId');
        const brandName = document.getElementById('brandName');
        const brandColor = document.getElementById('brandColor');
        const brandColorText = document.getElementById('brandColorText');

        // Sync color picker value with text box
        brandColor.addEventListener('input', (e) => {
            brandColorText.value = e.target.value;
        });
        brandColorText.value = brandColor.value;

        function resetForm() {
            brandForm.reset();
            brandId.value = '';
            brandColor.value = '#4f46e5';
            brandColorText.value = '#4f46e5';
            modalTitle.textContent = 'Create Brand';
        }

        createBrandBtn.addEventListener('click', () => {
            resetForm();
            brandModal.classList.remove('hidden');
        });

        cancelBrandBtn.addEventListener('click', () => {
            brandModal.classList.add('hidden');
        });

        closeModalIcon.addEventListener('click', () => {
            brandModal.classList.add('hidden');
        });

        window.addEventListener('click', (event) => {
            if (event.target === brandModal) {
                brandModal.classList.add('hidden');
            }
        });

        // Edit button click handler
        $(document).on('click', '.editBrandBtn', function() {
            const id = $(this).data('id');
            $.ajax({
                url: "{{ url('/admin/brands') }}/" + id + "/edit",
                method: 'GET',
                success: function(data) {
                    modalTitle.textContent = 'Edit Brand';
                    brandId.value = data.id;
                    brandName.value = data.name;
                    brandColor.value = data.color || '#4f46e5';
                    brandColorText.value = data.color || '#4f46e5';
                    brandModal.classList.remove('hidden');
                },
                error: function(xhr) {
                    alert('Error fetching brand data: ' + xhr.responseText);
                }
            });
        });

        // Delete button click handler
        $(document).on('click', '.deleteBrandBtn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this brand?')) {
                $.ajax({
                    url: "{{ url('/admin/brands') }}/" + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert(response.success);
                        table.row($('#brandsTable button[data-id="' + id + '"]').parents('tr')).remove().draw();
                    },
                    error: function(xhr) {
                        alert('Error deleting brand: ' + xhr.responseText);
                    }
                });
            }
        });

        // Form submission handler
        brandForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const id = brandId.value;
            const name = brandName.value;
            const color = brandColor.value;
            const url = id ? "{{ url('/admin/brands') }}/" + id : "{{ route('admin.brands.store') }}";
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: {
                    name: name,
                    color: color,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.success);
                    brandModal.classList.add('hidden');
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