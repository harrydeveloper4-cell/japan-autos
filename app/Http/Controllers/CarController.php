<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CarController extends Controller
{
    public function index(Request $request): View
    {
        $query = Car::with(['primaryImage', 'seller'])->available();

        if ($request->filled('makes')) {
            $makes = is_array($request->makes) ? $request->makes : [$request->makes];
            $query->whereIn('make', $makes);
        } elseif ($request->filled('make')) {
            $makes = is_array($request->make) ? $request->make : [$request->make];
            $query->whereIn('make', $makes);
        }

        if ($request->filled('model')) {
            $query->where('model', 'LIKE', "%{$request->model}%");
        }

        if ($request->filled('price_range')) {
            $pr = $request->price_range;
            if (str_ends_with($pr, '+')) {
                $minP = rtrim($pr, '+');
                if (is_numeric($minP)) {
                    $query->where('price', '>=', (int)$minP);
                }
            } else {
                $range = explode('-', $pr);
                if (count($range) === 2) {
                    [$minP, $maxP] = $range;
                    if ($minP !== '' && is_numeric($minP)) {
                        $query->where('price', '>=', (int)$minP);
                    }
                    if ($maxP !== '' && is_numeric($maxP)) {
                        $query->where('price', '<=', (int)$maxP);
                    }
                }
            }
        } else {
            if ($request->filled('min_price')) {
                $query->where('price', '>=', $request->min_price);
            }
            if ($request->filled('max_price')) {
                $query->where('price', '<=', $request->max_price);
            }
        }

        if ($request->filled('year_from')) {
            $query->where('year', '>=', $request->year_from);
        } elseif ($request->filled('min_year')) {
            $query->where('year', '>=', $request->min_year);
        }

        if ($request->filled('year_to')) {
            $query->where('year', '<=', $request->year_to);
        } elseif ($request->filled('max_year')) {
            $query->where('year', '<=', $request->max_year);
        }

        if ($request->filled('mileage')) {
            $mrange = explode('-', $request->mileage);
            if (count($mrange) === 2) {
                [$minM, $maxM] = $mrange;
                if ($minM !== '' && is_numeric($minM)) {
                    $query->where('mileage', '>=', (int)$minM);
                }
                if ($maxM !== '' && is_numeric($maxM)) {
                    $query->where('mileage', '<=', (int)$maxM);
                }
            }
        } else {
            if ($request->filled('min_mileage')) {
                $query->where('mileage', '>=', $request->min_mileage);
            }
            if ($request->filled('max_mileage')) {
                $query->where('mileage', '<=', $request->max_mileage);
            }
        }

        if ($request->filled('fuel_types')) {
            $fuels = is_array($request->fuel_types) ? $request->fuel_types : [$request->fuel_types];
            $query->whereIn('fuel_type', $fuels);
        } elseif ($request->filled('fuel_type')) {
            $fuels = is_array($request->fuel_type) ? $request->fuel_type : [$request->fuel_type];
            $query->whereIn('fuel_type', $fuels);
        }

        if ($request->filled('transmissions')) {
            $trans = is_array($request->transmissions) ? $request->transmissions : [$request->transmissions];
            $query->whereIn('transmission', $trans);
        } elseif ($request->filled('transmission')) {
            $trans = is_array($request->transmission) ? $request->transmission : [$request->transmission];
            $query->whereIn('transmission', $trans);
        }

        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'year_new':
                $query->orderBy('year', 'desc');
                break;
            case 'mileage_low':
                $query->orderBy('mileage', 'asc');
                break;
            case 'featured':
                $query->orderBy('featured', 'desc')->latest();
                break;
            default:
                $query->latest();
        }

        $cars = $query->paginate(12)->withQueryString();

        $makes = Car::available()->distinct()->pluck('make')->sort()->values();
        $fuelTypes = ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG', 'LPG'];
        $transmissions = ['Automatic', 'Manual', 'CVT', 'Semi-Automatic'];

        return view('cars.index', compact('cars', 'makes', 'fuelTypes', 'transmissions'));
    }

    public function show(Car $car): View
    {
        $car->increment('views');
        $car->load(['images', 'seller']);

        $relatedCars = Car::with(['primaryImage'])
            ->available()
            ->where('make', $car->make)
            ->where('id', '!=', $car->id)
            ->take(4)
            ->get();

        return view('cars.show', compact('car', 'relatedCars'));
    }

    public function getCars()
    {
        $car = Car::with(['primaryImage', 'seller'])->latest()->get();
        return view('admin.cars.index', compact('car'));
    }

    public function create(): View
    {
        if (!Auth::check() || !Auth::user()->isSeller() && !Auth::user()->isAdmin()) {
            abort(403, 'Only sellers can list cars. Please register as seller.');
        }

        $fuelTypes = ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG', 'LPG'];
        $transmissions = ['Automatic', 'Manual', 'CVT', 'Semi-Automatic'];
        $colors = ['White', 'Black', 'Silver', 'Grey', 'Blue', 'Red', 'Green', 'Gold', 'Brown', 'Other'];

        return view('admin.cars.create', compact('fuelTypes', 'transmissions', 'colors'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isSeller() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'make' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'price' => ['required', 'numeric', 'min:0'],
            'mileage' => ['required', 'integer', 'min:0'],
            'fuel_type' => ['required', 'in:Petrol,Diesel,Hybrid,Electric,CNG,LPG'],
            'transmission' => ['required', 'in:Automatic,Manual,CVT,Semi-Automatic'],
            'color' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:available,pending'],
            'featured' => ['nullable', 'boolean'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['featured'] = $request->has('featured') ? true : false;
        
        $car = Car::create($validated);
        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('cars', 'public');
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $path,
                    'is_primary' => ($i === 0),
                    'sort_order' => $i,
                ]);
            }
        }

        if (!$car->images()->exists()) {
            CarImage::create([
                'car_id' => $car->id,
                'image_path' => '',
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        return redirect()->route('admin.cars.index', $car)->with('success', 'Car listed successfully!');
    }

    public function edit(Car $car): View
    {
        if (!Auth::check() || (!Auth::user()->isSeller() && !Auth::user()->isAdmin())) {
            abort(403);
        }

        $fuelTypes = ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG', 'LPG'];
        $transmissions = ['Automatic', 'Manual', 'CVT', 'Semi-Automatic'];
        $colors = ['White', 'Black', 'Silver', 'Grey', 'Blue', 'Red', 'Green', 'Gold', 'Brown', 'Other'];

        return view('admin.cars.edit', compact('car', 'fuelTypes', 'transmissions', 'colors'));
    }

    public function update(Request $request, Car $car): RedirectResponse
    {
        if (!Auth::check() || (Auth::id() !== $car->user_id && !Auth::user()->isAdmin())) {
            abort(403);
        }

        $validated = $request->validate([
            'make' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'price' => ['required', 'numeric', 'min:0'],
            'mileage' => ['required', 'integer', 'min:0'],
            'fuel_type' => ['required', 'in:Petrol,Diesel,Hybrid,Electric,CNG,LPG'],
            'transmission' => ['required', 'in:Automatic,Manual,CVT,Semi-Automatic'],
            'color' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:available,pending,sold'],
            'featured' => ['nullable', 'boolean'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['exists:car_images,id'],
            'primary_image_id' => ['nullable', 'exists:car_images,id'],
        ]);

        $validated['featured'] = $request->has('featured') ? true : false;
        $car->update($validated);

        // 1. Handle deletion of checked existing images
        if ($request->has('delete_images')) {
            $imagesToDelete = CarImage::whereIn('id', $request->delete_images)
                ->where('car_id', $car->id)
                ->get();

            foreach ($imagesToDelete as $img) {
                if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                    Storage::disk('public')->delete($img->image_path);
                }
                $img->delete();
            }
        }

        // 2. Handle new image uploads
        if ($request->hasFile('images')) {
            // Agar pehle se koi khali placeholder image thi toh use hata sakte hain ya rehne dein
            $existingCount = $car->images()->where('image_path', '!=', '')->count();
            
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('cars', 'public');
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $path,
                    // Agar pehle se koi image nahi thi to pehli wali ko primary bana do
                    'is_primary' => ($existingCount === 0 && $i === 0),
                    'sort_order' => $existingCount + $i,
                ]);
            }
        }

        // 3. Handle primary image change selection
        if ($request->filled('primary_image_id')) {
            // Sabhi ko false karo
            $car->images()->update(['is_primary' => false]);
            // Selected wali ko true karo
            $car->images()->where('id', $request->primary_image_id)->update(['is_primary' => true]);
        }

        // Safety check: Agar saari images delete ho gayi hain aur ek bhi nahi bachi, to default empty record maintain karein
        if ($car->images()->count() === 0) {
            CarImage::create([
                'car_id' => $car->id,
                'image_path' => '',
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        return redirect()->route('admin.cars.index')->with('success', 'Car listing updated successfully!');
    }

    public function destroy(Car $car): RedirectResponse
    {
        if (!Auth::check() || (Auth::id() !== $car->user_id && !Auth::user()->isAdmin())) {
            abort(403);
        }

        $car->delete();

        // Admin ke liye admin.cars.index par redirect karein
        return redirect()->route('admin.cars.index')->with('success', 'Car listing removed.');
    }
}
