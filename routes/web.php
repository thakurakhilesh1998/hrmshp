<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\PostingPlaceController;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');
});

// Dashboard Route
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');
});

// Employee Routes
Route::middleware(['auth'])->group(function () {

    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
});

// Designation Routes
Route::middleware(['auth'])->group(function () {

    Route::get('/designations', [DesignationController::class, 'index'])->name('designations.index');
    Route::post('/designations', [DesignationController::class, 'store'])->name('designations.store');
    Route::put('/designations/{designation}', [DesignationController::class, 'update'])->name('designations.update');
    Route::delete('/designations/{designation}', [DesignationController::class, 'destroy'])->name('designations.destroy');

});


// Posting Places Routes

Route::middleware(['auth'])->group(function () {

    Route::get('/posting-places', [PostingPlaceController::class, 'index'])->name('posting-places.index');
    Route::post('/posting-places', [PostingPlaceController::class, 'store'])->name('posting-places.store');
    Route::put('/posting-places/{postingPlace}', [PostingPlaceController::class, 'update'])->name('posting-places.update');
    Route::delete('/posting-places/{postingPlace}', [PostingPlaceController::class, 'destroy'])->name('posting-places.destroy');

});


require __DIR__.'/auth.php';
