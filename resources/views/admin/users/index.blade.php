@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">User Management</h1>
            <p class="text-sm text-slate-500 mt-1">Manage all registered users, roles, statuses, and platform activities.</p>
        </div>
    </div>
    
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <table id="usersTable" class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">S.No</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Role</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Orders</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach ($users as $user)
                    @if($user->role !== 'admin')
                    <tr class="hover:bg-slate-50/50 transition">
                        <!-- Serial Number -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">
                            {{ $loop->iteration }}
                        </td>
                        
                        <!-- Name -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">
                            {{ $user->name }}
                        </td>

                        <!-- Email -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600">
                            {{ $user->email }}
                        </td>

                        <!-- Role -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ ($user->role ?? 'user') === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($user->role ?? 'User') }}
                            </span>
                        </td>

                        <!-- Status Badge Toggle Button -->
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                            <button type="button" 
                                class="toggleStatusBtn px-3 py-1 rounded-full text-xs font-bold transition shadow-sm {{ $user->status === 'active' ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}"
                                data-id="{{ $user->id }}">
                                {{ ucfirst($user->status ?? 'active') }}
                            </button>
                        </td>

                        <!-- Orders Count -->
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-slate-700">
                            <span class="px-2 py-0.5 bg-slate-100 rounded-md text-xs font-bold">
                                {{ $user->ordersAsBuyer->count() }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 font-semibold">View</a>
                        </td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "order": [[0, "asc"]]
        });

        // AJAX Status Toggle Handler
        $(document).on('click', '.toggleStatusBtn', function() {
            const btn = $(this);
            const userId = btn.data('id');

            $.ajax({
                url: "{{ url('/admin/users') }}/" + userId + "/toggle-status",
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        if (response.status === 'active') {
                            btn.removeClass('bg-rose-100 text-rose-800 hover:bg-rose-200')
                               .addClass('bg-emerald-100 text-emerald-800 hover:bg-emerald-200')
                               .text('Active');
                        } else {
                            btn.removeClass('bg-emerald-100 text-emerald-800 hover:bg-emerald-200')
                               .addClass('bg-rose-100 text-rose-800 hover:bg-rose-200')
                               .text('Inactive');
                        }
                    }
                },
                error: function(xhr) {
                    alert('Error updating user status: ' + xhr.responseText);
                }
            });
        });
    });
</script>
@endpush