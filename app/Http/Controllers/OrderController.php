<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Order;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['car.primaryImage', 'buyer', 'seller']);

        if (Auth::user()->isAdmin()) {
            // $query->where('status', '!=', 'pending');
        } else {
            $query->where('buyer_id', Auth::id());
        }

        $orders = $query->latest()->get();

        return view('admin.orders.index')->with(compact('orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isBuyer() && !Auth::user()->isAdmin()) {
            abort(403, 'Only buyers can place orders. Please register as buyer.');
        }

        $validated = $request->validate([
            'car_id' => ['required', 'exists:cars,id'],
            'offer' => ['nullable', 'numeric', 'min:0'],
            'number' => ['nullable', 'string', 'max:20'],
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
            return redirect()->route('buyer.dashboard')->with('info', 'You already have an active order for this car.');
        }

        // Agar user ne modal mein phone number diya hai, toh use authenticated user ke phone column mein save/update kar dein
        if (!empty($validated['number'])) {
            $user = Auth::user();
            // Check karein ke user model mein 'phone' column fillable hai ya nahi
            $user->phone = $validated['number'];
            $user->save();
        }

        $order = Order::create([
            'car_id' => $car->id,
            'buyer_id' => Auth::id(),
            'seller_id' => $car->user_id,
            'price_at_purchase' => $car->price,
            'offer' => $validated['offer'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('buyer.dashboard')
            ->with('success', 'Order placed successfully! The seller will contact you soon.');
    }

    public function inquiries($id = null)
    {
        if ($id != null) {
            $inquiry = Inquiry::findOrFail($id);
            return response()->json($inquiry);
        }
        
        $inquiries = Inquiry::latest()->get();
        return view('admin.inquiries.index', compact('inquiries'));
    } 
    
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
            'final_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $updateData = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] == 'approved' && isset($validated['final_amount'])) {
            $updateData['price_at_purchase'] = $validated['final_amount'];
        }

        $order->update($updateData);

        if ($validated['status'] == 'approved') {
            $order->car->update([
                'status' => 'sold',
            ]);
        }
        
        return redirect()->back()->with('success', 'Order status updated successfully.');
    }
}