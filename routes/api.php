<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\MusicController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\StyleController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\PurchaseController;

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', function (Request $request) {
        return $request->user();
    });
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('artists', ArtistController::class);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('artists', ArtistController::class);
    Route::apiResource('albums', AlbumController::class);
    Route::apiResource('music', MusicController::class);
    Route::apiResource('styles', StyleController::class);
    Route::apiResource('playlists', PlaylistController::class);

    // achats
    Route::post('/purchase/{music}', [PurchaseController::class, 'buy']);
    Route::get('/history', [PurchaseController::class, 'history']);
});


Route::get('/public/music', [MusicController::class, 'public']);
Route::get('/public/artists', [ArtistController::class, 'index']);
Route::get('/public/albums', [AlbumController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {

    // achat
    Route::post('/purchase/{music}', [PurchaseController::class, 'buy']);

    // historique
    Route::get('/history', [PurchaseController::class, 'history']);
});

Route::apiResource('artists', ArtistController::class);
Route::apiResource('albums', AlbumController::class);
Route::apiResource('music', MusicController::class);
Route::apiResource('styles', StyleController::class);
Route::apiResource('playlists', PlaylistController::class);

Route::get('/purchases', [PurchaseController::class, 'index']);
Route::post('/purchases', [PurchaseController::class, 'store']);