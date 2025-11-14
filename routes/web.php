<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;

Route::get('/', function(){
    return view('welcome');
});
//apply on specific route 
//Route::get('/show', [LocationController::class, 'show'])->middleware('block.ip');

//apply a group of routes
Route::middleware('block.ip')->group(function () {

Route::get('/show', [LocationController::class, 'show']);
Route::get('/test', [LocationController::class, 'test']);

});