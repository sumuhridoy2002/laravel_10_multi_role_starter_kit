<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Backend\{DashboardController, ProfileController, StaffController};

Route::redirect('/', '/login');

Route::middleware('guest')->controller(AuthenticatedSessionController::class)->group(function () {
    Route::get('login', 'create')->name('login');
    Route::post('login', 'store');
});

Route::middleware('auth')->group(function () {
    
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin,staff')->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::controller(ProfileController::class)->group(function () {
            Route::get('/admin/profile', 'edit')->name('admin.profile.edit');
            Route::patch('/admin/profile', 'update')->name('admin.profile.update');
            Route::put('/admin/profile/password', 'passwordUpdate')->name('admin.password.update');
        });

        Route::middleware('role:admin')->group(function () {
            Route::resource('staff', StaffController::class);
            Route::get('/settings', fn() => view('dashboard'))->name('settings.index'); # Working
            Route::get('/courier', fn() => view('dashboard'))->name('courier.index'); # Working
            Route::get('/sms', fn() => view('dashboard'))->name('sms.index'); # Working
            Route::get('/email-config', fn() => view('dashboard'))->name('email-config.index'); # Working
        });

        Route::get('/sliders', fn() => view('dashboard'))->name('sliders.index'); # Working
        Route::get('/categories', fn() => view('dashboard'))->name('categories.index'); # Working
        Route::get('/brands', fn() => view('dashboard'))->name('brands.index'); # Working
        Route::get('/products', fn() => view('dashboard'))->name('products.index'); # Working
        Route::get('/orders', fn() => view('dashboard'))->name('orders.index'); # Working
        Route::get('/coupons', fn() => view('dashboard'))->name('coupons.index'); # Working
        Route::get('/campaigns', fn() => view('dashboard'))->name('campaigns.index'); # Working
        Route::get('/customers', fn() => view('dashboard'))->name('customers.index'); # Working
        Route::get('/blogs', fn() => view('dashboard'))->name('blogs.index'); # Working
        Route::get('/pages', fn() => view('dashboard'))->name('pages.index'); # Working
    });
});