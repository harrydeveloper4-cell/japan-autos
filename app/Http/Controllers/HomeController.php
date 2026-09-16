<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredCars = Car::with(['primaryImage', 'seller'])
            ->available()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $makes = Car::available()
            ->distinct()
            ->pluck('make')
            ->sort()
            ->values();

        return view('homepage', compact('featuredCars', 'makes'));
    }

    public function search(Request $request)
    {
        return redirect()->route('cars.index', $request->only(['make', 'model', 'min_price', 'max_price']));
    }
}
