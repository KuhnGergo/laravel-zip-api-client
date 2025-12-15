<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CountyController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\MakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('counties.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Counties routes
Route::get("/counties", [CountyController::class, "index"])->name('counties.index');
Route::get("/counties/create", [CountyController::class, "create"]);
Route::get("/counties/{id}", [CountyController::class, "show"])->name('counties.show');
Route::post("/counties/{id}", [CountyController::class, "edit"])->name('counties.edit');
Route::post('/counties', [CountyController::class, 'store'])->name('counties.store');
Route::put("/counties/{id}", [CountyController::class, "update"])->name('counties.update');
Route::delete("/counties/{id}", [CountyController::class, "destroy"])->name('counties.destroy');

// Cities routes
Route::get("/cities", [CityController::class, "index"])->name('cities.index');
Route::get("/cities/create", [CityController::class, "create"]);
Route::get("/cities/{id}", [CityController::class, "show"])->name('cities.show');
Route::post("/cities/{id}", [CityController::class, "edit"])->name('cities.edit');
Route::post('/cities', [CityController::class, 'store'])->name('cities.store');
Route::put("/cities/{id}", [CityController::class, "update"])->name('cities.update');
Route::delete("/cities/{id}", [CityController::class, "destroy"])->name('cities.destroy');

Route::get('/makers/export/pdf', [MakerController::class, 'exportPdf'])->name('makers.export.pdf');
Route::get('/makers/export/csv', [MakerController::class, 'exportCsv'])->name('makers.export.csv');
Route::get('/makers/mail', [MakerController::class, 'sendMail'])->name('makers.mail');

require __DIR__.'/auth.php';
