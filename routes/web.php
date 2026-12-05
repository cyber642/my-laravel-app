<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', [MainController::class, 'index'])->name('home');

//Route::get('/bookings', [BookingController::class, 'index'])->name('booking.index');
//Route::get('/bookings/create', [BookingController::class, 'create'])->name('booking.create');
//Route::post('/bookings', [BookingController::class, 'store'])->name('booking.store');
//Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('booking.show');
//Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('booking.edit');
//Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('booking.update');
//Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('booking.delete');

Route::livewire('bookings', 'pages::booking.index')->name('booking.index');
Route::livewire('bookings/create', 'pages::booking.create')->name('booking.create');
Route::livewire('bookings/{booking}', 'pages::booking.show')->name('booking.show');
Route::livewire('bookings/{booking}/edit', 'pages::booking.edit')->name('booking.edit');

//Route::get('/places', [PlaceController::class, 'index'])->name('place.index');
//Route::get('/places/create', [PlaceController::class, 'create'])->name('place.create');
//Route::post('/places', [PlaceController::class, 'store'])->name('place.store');
//Route::get('/places/{place}', [PlaceController::class, 'show'])->name('place.show');
//Route::get('/places/{place}/edit', [PlaceController::class, 'edit'])->name('place.edit');
//Route::put('/places/{place}', [PlaceController::class, 'update'])->name('place.update');
//Route::delete('/places/{place}', [PlaceController::class, 'destroy'])->name('place.delete');

Route::livewire('places', 'pages::place.index')->name('place.index');
Route::livewire('places/create', 'pages::place.create')->name('place.create');
Route::livewire('places/{place}', 'pages::place.show')->name('place.show');
Route::livewire('places/{place}/edit', 'pages::place.edit')->name('place.edit');

//Route::get('/tariffs', [TariffController::class, 'index'])->name('tariff.index');
//Route::get('/tariffs/create', [TariffController::class, 'create'])->name('tariff.create');
//Route::post('/tariffs', [TariffController::class, 'store'])->name('tariff.store');
//Route::get('/tariffs/{tariff}', [TariffController::class, 'show'])->name('tariff.show');
//Route::get('/tariffs/{tariff}/edit', [TariffController::class, 'edit'])->name('tariff.edit');
//Route::put('/tariffs/{tariff}', [TariffController::class, 'update'])->name('tariff.update');
//Route::delete('/tariffs/{tariff}', [TariffController::class, 'destroy'])->name('tariff.delete');
Route::livewire('tariffs', 'pages::tariff.index')->name('tariff.index');
Route::livewire('tariffs/create', 'pages::tariff.create')->name('tariff.create');
Route::livewire('tariffs/{tariff}', 'pages::tariff.show')->name('tariff.show');
Route::livewire('tariffs/{tariff}/edit', 'pages::tariff.edit')->name('tariff.edit');
//Route::get('/games', [GameController::class, 'index'])->name('game.index');
//Route::get('/games/create', [GameController::class, 'create'])->name('game.create');
//Route::post('/games', [GameController::class, 'store'])->name('game.store');
//Route::get('/games/{game}', [GameController::class, 'show'])->name('game.show');
//Route::get('/games/{game}/edit', [GameController::class, 'edit'])->name('game.edit');
//Route::put('/games/{game}', [GameController::class, 'update'])->name('game.update');
//Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('game.delete');

Route::livewire('games', 'pages::game.index')->name('game.index');
Route::livewire('games/create', 'pages::game.create')->name('game.create');
Route::livewire('games/{game}', 'pages::game.show')->name('game.show');
Route::livewire('games/{game}/edit', 'pages::game.edit')->name('game.edit');

//Route::get('/users', [UserController::class, 'index'])->name('user.index');
//Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
//Route::post('/users', [UserController::class, 'store'])->name('user.store');
//Route::get('/users/{user}', [UserController::class, 'show'])->name('user.show');
//Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
//Route::put('/users/{user}', [UserController::class, 'update'])->name('user.update');
//Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.delete');

Route::livewire('users', 'pages::user.index')->name('user.index');
Route::livewire('users/create', 'pages::user.create')->name('user.create');
Route::livewire('users/{user}', 'pages::user.show')->name('user.show');
Route::livewire('users/{user}/edit', 'pages::user.edit')->name('user.edit');


Route::livewire('placeBlocks', 'pages::place-block.index')->name('placeBlock.index');
Route::livewire('placeBlocks/create', 'pages::place-block.create')->name('placeBlock.create');
Route::livewire('placeBlocks/{placeBlock}', 'pages::place-block.show')->name('placeBlock.show');
Route::livewire('placeBlocks/{placeBlock}/edit', 'pages::place-block.edit')->name('placeBlock.edit');


Route::livewire('/', 'pages::main')->name('main.index');

