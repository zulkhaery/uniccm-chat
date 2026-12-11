<?php

use App\Http\Controllers\Api\LiveChatController;
use Illuminate\Support\Facades\Route;

Route::post('/users', [LiveChatController::class, 'storeUser']);
Route::get('/users', [LiveChatController::class, 'indexUsers']);
Route::post('/rooms', [LiveChatController::class, 'storeRoom']);
Route::get('/rooms', [LiveChatController::class, 'indexRooms']);
Route::post('/messages', [LiveChatController::class, 'storeMessage']);
Route::get('/rooms/{room}/messages', [LiveChatController::class, 'roomMessages']);
