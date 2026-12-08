@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Manage Testimonials</h1>

    <div class="flex justify-end mb-4">
        <button id="createTestimonialBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm">Create New Testimonial</button>
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="testimonialsTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Title </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Message / Content</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($testimonials as $testimonial)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $testimonial->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-800">
                            <div class="font-bold">{{ $testimonial->title }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xs truncate">
                            <div>{{ Str::limit($testimonial->message ?? $testimonial->content, 50) }}</div>
                            <div class="text-xs text-indigo-600 truncate">{{ $testimonial->link }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="editTestimonialBtn text-indigo-600 hover:text-indigo-900 mr-3 font-semibold" data-id="{{ $testimonial->id }}">Edit</button>
                            <button class="deleteTestimonialBtn text-red-600 hover:text-red-900 font-semibold" data-id="{{ $testimonial->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Create/Edit Testimonial Modal (Dark Theme Matching) --}}
<div id="testimonialModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative mx-auto p-6 border border-zinc-800 w-full max-w-lg shadow-2xl rounded-2xl bg-zinc-900 text-white">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-800 mb-4">
            <h3 class="text-lg font-bold text-white" id="modalTitle">Create Testimonial</h3>
            <button id="closeModalIcon" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        
        <form id="testimonialForm" class="space-y-4">
            <input type="hidden" id="testimonialId" name="id">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
               
                <div>
                    <label for="testimonialTitle" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Title:</label>
                    <input type="text" id="testimonialTitle" name="title" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="testimonialIcon" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Icon Class (e.g. fas fa-quote-left):</label>
                    <input type="text" id="testimonialIcon" name="icon" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label for="testimonialLink" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Link:</label>
                    <input type="text" id="testimonialLink" name="link" class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div>
                <label for="testimonialMessage" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Message:</label>
                <textarea id="testimonialMessage" name="message" rows="3" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2 px-3 text-white text-sm focus:outline-none focus:border-indigo-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800 mt-6">
                <button id="cancelTestimonialBtn" type="button" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-slate-300 text-sm font-semibold rounded-lg transition">Cancel</button>
                <button id="saveTestimonialBtn" type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Save Testimonial</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let table = $('#testimonialsTable').DataTable();

        const testimonialModal = document.getElementById('testimonialModal');
        const createTestimonialBtn = document.getElementById('createTestimonialBtn');
        const cancelTestimonialBtn = document.getElementById('cancelTestimonialBtn');
        const closeModalIcon = document.getElementById('closeModalIcon');
        const testimonialForm = document.getElementById('testimonialForm');
        const modalTitle = document.getElementById('modalTitle');
        const testimonialId = document.getElementById('testimonialId');
        const testimonialTitle = document.getElementById('testimonialTitle');
        const testimonialIcon = document.getElementById('testimonialIcon');
        const testimonialLink = document.getElementById('testimonialLink');
        const testimonialMessage = document.getElementById('testimonialMessage');

        function resetForm() {
            testimonialForm.reset();
            testimonialId.value = '';
            modalTitle.textContent = 'Create Testimonial';
        }

        createTestimonialBtn.addEventListener('click', () => {
            resetForm();
            testimonialModal.classList.remove('hidden');
        });

        cancelTestimonialBtn.addEventListener('click', () => {
            testimonialModal.classList.add('hidden');
        });

        closeModalIcon.addEventListener('click', () => {
            testimonialModal.classList.add('hidden');
        });

        window.addEventListener('click', (event) => {
            if (event.target === testimonialModal) {
                testimonialModal.classList.add('hidden');
            }
        });

        // Edit button click handler
        $(document).on('click', '.editTestimonialBtn', function() {
            const id = $(this).data('id');
            $.ajax({
                url: "{{ url('/admin/testimonials') }}/" + id + "/edit",
                method: 'GET',
                success: function(data) {
                    modalTitle.textContent = 'Edit Testimonial';
                    testimonialId.value = data.id;
                    testimonialTitle.value = data.title || '';
                    testimonialIcon.value = data.icon || '';
                    testimonialLink.value = data.link || '';
                    testimonialMessage.value = data.message || data.content || '';
                    testimonialModal.classList.remove('hidden');
                },
                error: function(xhr) {
                    let errorMsg = 'Validation error occurred.\n';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        let errors = xhr.responseJSON.errors;
                        for (let key in errors) {
                            errorMsg += '- ' + errors[key][0] + '\n';
                        }
                    } else if (xhr.responseText) {
                        errorMsg += xhr.responseText;
                    }
                    alert(errorMsg);
                }
            });
        });

        // Delete button click handler
        $(document).on('click', '.deleteTestimonialBtn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this testimonial?')) {
                $.ajax({
                    url: "{{ url('/admin/testimonials') }}/" + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert(response.success);
                        table.row($('#testimonialsTable button[data-id="' + id + '"]').parents('tr')).remove().draw();
                    },
                    error: function(xhr) {
                        alert('Error deleting testimonial: ' + xhr.responseText);
                    }
                });
            }
        });

        // Form submission handler
        testimonialForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const id = testimonialId.value;
            const title = testimonialTitle.value;
            const icon = testimonialIcon.value;
            const link = testimonialLink.value;
            const message = testimonialMessage.value;

            const url = id ? "{{ url('/admin/testimonials') }}/" + id : "{{ route('admin.testimonials.store') }}";
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: {
                    title: title,
                    icon: icon,
                    link: link,
                    message: message,
                    content: message, // fallback agar migration mein content required ho
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.success);
                    testimonialModal.classList.add('hidden');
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