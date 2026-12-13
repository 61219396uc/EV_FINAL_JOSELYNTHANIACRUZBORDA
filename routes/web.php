<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PickupPointController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Donation;
use App\Models\Organization;
use Illuminate\Support\Facades\Route;

// Página pública con métricas de impacto
Route::get('/', function () {
    $delivered = Donation::where('status', 'delivered');

    return view('home', [
        'deliveredCount' => (clone $delivered)->count(),
        'kg' => (float) (clone $delivered)->where('unit', 'kg')->sum('quantity'),
        'orgs' => Organization::where('verified', true)->count(),
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // anti fuerza bruta
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Donaciones (la autorización fina está en DonationPolicy)
    Route::resource('donations', DonationController::class);
    Route::post('donations/{donation}/reserve', [DonationController::class, 'reserve'])->name('donations.reserve');
    Route::post('donations/{donation}/take', [DonationController::class, 'take'])->name('donations.take');
    Route::post('donations/{donation}/deliver', [DonationController::class, 'deliver'])->name('donations.deliver');

    // Organizaciones (OrganizationPolicy)
    Route::resource('organizations', OrganizationController::class)->except('show');
    Route::patch('organizations/{organization}/verify', [OrganizationController::class, 'verify'])->name('organizations.verify');

    // Puntos de recojo: solo organizaciones
    Route::middleware(RoleMiddleware::class.':organization')->group(function () {
        Route::resource('pickup-points', PickupPointController::class)->except('show')
            ->parameters(['pickup-points' => 'pickupPoint']);
    });

    // Categorías: solo administrador
    Route::middleware(RoleMiddleware::class.':admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
    });
});
