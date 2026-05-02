<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::get("/", [EventController::class, 'index']);#conecta ao controler de nome index

Route::get("/events/create", [EventController::class, 'Create']);

Route::post("/events", [EventController::class, 'store']);