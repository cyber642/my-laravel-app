<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PlaceController;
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

Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/places', [PlaceController::class, 'index'])->name('place.index');
Route::get('/places/create', [PlaceController::class, 'create'])->name('place.create');
Route::post('/places', [PlaceController::class, 'store'])->name('place.store');
Route::get('/places/{place}', [PlaceController::class, 'show'])->name('place.show');
Route::get('/places/{place}/edit', [PlaceController::class, 'edit'])->name('place.edit');
Route::put('/places/{place}', [PlaceController::class, 'update'])->name('place.update');
Route::delete('/places/{place}', [PlaceController::class, 'destroy'])->name('place.delete');


Route::get('/main', [MainController::class, 'index'])->name('main.index');

