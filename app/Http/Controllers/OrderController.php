<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isBuyer() && !Auth::user()->isAdmin()) {
            abort(403, 'Only buyers can place orders. Please register as buyer.');
        }

        $validated = $request->validate([
            'car_id' => ['required', 'exists:cars,id'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $car = Car::findOrFail($validated['car_id']);

        if (!$car->isAvailable()) {
            return redirect()->back()->with('error', 'This car is no longer available.');
        }

        $existingOrder = Order::where('car_id', $car->id)
            ->where('buyer_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingOrder) {
            return redirect()->route('dashboard.buyer')->with('info', 'You already have an active order for this car.');
        }

        $order = Order::create([
            'car_id' => $car->id,
            'buyer_id' => Auth::id(),
            'seller_id' => $car->user_id,
            'price_at_purchase' => $car->price,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard.buyer')
            ->with('success', 'Order placed successfully! The seller will contact you soon.');
    }
}
