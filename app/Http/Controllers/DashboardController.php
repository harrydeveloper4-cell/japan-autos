<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function buyer(): View
    {
        if (!Auth::check() || (!Auth::user()->isBuyer() && !Auth::user()->isAdmin())) {
            abort(403);
        }

        $user = Auth::user();
        $orders = $user->ordersAsBuyer()->with(['car', 'car.primaryImage', 'seller'])->latest()->get();
        $ordersCount = $orders->count();
        $activeOrders = $orders->whereIn('status', ['pending', 'approved'])->count();
        $completedOrders = $orders->where('status', 'completed')->count();
        $totalSpent = $orders->where('status', 'completed')->sum('price_at_purchase');

        return view('dashboard.buyer', compact('orders', 'ordersCount', 'activeOrders', 'completedOrders', 'totalSpent'));
    }

    public function seller(): View
    {
        if (!Auth::check() || (!Auth::user()->isSeller() && !Auth::user()->isAdmin())) {
            abort(403);
        }

        $user = Auth::user();
        $listings = $user->listings()->with(['primaryImage', 'orders'])->latest()->get();

        $totalListings = $listings->count();
        $activeListings = $listings->where('status', 'available')->count();
        $totalViews = $listings->sum('views');

        $inquiries = $user->ordersAsSeller()->with(['car', 'car.primaryImage', 'buyer'])->latest()->get();
        $totalInquiries = $inquiries->count();
        $newInquiries = $inquiries->where('status', 'pending')->count();

        $sellerReviews = collect();

        return view('dashboard.seller', compact(
            'listings',
            'totalListings',
            'activeListings',
            'totalViews',
            'inquiries',
            'totalInquiries',
            'newInquiries',
            'sellerReviews'
        ));
    }
}
