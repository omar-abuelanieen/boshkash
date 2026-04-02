<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Auth Routes (Guest only)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

});

/*
|--------------------------------------------------------------------------
| User Routes (Auth فقط)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    // Fields
    Route::get('/fields', [FieldController::class, 'index'])->name('fields.index');
    Route::get('/fields/create', [FieldController::class, 'create'])->name('fields.create');
    Route::post('/fields', [FieldController::class, 'store'])->name('fields.store');
    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Fields
    Route::get('/fields', [AdminController::class, 'fields'])->name('admin.fields');
    Route::get('/fields/create', [AdminController::class, 'createField'])->name('admin.fields.create');
    Route::post('/fields', [AdminController::class, 'storeField'])->name('admin.fields.store');
    Route::get('/fields/{id}/edit', [AdminController::class, 'editField'])->name('admin.fields.edit');
    Route::delete('/fields/{id}', [AdminController::class, 'deleteField'])->name('admin.fields.destroy');

    // Bookings
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings'); // **هنا**
});
