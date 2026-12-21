<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::name('api')->apiResource('tasks', TaskController::class);
