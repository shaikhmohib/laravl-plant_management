<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlantController;

Route::get('/', [PlantController::class, 'index']);
Route::get('/plants/create', [PlantController::class, 'create']);
Route::post('/plants/store', [PlantController::class, 'store']);
Route::get('/plants/edit/{id}', [PlantController::class, 'edit']);
Route::post('/plants/update/{id}', [PlantController::class, 'update']);
Route::get('/plants/delete/{id}', [PlantController::class, 'destroy']);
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


