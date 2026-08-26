<?php

use App\Http\Controllers\Api\NoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| All routes are grouped with rate limiting and JSON headers.
|
*/

Route::middleware(['throttle:120,1'])->group(function () {
    // Stats & Overview
    Route::get('/notes/stats/overview', [NoteController::class, 'stats']);

    // Semantic Search (POST and GET supported)
    Route::post('/notes/semantic-search', [NoteController::class, 'semanticSearch']);
    Route::get('/notes/semantic-search', [NoteController::class, 'semanticSearch']);

    // AI Summary Endpoints (Support both {id} and literal 'id' pattern)
    Route::post('/notes/{id}/summary', [NoteController::class, 'summary'])->where('id', '[0-9]+');

    // Standard Notes RESTful CRUD APIs
    Route::get('/notes', [NoteController::class, 'index']);
    Route::post('/notes', [NoteController::class, 'store']);
    Route::get('/notes/{id}', [NoteController::class, 'show'])->where('id', '[0-9]+');
    Route::put('/notes/{id}', [NoteController::class, 'update'])->where('id', '[0-9]+');
    Route::patch('/notes/{id}', [NoteController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->where('id', '[0-9]+');
});
