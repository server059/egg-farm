<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EggProductionController;

Route::get('/', function(){ return redirect()->route('egg-productions.index'); });

Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class,'index'])->name('dashboard');
    Route::resource('egg-productions', EggProductionController::class)->only(['index','create','store','edit','update','destroy']);
    Route::view('/spa','spa')->name('spa');
});

require __DIR__.'/auth.php';
