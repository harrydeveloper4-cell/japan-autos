@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Manage Expert Teams</h1>

    <div class="flex justify-end mb-4">
        <button id="createExpertTeamBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300 shadow-sm">Add New Team Member</button>
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="expertTeamsTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Position</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($expertTeams as $teamMember)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $teamMember->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-800">{{ $teamMember->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ $teamMember->position }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button class="editExpertTeamBtn text-indigo-600 hover:text-indigo-900 mr-3 font-semibold" data-id="{{ $teamMember->id }}">Edit</button>
                            <button class="deleteExpertTeamBtn text-red-600 hover:text-red-900 font-semibold" data-id="{{ $teamMember->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Create/Edit Expert Team Member Modal (Dark Theme Matching) --}}
<div id="expertTeamModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center p-4">
    <div class="relative mx-auto p-6 border border-zinc-800 w-full max-w-md shadow-2xl rounded-2xl bg-zinc-900 text-white">
        <div class="flex items-center justify-between pb-4 border-b border-zinc-800 mb-4">
            <h3 class="text-lg font-bold text-white" id="modalTitle">Add Expert Team Member</h3>
            <button id="closeModalIcon" class="text-slate-400 hover:text-white text-xl font-bold">&times;</button>
        </div>
        
        <form id="expertTeamForm" class="space-y-4">
            <input type="hidden" id="expertTeamId" name="id">
            <div>
                <label for="expertTeamName" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Name:</label>
                <input type="text" id="expertTeamName" name="name" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label for="expertTeamPosition" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Position:</label>
                <input type="text" id="expertTeamPosition" name="position" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800 mt-6">
                <button id="cancelExpertTeamBtn" type="button" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-slate-300 text-sm font-semibold rounded-lg transition">Cancel</button>
                <button id="saveExpertTeamBtn" type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Save Member</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let table = $('#expertTeamsTable').DataTable();

        const expertTeamModal = document.getElementById('expertTeamModal');
        const createExpertTeamBtn = document.getElementById('createExpertTeamBtn');
        const cancelExpertTeamBtn = document.getElementById('cancelExpertTeamBtn');
        const closeModalIcon = document.getElementById('closeModalIcon');
        const expertTeamForm = document.getElementById('expertTeamForm');
        const modalTitle = document.getElementById('modalTitle');
        const expertTeamId = document.getElementById('expertTeamId');
        const expertTeamName = document.getElementById('expertTeamName');
        const expertTeamPosition = document.getElementById('expertTeamPosition');

        function resetForm() {
            expertTeamForm.reset();
            expertTeamId.value = '';
            modalTitle.textContent = 'Add Expert Team Member';
        }

        createExpertTeamBtn.addEventListener('click', () => {
            resetForm();
            expertTeamModal.classList.remove('hidden');
        });

        cancelExpertTeamBtn.addEventListener('click', () => {
            expertTeamModal.classList.add('hidden');
        });

        closeModalIcon.addEventListener('click', () => {
            expertTeamModal.classList.add('hidden');
        });

        window.addEventListener('click', (event) => {
            if (event.target === expertTeamModal) {
                expertTeamModal.classList.add('hidden');
            }
        });

        // Edit button click handler
        $(document).on('click', '.editExpertTeamBtn', function() {
            const id = $(this).data('id');
            $.ajax({
                url: "{{ url('/admin/expert-teams') }}/" + id + "/edit",
                method: 'GET',
                success: function(data) {
                    modalTitle.textContent = 'Edit Expert Team Member';
                    expertTeamId.value = data.id;
                    expertTeamName.value = data.name;
                    expertTeamPosition.value = data.position;
                    expertTeamModal.classList.remove('hidden');
                },
                error: function(xhr) {
                    alert('Error fetching team member data: ' + xhr.responseText);
                }
            });
        });

        // Delete button click handler
        $(document).on('click', '.deleteExpertTeamBtn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this team member?')) {
                $.ajax({
                    url: "{{ url('/admin/expert-teams') }}/" + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        alert(response.success);
                        table.row($('#expertTeamsTable button[data-id="' + id + '"]').parents('tr')).remove().draw();
                    },
                    error: function(xhr) {
                        alert('Error deleting team member: ' + xhr.responseText);
                    }
                });
            }
        });

        // Form submission handler
        expertTeamForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const id = expertTeamId.value;
            const name = expertTeamName.value;
            const position = expertTeamPosition.value;
            const url = id ? "{{ url('/admin/expert-teams') }}/" + id : "{{ route('admin.expertTeams.store') }}";
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: {
                    name: name,
                    position: position,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    alert(response.success);
                    expertTeamModal.classList.add('hidden');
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