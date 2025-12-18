<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// routes/web.php
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportsController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
// routes/web.php




// Password Reset Routes
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    
    $status = Password::sendResetLink(
        $request->only('email')
    );
    
    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);
    
    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->save();
        }
    );
    
    return $status == Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->middleware('guest')->name('password.update');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/recent-activities', [DashboardController::class, 'getRecentActivities'])->name('dashboard.recent-activities');
    
    // Resource Routes
    Route::resource('suppliers', SupplierController::class);
    Route::resource('products', ProductController::class);
    Route::resource('purchases', PurchaseController::class);
    
    // Additional Routes
    Route::get('suppliers/export/csv', [SupplierController::class, 'exportCsv'])->name('suppliers.export.csv');
    Route::get('suppliers/export/excel', [SupplierController::class, 'exportExcel'])->name('suppliers.export.excel');
    Route::get('suppliers/api/list', [SupplierController::class, 'getSuppliers'])->name('suppliers.api.list');
    
    Route::get('products/export/csv', [ProductController::class, 'exportCsv'])->name('products.export.csv');
    Route::get('products/api/list', [ProductController::class, 'getProducts'])->name('products.api.list');
    Route::post('products/{id}/update-stock', [ProductController::class, 'updateStock'])->name('products.update-stock');
    
    Route::get('purchases/{id}/print', [PurchaseController::class, 'print'])->name('purchases.print');
    Route::get('purchases/{id}/view-pdf', [PurchaseController::class, 'viewPdf'])->name('purchases.view-pdf');
    Route::post('purchases/{id}/update-payment', [PurchaseController::class, 'updatePayment'])->name('purchases.update-payment');
    Route::post('purchases/{id}/change-status', [PurchaseController::class, 'changeStatus'])->name('purchases.change-status');
    Route::get('purchases/{id}/items', [PurchaseController::class, 'getItems'])->name('purchases.items');
    Route::get('purchases/export/csv', [PurchaseController::class, 'exportCsv'])->name('purchases.export.csv');
    Route::get('purchases/export/excel', [PurchaseController::class, 'exportExcel'])->name('purchases.export.excel');
    
    // Reports
    Route::get('/reports/purchases', function () {
        return view('reports.purchases');
    })->name('reports.purchases');
    
    Route::get('/reports/suppliers', function () {
        return view('reports.suppliers');
    })->name('reports.suppliers');
    
    Route::get('/reports/products', function () {
        return view('reports.products');
    })->name('reports.products');
    
    // Settings
    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');
    
   // routes/web.php
Route::get('/profile', function () {
    return view('profile.index');
})->name('profile.index');
});

 // Reports Routes
Route::get('/reports/purchases', [ReportsController::class, 'purchases'])->name('reports.purchases');
Route::get('/reports/suppliers', [ReportsController::class, 'suppliers'])->name('reports.suppliers');
Route::get('/reports/products', [ReportsController::class, 'products'])->name('reports.products');

// AJAX routes for reports
Route::get('/reports/generate', [ReportsController::class, 'generatePurchaseReport'])->name('reports.generate');
Route::get('/reports/export', [ReportsController::class, 'exportReport'])->name('reports.export');

// Purchase Print Route
Route::get('purchases/{id}/print', [PurchaseController::class, 'print'])->name('purchases.print');