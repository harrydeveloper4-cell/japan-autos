<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomepageController::class)->name('home');

Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

Route::middleware('auth')->group(function () {
    Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');

    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isSeller() || $user->isAdmin()) {
            return redirect()->route('dashboard.seller');
        }
        return redirect()->route('dashboard.buyer');
    })->middleware(['verified'])->name('dashboard');

    Route::get('/dashboard/buyer', [DashboardController::class, 'buyer'])->name('dashboard.buyer');
    Route::get('/dashboard/seller', [DashboardController::class, 'seller'])->name('dashboard.seller');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/how-to-buy', function () {
    return view('pages.how-to-buy');
})->name('how-to-buy');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'subject' => 'required|string|max:200',
        'message' => 'required|string|max:5000',
    ]);

    return redirect()->back()->with('success', 'Thank you! Your message has been sent. We will get back to you soon.');
})->name('contact.submit');

require __DIR__.'/auth.php';
