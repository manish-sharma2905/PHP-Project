<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('api.token')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users/{id}/relationships', [UserController::class, 'addFriend']);

});
