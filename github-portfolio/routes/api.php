<?php

use App\Http\Controllers\GitHubController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/github/{username}', [GitHubController::class, 'getUserData']);

// Test route to verify API is working
Route::get('/test', function () {
    return response()->json(['message' => 'API is working!', 'status' => 'success']);
});