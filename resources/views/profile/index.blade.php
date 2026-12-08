@extends('layouts.admin-app')

@section('content')
<div class="container mx-auto px-4 py-8 space-y-6">
    <!-- Header & Back Button -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-900"> Profile Details</h1>
        </div>
       
    </div>

    <!-- User Basic Info Card -->
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Full Name</span>
            <h3 class="text-lg font-bold text-slate-900 mt-1">{{ $user->name }}</h3>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email Address</span>
            <p class="text-sm font-semibold text-indigo-600 mt-1">{{ $user->email }}</p>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Role</span>
            <p class="mt-1">
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ ($user->role ?? 'user') === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                    {{ ucfirst($user->role ?? 'User') }}
                </span>
            </p>
        </div>
    </div>

    <!-- User's Car Listings Section -->
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-xl font-bold text-slate-900">Car Listings by User ({{ $user->cars->count() }})</h3>
        
        @if($user->cars->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($user->cars as $car)
                    <div class="border border-slate-200 rounded-lg p-4 space-y-2 bg-slate-50/50">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-800">{{ $car->make }} {{ $car->model }} ({{ $car->year }})</span>
                            <span class="text-xs px-2 py-0.5 bg-emerald-100 text-emerald-800 font-semibold rounded-md">{{ ucfirst($car->status) }}</span>
                        </div>
                        <p class="text-sm text-slate-600">Price: <span class="font-semibold text-slate-900">${{ number_format($car->price, 2) }}</span></p>
                        <p class="text-xs text-slate-500">Mileage: {{ number_format($car->mileage) }} miles | Transmission: {{ ucfirst($car->transmission) }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-slate-500 italic">No car listings created by this user yet.</p>
        @endif
    </div>

    <!-- User's Orders as Buyer Section -->
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-xl font-bold text-slate-900">Orders Placed as Buyer ({{ $user->ordersAsBuyer->count() }})</h3>

        @if($user->ordersAsBuyer->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-2 text-left">Order ID</th>
                            <th class="px-4 py-2 text-left">Car</th>
                            <th class="px-4 py-2 text-left">Purchase Price</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($user->ordersAsBuyer as $order)
                            <tr>
                                <td class="px-4 py-2 font-medium">#{{ $order->id }}</td>
                                <td class="px-4 py-2 font-semibold text-indigo-600">
                                    {{ $order->car->make ?? 'N/A' }} {{ $order->car->model ?? '' }}
                                </td>
                                <td class="px-4 py-2">${{ number_format($order->price_at_purchase, 2) }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-amber-100 text-amber-800">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-slate-500 italic">No purchase orders found for this user.</p>
        @endif
    </div>

    <form method="post" action="{{ route('update.profile') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')


        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

</div>
@endsection