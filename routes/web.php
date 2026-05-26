<?php

// routes/web.php
use App\Http\Controllers\EventController;

// Route publik — halaman depan & detail (bisa diakses tamu)
Route::get('/', function () {
    $events = \App\Models\Event::with('category')->latest()->get();
    return view('welcome', compact('events'));
});

Route::get('/event/{event}', [EventController::class, 'show'])
    ->name('event.show');

// Route admin — dilindungi middleware auth
Route::middleware(['auth'])->group(function () {
    Route::resource('events', EventController::class);
});

// Route bawaan Breeze (login, register, logout, dll)
require __DIR__.'/auth.php';
