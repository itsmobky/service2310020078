<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\WaktukuliahController;

Route::apiResource('matakuliah', MatakuliahController::class);
Route::apiResource('waktukuliah', WaktukuliahController::class);
