<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function __invoke(Request $request): View
    {
        $featuredCars = Car::with(['primaryImage', 'seller'])
            ->featured()
            ->available()
            ->limit(6)
            ->latest()->get();

        $makes = Car::available()->distinct()->pluck('make')->sort()->values();

        $stats = [
            'totalCars' => Car::available()->count(),
            'totalSellers' => \App\Models\User::where('role', 'seller')->count(),
            'totalBuyers' => \App\Models\User::where('role', 'buyer')->count(),
            'totalOrders' => \App\Models\Order::count(),
        ];

        return view('homepage', compact('featuredCars', 'makes', 'stats'));
    }
}
