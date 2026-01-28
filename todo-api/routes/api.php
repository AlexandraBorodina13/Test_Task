<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::apiResource('tasks', TaskController::class);

Route::get('/test', function() {
	return response()->json([
		'message' => 'API is working!',
		'timestamp' => now(),
		'version' => '1.0'
	]);
});