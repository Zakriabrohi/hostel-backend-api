<?php

use App\Http\Controllers\RoomController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// This single line registers all 5 CRUD endpoints automatically
Route::apiResource('rooms', RoomController::class);
