<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::main')->name('main.index');
Route::livewire('booking', 'pages::booking.map')->name('booking.map');

// Только администратор
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::livewire('placeBlocks/create', 'pages::place-block.create')->name('placeBlock.create');
    Route::livewire('placeBlocks/{placeBlock}/edit', 'pages::place-block.edit')->name('placeBlock.edit');

    Route::livewire('places/create', 'pages::place.create')->name('place.create');
    Route::livewire('places/{place}/edit', 'pages::place.edit')->name('place.edit');

    Route::livewire('users/create', 'pages::user.create')->name('user.create');
    Route::livewire('users/{user}/edit', 'pages::user.edit')->name('user.edit');

    Route::livewire('tariffs/create', 'pages::tariff.create')->name('tariff.create');
    Route::livewire('tariffs/{tariff}/edit', 'pages::tariff.edit')->name('tariff.edit');
});

// Администратор и менеджер
Route::middleware(['auth', 'role:admin|manager'])->group(function () {
    Route::livewire('/dashboard', 'pages::dashboard')->middleware('verified')->name('dashboard');

    Route::livewire('users', 'pages::user.index')->name('user.index');
    Route::livewire('users/{user}', 'pages::user.show')->name('user.show');

    Route::livewire('bookings/create', 'pages::booking.create')->name('booking.create');
    Route::livewire('bookings/{booking}/edit', 'pages::booking.edit')->name('booking.edit');

    Route::livewire('games/create', 'pages::game.create')->name('game.create');
    Route::livewire('games/{game}/edit', 'pages::game.edit')->name('game.edit');

    Route::livewire('placeBlocks', 'pages::place-block.index')->name('placeBlock.index');
    Route::livewire('placeBlocks/{placeBlock}', 'pages::place-block.show')->name('placeBlock.show');
});

// Доступно всем авторизованным (admin, manager, client)
Route::middleware(['auth'])->group(function () {

    Route::livewire('userProfile', 'pages::user.profile')->name('userProfile');

    Route::livewire('places', 'pages::place.index')->name('place.index');
    Route::livewire('places/{place}', 'pages::place.show')->name('place.show');

    Route::livewire('tariffs', 'pages::tariff.index')->name('tariff.index');
    Route::livewire('tariffs/{tariff}', 'pages::tariff.show')->name('tariff.show');

    Route::livewire('bookings', 'pages::booking.index')->name('booking.index');
    Route::livewire('bookings/{booking}', 'pages::booking.show')->name('booking.show');

    Route::livewire('games', 'pages::game.index')->name('game.index');
    Route::livewire('games/{game}', 'pages::game.show')->name('game.show');
});

require __DIR__.'/auth.php';
