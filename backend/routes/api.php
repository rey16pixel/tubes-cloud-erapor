<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MuridController;

// Endpoint CRUD & Ranking
Route::get('/rapor/murid', [MuridController::class, 'index']);
Route::post('/rapor/murid', [MuridController::class, 'store']);
Route::put('/rapor/murid/{id}', [MuridController::class, 'update']);
Route::delete('/rapor/murid/{id}', [MuridController::class, 'destroy']);
Route::get('/rapor/ranking', [MuridController::class, 'ranking']);