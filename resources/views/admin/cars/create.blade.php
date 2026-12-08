@extends('layouts.admin-app')

@section('title', 'Sell Your Car')

@section('content')
<div class="bg-gray-50 py-8 lg:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 mb-4 shadow-lg shadow-blue-500/30">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3">List Your Car for Sale</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Get maximum visibility for your vehicle. Complete the details below and reach thousands of potential buyers.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 lg:px-8 py-4 border-b border-blue-100">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold">1</span>
                        <span class="font-semibold text-blue-900">Vehicle Details</span>
                    </div>
                    <div class="flex-1 h-0.5 bg-blue-200"></div>
                    <div class="flex items-center gap-2 opacity-40">
                        <span class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center text-sm font-bold">2</span>
                        <span class="font-semibold text-gray-600">Images</span>
                    </div>
                    <div class="flex-1 h-0.5 bg-gray-200"></div>
                    <div class="flex items-center gap-2 opacity-40">
                        <span class="w-8 h-8 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center text-sm font-bold">3</span>
                        <span class="font-semibold text-gray-600">Review</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="p-6 lg:p-8 space-y-8">
                @csrf

                <div class="space-y-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                        Basic Information
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="make" :value="__('Car Make')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <select id="make" name="make" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('make') border-red-300 ring-1 ring-red-100 @enderror">
                                <option value="">Select Make</option>
                                <option value="Toyota" {{ old('make') == 'Toyota' ? 'selected' : '' }}>Toyota</option>
                                <option value="Honda" {{ old('make') == 'Honda' ? 'selected' : '' }}>Honda</option>
                                <option value="Ford" {{ old('make') == 'Ford' ? 'selected' : '' }}>Ford</option>
                                <option value="BMW" {{ old('make') == 'BMW' ? 'selected' : '' }}>BMW</option>
                                <option value="Mercedes" {{ old('make') == 'Mercedes' ? 'selected' : '' }}>Mercedes-Benz</option>
                                <option value="Audi" {{ old('make') == 'Audi' ? 'selected' : '' }}>Audi</option>
                                <option value="Nissan" {{ old('make') == 'Nissan' ? 'selected' : '' }}>Nissan</option>
                                <option value="Hyundai" {{ old('make') == 'Hyundai' ? 'selected' : '' }}>Hyundai</option>
                                <option value="Kia" {{ old('make') == 'Kia' ? 'selected' : '' }}>Kia</option>
                                <option value="Mazda" {{ old('make') == 'Mazda' ? 'selected' : '' }}>Mazda</option>
                                <option value="Volkswagen" {{ old('make') == 'Volkswagen' ? 'selected' : '' }}>Volkswagen</option>
                                <option value="Tesla" {{ old('make') == 'Tesla' ? 'selected' : '' }}>Tesla</option>
                                <option value="Other" {{ old('make') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('make')
                                <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="model" :value="__('Car Model')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <input id="model" type="text" name="model" value="{{ old('model') ?? '' }}" placeholder="e.g. Camry, Civic, F-150" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('model') border-red-300 ring-1 ring-red-100 @enderror">
                            @error('model')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="year" :value="__('Year')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <select id="year" name="year" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('year') border-red-300 ring-1 ring-red-100 @enderror">
                                <option value="">Select Year</option>
                                @for($y = 2025; $y >= 1990; $y--)
                                    <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                            @error('year')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="price" :value="__('Price (USD)')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold">$</span>
                                <input id="price" type="number" name="price" value="{{ old('price') ?? '' }}" placeholder="0.00" step="0.01" min="0" class="w-full pl-9 pr-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('price') border-red-300 ring-1 ring-red-100 @enderror">
                            </div>
                            @error('price')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="mileage" :value="__('Mileage (km)')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <input id="mileage" type="number" name="mileage" value="{{ old('mileage') ?? '' }}" placeholder="e.g. 50000" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('mileage') border-red-300 ring-1 ring-red-100 @enderror">
                            @error('mileage')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="color" :value="__('Color')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <select id="color" name="color" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('color') border-red-300 ring-1 ring-red-100 @enderror">
                                <option value="">Select Color</option>
                                <option value="White" {{ old('color') == 'White' ? 'selected' : '' }}>White</option>
                                <option value="Black" {{ old('color') == 'Black' ? 'selected' : '' }}>Black</option>
                                <option value="Silver" {{ old('color') == 'Silver' ? 'selected' : '' }}>Silver</option>
                                <option value="Grey" {{ old('color') == 'Grey' ? 'selected' : '' }}>Grey</option>
                                <option value="Blue" {{ old('color') == 'Blue' ? 'selected' : '' }}>Blue</option>
                                <option value="Red" {{ old('color') == 'Red' ? 'selected' : '' }}>Red</option>
                                <option value="Green" {{ old('color') == 'Green' ? 'selected' : '' }}>Green</option>
                                <option value="Brown" {{ old('color') == 'Brown' ? 'selected' : '' }}>Brown</option>
                                <option value="Gold" {{ old('color') == 'Gold' ? 'selected' : '' }}>Gold</option>
                                <option value="Orange" {{ old('color') == 'Orange' ? 'selected' : '' }}>Orange</option>
                                <option value="Other" {{ old('color') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('color')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <div class="space-y-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Technical Specifications
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="fuel_type" :value="__('Fuel Type')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <select id="fuel_type" name="fuel_type" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('fuel_type') border-red-300 ring-1 ring-red-100 @enderror">
                                <option value="">Select Fuel Type</option>
                                <option value="Petrol" {{ old('fuel_type') == 'Petrol' ? 'selected' : '' }}>Petrol / Gasoline</option>
                                <option value="Diesel" {{ old('fuel_type') == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="Electric" {{ old('fuel_type') == 'Electric' ? 'selected' : '' }}>Electric</option>
                                <option value="Hybrid" {{ old('fuel_type') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                <option value="CNG" {{ old('fuel_type') == 'CNG' ? 'selected' : '' }}>CNG</option>
                                <option value="LPG" {{ old('fuel_type') == 'LPG' ? 'selected' : '' }}>LPG</option>
                            </select>
                            @error('fuel_type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="transmission" :value="__('Transmission')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <select id="transmission" name="transmission" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition @error('transmission') border-red-300 ring-1 ring-red-100 @enderror">
                                <option value="">Select Transmission</option>
                                <option value="Automatic" {{ old('transmission') == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                <option value="Manual" {{ old('transmission') == 'Manual' ? 'selected' : '' }}>Manual</option>
                                <option value="CVT" {{ old('transmission') == 'CVT' ? 'selected' : '' }}>CVT (Continuously Variable)</option>
                                <option value="Semi-Automatic" {{ old('transmission') == 'Semi-Automatic' ? 'selected' : '' }}>Semi-Automatic</option>
                            </select>
                            @error('transmission')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <div class="space-y-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Description
                    </h2>
                    <div>
                        <x-input-label for="description" :value="__('Tell us about your car')" class="mb-2 text-sm font-semibold text-gray-700" />
                        <textarea id="description" name="description" rows="6" placeholder="Describe your car's condition, features, service history, any recent repairs, and why you're selling..." class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition resize-none @error('description') border-red-300 ring-1 ring-red-100 @enderror">{{ old('description') ?? '' }}</textarea>
                        <div class="flex justify-between items-center mt-2">
                            @error('description')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @else
                                <span class="text-xs text-gray-500">Be detailed - listings with more info sell faster!</span>
                            @enderror
                            <span class="text-xs text-gray-400" id="charCount">{{ strlen(old('description') ?? '') }}/2000</span>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <div class="space-y-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Upload Photos
                    </h2>

                    <!-- Dropzone Container -->
                    <div id="dropZone" class="border-2 border-dashed border-gray-200 rounded-2xl p-8 bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-all duration-300 cursor-pointer">
                        <div class="text-center">
                            <div class="w-16 h-16 mx-auto rounded-full bg-white flex items-center justify-center mb-4 shadow-sm">
                                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-2">Upload car photos</h3>
                            <p class="text-sm text-gray-500 mb-5">Drag & drop images here, or click to choose files. Up to 10 images. PNG, JPG up to 10MB each.</p>
                            <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden">
                            <label for="images" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl cursor-pointer transition shadow-md shadow-blue-600/20 hover:shadow-lg hover:shadow-blue-600/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Choose Files
                            </label>
                            @error('images')
                                <p class="mt-3 text-sm text-red-600 flex items-center justify-center gap-1">{{ $message }}</p>
                            @enderror
                            @error('images.*')
                                <p class="mt-3 text-sm text-red-600 flex items-center justify-center gap-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Image Preview Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4" id="imagePreview">
                        <div class="preview-slot aspect-square rounded-xl border border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-gray-400 text-xs">
                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Front
                        </div>
                        <div class="preview-slot aspect-square rounded-xl border border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-gray-400 text-xs">
                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Back
                        </div>
                        <div class="preview-slot aspect-square rounded-xl border border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-gray-400 text-xs">
                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Side
                        </div>
                        <div class="preview-slot aspect-square rounded-xl border border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-gray-400 text-xs">
                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Interior
                        </div>
                        <div class="preview-slot aspect-square rounded-xl border border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-gray-400 text-xs">
                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Engine
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <div class="space-y-6">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Listing Options
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <label class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl border border-gray-100 cursor-pointer hover:border-blue-300 hover:bg-blue-50/50 transition">
                            <input type="checkbox" name="featured" value="1" class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer" {{ old('featured') ? 'checked' : '' }}>
                            <div>
                                <p class="font-semibold text-gray-900">Featured Listing</p>
                                <p class="text-sm text-gray-500 mt-1">Get priority placement on homepage and search results.</p>
                            </div>
                        </label>

                        <div>
                            <x-input-label for="status" :value="__('Listing Status')" class="mb-2 text-sm font-semibold text-gray-700" />
                            <select id="status" name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white transition">
                                <option value="available" {{ old('status', 'available') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-amber-900">Important Reminder</h4>
                        <p class="text-sm text-amber-700 mt-1">
                            Please ensure all information is accurate. Misleading information may result in listing removal. Honest listings build trust and sell faster!
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <a href="{{ url('/seller/dashboard') }}" class="flex-1 sm:flex-none px-8 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition text-center order-2 sm:order-1">
                        Cancel
                    </a>
                    <button type="submit" class="flex-1 sm:flex-none px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 transition-all duration-300 flex items-center justify-center gap-2 order-1 sm:order-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Publish Listing
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('images');
    const imagePreview = document.getElementById('imagePreview');
    const descriptionTextarea = document.getElementById('description');
    const charCount = document.getElementById('charCount');

    // Description Character Counter
    if (descriptionTextarea && charCount) {
        descriptionTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length + '/2000';
        });
    }

    // Drag and Drop Events
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('border-blue-500', 'bg-blue-50/50');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('border-blue-500', 'bg-blue-50/50');
        }, false);
    });

    // Handle Dropped Files
    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        handleFiles(files);
    }, false);

    // Handle Selected Files via Button
    fileInput.addEventListener('change', function(e) {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        imagePreview.innerHTML = ''; // Clear existing placeholders
        const fileArray = Array.from(files).slice(0, 10); // Max 10 images

        fileArray.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = "aspect-square rounded-xl border border-gray-200 overflow-hidden bg-gray-100 relative group shadow-sm";
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <span class="absolute bottom-1 right-1 bg-black/60 text-white text-[10px] px-1.5 py-0.5 rounded">${index + 1}</span>
                `;
                imagePreview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });

        // Fill remaining slots if fewer than 5 files are uploaded for layout consistency
        if (fileArray.length < 5) {
            const labels = ['Front', 'Back', 'Side', 'Interior', 'Engine'];
            for (let i = fileArray.length; i < 5; i++) {
                const emptyDiv = document.createElement('div');
                emptyDiv.className = "aspect-square rounded-xl border border-dashed border-gray-200 bg-gray-50 flex flex-col items-center justify-center text-gray-400 text-xs";
                emptyDiv.innerHTML = `
                    <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    ${labels[i] || 'Photo'}
                `;
                imagePreview.appendChild(emptyDiv);
            }
        }
    }
</script>
@endsection