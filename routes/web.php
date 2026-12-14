<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::main')->name('main.index');

Route::livewire('/dashboard', 'pages::dashboard')->middleware(['auth', 'verified'])->name('dashboard');

// Админка — только admin и manager
Route::middleware(['auth', 'role:admin|manager'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    Route::livewire('placeBlocks', 'pages::place-block.index')->name('placeBlock.index');
    Route::livewire('placeBlocks/create', 'pages::place-block.create')->name('placeBlock.create');
    Route::livewire('placeBlocks/{placeBlock}', 'pages::place-block.show')->name('placeBlock.show');
    Route::livewire('placeBlocks/{placeBlock}/edit', 'pages::place-block.edit')->name('placeBlock.edit');

    Route::livewire('places', 'pages::place.index')->name('place.index');
    Route::livewire('places/create', 'pages::place.create')->name('place.create');
    Route::livewire('places/{place}', 'pages::place.show')->name('place.show');
    Route::livewire('places/{place}/edit', 'pages::place.edit')->name('place.edit');

    Route::livewire('games', 'pages::game.index')->name('game.index');
    Route::livewire('games/create', 'pages::game.create')->name('game.create');
    Route::livewire('games/{game}', 'pages::game.show')->name('game.show');
    Route::livewire('games/{game}/edit', 'pages::game.edit')->name('game.edit');

    Route::livewire('users', 'pages::user.index')->name('user.index');
    Route::livewire('users/create', 'pages::user.create')->name('user.create');
    Route::livewire('users/{user}', 'pages::user.show')->name('user.show');
    Route::livewire('users/{user}/edit', 'pages::user.edit')->name('user.edit');
});

// Доступно всем авторизованным (admin, manager, client)
Route::middleware(['auth'])->group(function () {
    Route::livewire('tariffs', 'pages::tariff.index')->name('tariff.index');
    Route::livewire('tariffs/create', 'pages::tariff.create')->name('tariff.create');
    Route::livewire('tariffs/{tariff}', 'pages::tariff.show')->name('tariff.show');
    Route::livewire('tariffs/{tariff}/edit', 'pages::tariff.edit')->name('tariff.edit');

    Route::livewire('bookings', 'pages::booking.index')->name('booking.index');
    Route::livewire('bookings/create', 'pages::booking.create')->name('booking.create');
    Route::livewire('bookings/{booking}', 'pages::booking.show')->name('booking.show');
    Route::livewire('bookings/{booking}/edit', 'pages::booking.edit')->name('booking.edit');
    Route::livewire('userProfile', 'pages::user.profile')->name('userProfile');
});

require __DIR__.'/auth.php';
