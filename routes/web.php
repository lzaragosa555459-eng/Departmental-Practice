<?php

use App\Http\Controllers\BloodDonationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/manage-blood' , [BloodDonationController::class, 'index'])->middleware(['auth', 'verified'])->name('manage_blood');
Route::post('/add', [BloodDonationController::class, 'create'])->name('add');
Route::put('/blood/{id}', [BloodDonationController::class, 'update']);
Route::delete('blood/{id}', [BloodDonationController::class, 'destroy'])->name('destroy');
Route::get('/blood/export-pdf', [BloodDonationController::class, 'exportPDF']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
