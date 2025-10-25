<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LineController;
use App\Http\Controllers\Api\EggProductionController as ApiEP;

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/barns', [\App\Http\Controllers\Api\BarnController::class,'index']);
    Route::get('/lines', [LineController::class,'index']);
    Route::get('/lines/{line}/productions', [ApiEP::class,'index']);
    Route::post('/productions', [ApiEP::class,'store']);
    Route::put('/productions/{production}', [ApiEP::class,'update']);
    Route::delete('/productions/{production}', [ApiEP::class,'destroy']);
});
