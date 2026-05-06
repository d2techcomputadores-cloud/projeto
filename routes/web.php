<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarsController;

Route::get('/', [CarsController::class,'index'])->name('index');
Route::get('/cars/{id}', [CarsController::class,'show'])->name('show');
Route::get('/cars/{id}/create', [CarsController::class,'create'])->name('create');
Route::get('/cars/{id}/edit', [CarsController::class,'edit'])->name('edit');

Route::post('/car/create',[CarsController::class,'store'])->name('store');

Route::get('/', function () {
    return view('index');
});

Route::get('/create', function () {
    return view('create');
});

Route::get('/view', function () {
    return view('view');
});