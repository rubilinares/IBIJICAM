<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IluminacionController;
use App\Http\Controllers\VentilacionController;
use App\Http\Controllers\SistemaRiegoController;
use App\Http\Controllers\CultivoController;
use App\Http\Controllers\AuthApiController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/apiiluminacion', [IluminacionController::class, 'apiIluminaciones']);
Route::get('/apiventilacion', [VentilacionController::class, 'apiventilacion']);
Route::get('/apiriego', [SistemaRiegoController::class, 'apiSistemaderiego']);
Route::get('/cultivos', [CultivoController::class, 'apiCultivos']);
Route::post('/loginApi', [UserController::class,'loginApi']);

use App\Http\Controllers\Api\DHT11Controller;

Route::get('/dht11', [DHT11Controller::class, 'index']); 
Route::get('/dht11/latest', [DHT11Controller::class, 'latest']); 


use App\Http\Controllers\Api\AIAnalysisController;

Route::get('/ia/analisis', [AIAnalysisController::class, 'analyze']);
