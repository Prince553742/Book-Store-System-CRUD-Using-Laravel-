<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

Route::get('/', [CharacterController::class, 'index']);
Route::get('/character/create', [CharacterController::class, 'create']);
Route::post('/character', [CharacterController::class, 'store']);


Route::get('/development/{id}/edit', [CharacterController::class, 'edit']);
Route::put('/development/{id}', [CharacterController::class, 'update']);
Route::delete('/development/{id}', [CharacterController::class, 'destroy']);


