<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OpsController;
use App\Http\Controllers\GakkumController;
use App\Http\Controllers\RegidentController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::resource('ops', OpsController::class);

    Route::resource('gakkum', GakkumController::class);

    Route::resource('regident', RegidentController::class);

    Route::get('/laporan',[LaporanController::class,'index'])->name('laporan.index');

    Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class,'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';