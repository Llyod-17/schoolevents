<?php

// routes/web.php
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;

// Route publik — halaman depan & detail (bisa diakses tamu)
Route::get('/', function () {
    $events = \App\Models\Event::with('category')->latest()->get();
    return view('welcome', compact('events'));
});

Route::get('/event/{event}', [EventController::class, 'publicShow'])
    ->name('event.show');

// Route admin — dilindungi middleware auth
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::resource('events', EventController::class);
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route bawaan Breeze (login, register, logout, dll)
require __DIR__.'/auth.php';
