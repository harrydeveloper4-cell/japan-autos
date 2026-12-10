<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiteManagement;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Artisan;

Route::get('/clear-cache', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    
    return "<h1>All Laravel Caches Cleared Successfully!</h1><p>Ab aap apni site ko check kar sakte hain.</p>";
});

Route::get('/storage-link', function() {
    Artisan::call('storage:link');
    return "<h1>Storage link successfuly!</h1>";
});

Route::get('/', HomepageController::class)->name('home');

Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ( $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }elseif ($user->isSeller()) {
            return redirect()->route('seller.dashboard');
        }
        return redirect()->route('buyer.dashboard');
    })->middleware(['verified'])->name('dashboard');

    Route::middleware(['role:admin'])->prefix('admin')->as('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Cars Management
        Route::get('/cars', [CarController::class, 'getCars'])->name('cars.index');
        Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
        Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
        
        // Naye Edit routes add karein
        Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
        Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');

        Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');

        // Users Management
        Route::get('/users', [HomeController::class, 'getUsers'])->name('users.index');
        Route::get('/users/{user}', [HomeController::class, 'userDetail'])->name('users.show');
        Route::patch('/users/{user}/toggle-status', [HomeController::class, 'toggleStatus'])->name('users.toggle-status');

        // Orders Management
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');

        // Inquiries
        Route::get('/inquiries/{id?}', [OrderController::class, 'inquiries'])->name('inquiries.index');

        // Site Settings
        Route::get('/settings', [HomeController::class, 'getSettings'])->name('settings.index');
        Route::post('/settings', [HomeController::class, 'storeSetting'])->name('settings.store');
        Route::get('/settings/{setting}/edit', [HomeController::class, 'editSetting'])->name('settings.edit');
        Route::put('/settings/{setting}', [HomeController::class, 'updateSetting'])->name('settings.update');
        Route::delete('/settings/{setting}', [HomeController::class, 'deleteSetting'])->name('settings.destroy');

        Route::get('/brands', [SiteManagement::class, 'getBrands'])->name('brands.index');
        Route::get('/testimonials', [SiteManagement::class, 'getTestimonials'])->name('testimonials.index');
        Route::get('/buying-processes', [SiteManagement::class, 'getBuyingProcesses'])->name('buyingProcesses.index');
        Route::get('/expert-teams', [SiteManagement::class, 'getExpertTeams'])->name('expertTeams.index');

        // Makes Management
        Route::get('/makers', [SiteManagement::class, 'getMakes'])->name('makes.index');
        Route::get('/makers/create', [SiteManagement::class, 'getMakeCreate'])->name('makes.create');
        Route::post('/makers', [SiteManagement::class, 'storeMake'])->name('makes.store');
        Route::get('/makes/{make}/edit', [SiteManagement::class, 'editMake'])->name('makes.edit');
        Route::put('/makes/{make}', [SiteManagement::class, 'updateMake'])->name('makes.update');
        Route::delete('/makes/{make}', [SiteManagement::class, 'deleteMake'])->name('makes.destroy');

        // Brand Management
        Route::post('/brands', [SiteManagement::class, 'storeBrand'])->name('brands.store');
        Route::get('/brands/{brand}/edit', [SiteManagement::class, 'editBrand'])->name('brands.edit');
        Route::put('/brands/{brand}', [SiteManagement::class, 'updateBrand'])->name('brands.update');
        Route::delete('/brands/{brand}', [SiteManagement::class, 'deleteBrand'])->name('brands.destroy');

        // Testimonial Management
        Route::post('/testimonials', [SiteManagement::class, 'storeTestimonial'])->name('testimonials.store');
        Route::get('/testimonials/{testimonial}/edit', [SiteManagement::class, 'editTestimonial'])->name('testimonials.edit');
        Route::put('/testimonials/{testimonial}', [SiteManagement::class, 'updateTestimonial'])->name('testimonials.update');
        Route::delete('/testimonials/{testimonial}', [SiteManagement::class, 'deleteTestimonial'])->name('testimonials.destroy');

        // Buying Process Management
        Route::post('/buying-processes', [SiteManagement::class, 'storeBuyingProcess'])->name('buyingProcesses.store');
        Route::get('/buying-processes/{buying_process}/edit', [SiteManagement::class, 'editBuyingProcess'])->name('buyingProcesses.edit');
        Route::put('/buying-processes/{buying_process}', [SiteManagement::class, 'updateBuyingProcess'])->name('buyingProcesses.update');
        Route::delete('/buying-processes/{buying_process}', [SiteManagement::class, 'deleteBuyingProcess'])->name('buyingProcesses.destroy');

        // Expert Team Management
        Route::post('/expert-teams', [SiteManagement::class, 'storeExpertTeam'])->name('expertTeams.store');
        Route::get('/expert-teams/{expert_team}/edit', [SiteManagement::class, 'editExpertTeam'])->name('expertTeams.edit');
        Route::put('/expert-teams/{expert_team}', [SiteManagement::class, 'updateExpertTeam'])->name('expertTeams.update');
        Route::delete('/expert-teams/{expert_team}', [SiteManagement::class, 'deleteExpertTeam'])->name('expertTeams.destroy');

        // Newsletter Management
        Route::get('/newsletters', [SiteManagement::class, 'getNewsletters'])->name('newsletters');
    });

    Route::middleware(['role:seller'])->prefix('seller')->as('seller.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'seller'])->name('dashboard');
    });

    Route::middleware(['role:buyer'])->prefix('buyer')->as('buyer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'buyer'])->name('dashboard');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    });

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('update.profile');

    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

Route::get('/shipping', function () {
    return view('pages.shipping');
})->name('shipping');

Route::get('/import-guides', function () {
    return view('pages.import-guides');
})->name('import-guides');
Route::post('/submit-newsletter', [SiteManagement::class, 'storeNewsletter'])->name('submit-newsletter');
Route::post('/contact', [HomeController::class, 'submitInquiry'])->name('contact.submit');

require __DIR__.'/auth.php';
