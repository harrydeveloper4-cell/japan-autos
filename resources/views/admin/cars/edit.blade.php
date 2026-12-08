@extends('layouts.admin-app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Car Listing</h1>
            <p class="text-sm text-slate-500 mt-1">Update the vehicle details and manage photos below.</p>
        </div>
        <a href="{{ route('admin.cars.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-300 transition">
            Back to List
        </a>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 md:p-8">
        <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Make -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Make</label>
                    <input type="text" name="make" value="{{ old('make', $car->make) }}" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Model -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Model</label>
                    <input type="text" name="model" value="{{ old('model', $car->model) }}" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Year</label>
                    <input type="number" name="year" value="{{ old('year', $car->year) }}" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Price (PKR)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $car->price) }}" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Mileage -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Mileage (km)</label>
                    <input type="number" name="mileage" value="{{ old('mileage', $car->mileage) }}" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Fuel Type -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Fuel Type</label>
                    <select name="fuel_type" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach($fuelTypes as $fuel)
                            <option value="{{ $fuel }}" {{ old('fuel_type', $car->fuel_type) == $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Transmission -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Transmission</label>
                    <select name="transmission" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach($transmissions as $trans)
                            <option value="{{ $trans }}" {{ old('transmission', $car->transmission) == $trans ? 'selected' : '' }}>{{ $trans }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Color -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Color</label>
                    <input type="text" name="color" value="{{ old('color', $car->color) }}" class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Status
                        
                    </label>
                    <select name="status" required class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="pending" {{ old('status', $car->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="sold" {{ old('status', $car->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                    </select>
                </div>

                <!-- Featured Toggle -->
                <div class="flex items-center pt-6">
                    <label class="relative flex items-center cursor-pointer">
                        <input type="checkbox" name="featured" value="1" {{ old('featured', $car->featured) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        <span class="ml-3 text-sm font-semibold text-slate-700">Mark as Featured Car</span>
                    </label>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="4" class="w-full rounded-lg border-slate-300 border px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $car->description) }}</textarea>
            </div>

            <!-- Existing Images Section -->
            <div class="pt-4 border-t border-slate-200">
                <label class="block text-sm font-semibold text-slate-700 mb-3">Existing Photos</label>
                @if($car->images->count() > 0 && $car->images->first()->image_path)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($car->images as $image)
                            <div class="relative group bg-slate-100 rounded-lg overflow-hidden border border-slate-200 p-2">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Car Image" class="w-full h-28 object-cover rounded-md">
                                <div class="mt-2 flex items-center justify-between text-xs">
                                    <label class="flex items-center space-x-1 cursor-pointer">
                                        <input type="radio" name="primary_image_id" value="{{ $image->id }}" {{ $image->is_primary ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500">
                                        <span class="text-slate-600">Primary</span>
                                    </label>
                                    <label class="flex items-center space-x-1 text-red-600 cursor-pointer hover:text-red-800">
                                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        <span>Delete</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500">No images uploaded yet.</p>
                @endif
            </div>

            <!-- Upload New Images Section -->
            <div class="pt-4 border-t border-slate-200">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Upload New Photos</label>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-300 rounded-lg cursor-pointer">
                <p class="text-xs text-slate-500 mt-1">You can select multiple images (Max: 5MB per image).</p>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.cars.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">Update Car Listing</button>
            </div>
        </form>
    </div>
</div>
@endsection