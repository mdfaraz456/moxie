<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DatabaseController;
use App\Http\Controllers\Dashboard\DashboardController as UserDashboardController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});



// 2. ADMIN GUEST ROUTES
Route::middleware(['guest:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login-submit', [AuthController::class, 'login'])->name('login.submit');
});

// 3. ADMIN AUTH ROUTES (Protected)
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Management
    Route::controller(ProfileController::class)->group(function() {
        Route::get('/profile/{tab?}', 'index')->where('tab', 'password|database')->name('profile');
        Route::post('/profile/update', 'updateProfile')->name('profile.update');
        Route::post('/profile/password-update', 'changePassword')->name('profile.password');
        Route::post('/profile/image', 'updateImage')->name('profile.image');
    });

    // Database Management
    Route::controller(DatabaseController::class)->prefix('database')->name('database.')->group(function() {
        Route::get('/list', 'getBackups')->name('list');
        Route::get('/stats', 'getStats')->name('stats');
        Route::post('/create', 'createBackup')->name('create');
        Route::post('/action', 'handleAction')->name('action');
        Route::get('/view', 'viewContent')->name('view');
        Route::get('/download/{filename}', 'download')->name('download');
    });

    // Plans Management Routes
    Route::controller(PlanController::class)->prefix('plans')->name('plans.')->group(function() {
        // Data & Action Routes
        Route::get('/get-list', 'getList')->name('list'); // Fetch table data via AJAX (Optional, but using standard Blade loop for now)
        Route::get('/get-next-id', 'getNextId')->name('next_id'); 
        Route::post('/store', 'store')->name('store');
        Route::get('/get/{id}', 'edit')->name('get_data');
        Route::post('/update', 'update')->name('update');
        Route::post('/delete/{id}', 'destroy')->name('delete');
        Route::post('/status/{id}', 'toggleStatus')->name('status');
        Route::post('/duplicate/{id}', 'duplicate')->name('duplicate'); // Added Duplicate

        // View Routes (Must point to index to load the shell)
        Route::get('/', 'index')->name('index');
        Route::get('/add', 'index')->name('create');     // URL Fix
        Route::get('/edit/{id}', 'index')->name('edit_page'); // URL Fix
    });


});






// USER DASHBOARD ROUTES
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    
    // Main Dashboard
    Route::get('/', [UserDashboardController::class, 'index'])->name('index');

    // Modules (Inbox, Listings, etc.)
    Route::get('/module/{page}', [UserDashboardController::class, 'module'])
        ->where('page', 'listings|inbox|connections|settings|bookmarks|billing')
        ->name('module');

    // Create Profile Steps (Buyer, Seller, Investor)
    Route::get('/create-profile/{type}', [UserDashboardController::class, 'createProfile'])->name('create-profile');

    // User Profile Settings
    Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
});